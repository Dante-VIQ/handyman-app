<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Services\BookingService;
use App\Services\EmailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/**
 * Staff-only. Routes are registered inside the auth + verified + role:master|engineer group.
 */
class AdminBookingController extends Controller
{
    private const STATUSES = ['pending', 'confirmed', 'completed', 'cancelled'];

    public function __construct(
        private BookingService $bookingService,
        private EmailService $emailService,
    ) {
    }

    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => 'nullable|string|max:100',
            'status' => ['nullable', Rule::in(array_merge(['all'], self::STATUSES))],
            'service' => ['nullable', Rule::in(array_merge(['all'], array_keys(config('booking.services'))))],
            'date_from' => 'nullable|date_format:Y-m-d',
            'date_to' => 'nullable|date_format:Y-m-d',
        ]);

        $bookings = $this->filteredQuery($filters)
            ->orderByDesc('appointment_date')->orderBy('appointment_time')
            ->paginate(20)->withQueryString();

        $statusCounts = ['all' => Booking::count()];
        foreach (self::STATUSES as $status) {
            $statusCounts[$status] = Booking::where('status', $status)->count();
        }

        return view('admin.bookings.index', [
            'bookings' => $bookings,
            'statusCounts' => $statusCounts,
            'services' => config('booking.services'),
            'filters' => $filters,
        ]);
    }

    public function show(Booking $booking)
    {
        return view('admin.bookings.show', compact('booking'));
    }

    public function edit(Booking $booking)
    {
        return view('admin.bookings.edit', [
            'booking' => $booking,
            'statuses' => self::STATUSES,
        ]);
    }

    public function update(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(self::STATUSES)],
            'notes' => 'nullable|string|max:2000',
        ]);

        $previous = $booking->status;
        $booking->notes = $data['notes'] ?? null;
        $booking->save();

        if ($data['status'] !== $previous) {
            match ($data['status']) {
                'confirmed' => $booking->confirm(),
                'cancelled' => $booking->cancel('Cancelled by staff'),
                default => $booking->update(['status' => $data['status']]),
            };

            // Tell the customer about the two changes that matter to them
            if ($data['status'] === 'confirmed') {
                $this->emailService->sendConfirmedNotification($booking);
            } elseif ($data['status'] === 'cancelled') {
                $this->emailService->sendCancellationNotification($booking, 'Cancelled by staff');
            }
        }

        return redirect()->route('admin.bookings.show', $booking)
            ->with('success', 'Booking updated.');
    }

    public function destroy(Booking $booking)
    {
        foreach ($booking->photos ?? [] as $path) {
            Storage::disk('local')->delete($path);
        }

        $booking->delete();

        return redirect()->route('admin.bookings.index')->with('success', 'Booking deleted.');
    }

    /** Stream one job photo. Photos are private: never linked from public/. */
    public function photo(Booking $booking, int $index)
    {
        $path = ($booking->photos ?? [])[$index] ?? null;

        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return response()->file(Storage::disk('local')->path($path), [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public function export(Request $request)
    {
        $filters = $request->validate([
            'search' => 'nullable|string|max:100',
            'status' => ['nullable', Rule::in(array_merge(['all'], self::STATUSES))],
            'service' => ['nullable', Rule::in(array_merge(['all'], array_keys(config('booking.services'))))],
            'date_from' => 'nullable|date_format:Y-m-d',
            'date_to' => 'nullable|date_format:Y-m-d',
        ]);

        $query = $this->filteredQuery($filters)->orderByDesc('appointment_date');

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Booking number', 'Status', 'Service', 'Date', 'Arrival window', 'Customer', 'Phone', 'Email', 'Address', 'Job description', 'Created']);

            $query->each(function (Booking $b) use ($out) {
                fputcsv($out, array_map([$this, 'csvSafe'], [
                    $b->booking_number, $b->status, $b->type_label,
                    $b->appointment_date->toDateString(), $b->formatted_time,
                    $b->full_name, $b->phone, $b->email, $b->full_address,
                    $b->job_description, $b->created_at?->toDateTimeString(),
                ]));
            });

            fclose($out);
        }, 'bookings-' . now()->format('Y-m-d') . '.csv', ['Content-Type' => 'text/csv']);
    }

    private function filteredQuery(array $filters)
    {
        $query = Booking::query();

        if (! empty($filters['search'])) {
            $like = '%' . addcslashes($filters['search'], '%_\\') . '%';

            $query->where(function ($q) use ($like) {
                $q->where('booking_number', 'LIKE', $like)
                    ->orWhere('first_name', 'LIKE', $like)
                    ->orWhere('last_name', 'LIKE', $like)
                    ->orWhere('phone', 'LIKE', $like)
                    ->orWhere('email', 'LIKE', $like)
                    ->orWhere('address', 'LIKE', $like)
                    ->orWhere('city', 'LIKE', $like);
            });
        }

        if (($filters['status'] ?? 'all') !== 'all' && ! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (($filters['service'] ?? 'all') !== 'all' && ! empty($filters['service'])) {
            $query->where('type', $filters['service']);
        }

        if (! empty($filters['date_from'])) {
            $query->whereDate('appointment_date', '>=', $filters['date_from']);
        }

        if (! empty($filters['date_to'])) {
            $query->whereDate('appointment_date', '<=', $filters['date_to']);
        }

        return $query;
    }

    /** Stop spreadsheet apps from running customer-entered text as a formula. */
    private function csvSafe(mixed $value): mixed
    {
        if (is_string($value) && $value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $value;
        }

        return $value;
    }
}
