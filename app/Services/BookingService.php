<?php

namespace App\Services;

use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class BookingService
{
    /** Business-time "now". */
    public function now(): Carbon
    {
        return Carbon::now(config('booking.timezone'));
    }

    /** A date (Y-m-d) interpreted at midnight in the business time zone. */
    public function parseDate(string $date): Carbon
    {
        return Carbon::createFromFormat('Y-m-d', $date, config('booking.timezone'))->startOfDay();
    }

    /** Arrival-window start times configured for this date (empty = closed). */
    public function slotTimesFor(Carbon $date): array
    {
        return config('booking.slots.' . $date->dayOfWeekIso, []);
    }

    /**
     * Dates that still have at least one open window.
     *
     * @return array<int, array{date:string, display:string, open_slots:int}>
     */
    public function getAvailableDates(?int $days = null): array
    {
        $days ??= (int) config('booking.limits.max_days_advance');
        $dates = [];
        $day = $this->now()->startOfDay();

        for ($i = 0; $i <= $days; $i++, $day = $day->copy()->addDay()) {
            $open = $this->getAvailableTimeSlots($day);

            if ($open) {
                $dates[] = [
                    'date' => $day->format('Y-m-d'),
                    'display' => $day->format('l, M j'),
                    'open_slots' => count($open),
                ];
            }
        }

        return $dates;
    }

    /**
     * Open arrival windows for a date.
     *
     * @return array<int, array{time:string, display:string, remaining:int}>
     */
    public function getAvailableTimeSlots(Carbon $date): array
    {
        $date = $date->copy()->setTimezone(config('booking.timezone'))->startOfDay();
        $slots = [];

        if (! $this->isDateBookable($date)) {
            return $slots;
        }

        $booked = $this->bookedCountsFor($date);
        $capacity = (int) config('booking.capacity_per_slot');

        foreach ($this->slotTimesFor($date) as $time) {
            $remaining = $capacity - ($booked[$time] ?? 0);

            if ($remaining > 0 && $this->slotIsFarEnoughAhead($date, $time)) {
                $slots[] = [
                    'time' => $time,
                    'display' => $this->windowLabel($time),
                    'remaining' => $remaining,
                ];
            }
        }

        return $slots;
    }

    /**
     * True when the window exists, is inside the booking limits and has room.
     * Pass $lock = true inside a DB transaction to serialise concurrent bookings.
     */
    public function checkTimeSlotAvailability(Carbon $date, string $time, bool $lock = false): bool
    {
        $date = $date->copy()->setTimezone(config('booking.timezone'))->startOfDay();

        if (! $this->isDateBookable($date)
            || ! in_array($time, $this->slotTimesFor($date), true)
            || ! $this->slotIsFarEnoughAhead($date, $time)) {
            return false;
        }

        $count = $this->slotQuery($date, $time)
            ->when($lock, fn ($q) => $q->lockForUpdate())
            ->pluck('id')
            ->count();

        return $count < (int) config('booking.capacity_per_slot');
    }

    public function windowLabel(string $time): string
    {
        $start = Carbon::createFromFormat('H:i', $time);
        $end = $start->copy()->addMinutes((int) config('booking.window_minutes', 120));

        return $start->format('g:i') . ' - ' . $end->format('g:i A');
    }

    public function isServiceAreaZip(string $zip): bool
    {
        return in_array(substr($zip, 0, 3), config('booking.service_area_zip_prefixes'), true);
    }

    /** Bookings that count toward a window's capacity. */
    private function slotQuery(Carbon $date, string $time)
    {
        return Booking::whereDate('appointment_date', $date->toDateString())
            ->where('appointment_time', $time)
            ->whereIn('status', ['pending', 'confirmed']);
    }

    /** @return array<string,int> start time => active bookings */
    private function bookedCountsFor(Carbon $date): array
    {
        return Booking::whereDate('appointment_date', $date->toDateString())
            ->whereIn('status', ['pending', 'confirmed'])
            ->get(['appointment_time'])
            ->countBy('appointment_time')
            ->all();
    }

    private function isDateBookable(Carbon $date): bool
    {
        if (empty($this->slotTimesFor($date))) {
            return false; // closed day, e.g. Sunday
        }

        $today = $this->now()->startOfDay();
        $last = $today->copy()->addDays((int) config('booking.limits.max_days_advance'));

        return $date->betweenIncluded($today, $last);
    }

    private function slotIsFarEnoughAhead(Carbon $date, string $time): bool
    {
        $start = Carbon::parse($date->toDateString() . ' ' . $time, config('booking.timezone'));

        return $start->gte($this->now()->addHours((int) config('booking.limits.min_hours_advance')));
    }

    /** Counts used by the admin dashboard. */
    public function getBookingStats(): array
    {
        $today = $this->now()->toDateString();
        $tomorrow = $this->now()->addDay()->toDateString();

        return [
            'today' => [
                'total' => Booking::whereDate('appointment_date', $today)->count(),
                'confirmed' => Booking::whereDate('appointment_date', $today)->where('status', 'confirmed')->count(),
            ],
            'tomorrow' => [
                'total' => Booking::whereDate('appointment_date', $tomorrow)->count(),
                'confirmed' => Booking::whereDate('appointment_date', $tomorrow)->where('status', 'confirmed')->count(),
            ],
            'pending' => Booking::pending()->count(),
            'upcoming' => Booking::upcoming()->count(),
        ];
    }
}
