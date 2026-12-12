<x-admin-layout>
<div class="container-fluid px-4">
    <h1 class="mt-4">Booking {{ $booking->booking_number }}</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('admin.bookings.index') }}">Bookings</a></li>
        <li class="breadcrumb-item active">{{ $booking->booking_number }}</li>
    </ol>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>{{ $booking->type_label }}</span>
                    <span class="badge bg-{{ ['pending' => 'warning', 'confirmed' => 'success', 'completed' => 'secondary', 'cancelled' => 'danger'][$booking->status] ?? 'light' }}">
                        {{ ucfirst($booking->status) }}
                    </span>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-3">Date</dt><dd class="col-sm-9">{{ $booking->formatted_date }}</dd>
                        <dt class="col-sm-3">Arrival window</dt><dd class="col-sm-9">{{ $booking->formatted_time }}</dd>
                        <dt class="col-sm-3">Address</dt>
                        <dd class="col-sm-9">
                            {{ $booking->full_address }}
                            <a class="ms-2" target="_blank" rel="noopener"
                                href="https://www.google.com/maps/search/?api=1&query={{ urlencode($booking->full_address) }}">Map</a>
                        </dd>
                        <dt class="col-sm-3">Job description</dt><dd class="col-sm-9">{!! nl2br(e($booking->job_description)) !!}</dd>
                        <dt class="col-sm-3">Internal notes</dt><dd class="col-sm-9">{!! nl2br(e($booking->notes ?: 'None')) !!}</dd>
                        <dt class="col-sm-3">Requested</dt><dd class="col-sm-9">{{ $booking->created_at?->format('M j, Y g:i A') }} UTC</dd>
                    </dl>
                </div>
            </div>

            @if ($booking->photos)
                <div class="card mb-4">
                    <div class="card-header">Photos ({{ count($booking->photos) }})</div>
                    <div class="card-body d-flex flex-wrap gap-3">
                        @foreach ($booking->photos as $i => $path)
                            <a href="{{ route('admin.bookings.photo', [$booking, $i]) }}" target="_blank" rel="noopener">
                                <img src="{{ route('admin.bookings.photo', [$booking, $i]) }}" alt="Job photo {{ $i + 1 }}"
                                    loading="lazy" style="height:140px;width:auto;border-radius:6px;border:1px solid #dee2e6">
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header">Customer</div>
                <div class="card-body">
                    <p class="mb-1"><strong>{{ $booking->full_name }}</strong></p>
                    <p class="mb-1"><a href="tel:{{ $booking->phone }}">{{ $booking->phone }}</a></p>
                    <p class="mb-0"><a href="mailto:{{ $booking->email }}">{{ $booking->email }}</a></p>
                </div>
            </div>

            <div class="d-grid gap-2">
                <a class="btn btn-primary" href="{{ route('admin.bookings.edit', $booking) }}">Update status or notes</a>
                <form method="POST" action="{{ route('admin.bookings.destroy', $booking) }}"
                    onsubmit="return confirm('Permanently delete this booking and its photos?');">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger w-100" type="submit">Delete booking</button>
                </form>
            </div>
        </div>
    </div>
</div>
</x-admin-layout>
