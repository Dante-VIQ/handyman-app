<x-admin-layout>
<div class="container-fluid px-4">
    <h1 class="mt-4">Update booking {{ $booking->booking_number }}</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('admin.bookings.index') }}">Bookings</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.bookings.show', $booking) }}">{{ $booking->booking_number }}</a></li>
        <li class="breadcrumb-item active">Update</li>
    </ol>

    @if ($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <div class="card mb-4" style="max-width:720px">
        <div class="card-body">
            <p class="text-muted">
                {{ $booking->full_name }} &middot; {{ $booking->type_label }} &middot;
                {{ $booking->formatted_date }}, {{ $booking->formatted_time }}
            </p>

            <form method="POST" action="{{ route('admin.bookings.update', $booking) }}">
                @csrf @method('PUT')

                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select">
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" @selected(old('status', $booking->status) === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                    <div class="form-text">Setting Confirmed or Cancelled emails the customer.</div>
                </div>

                <div class="mb-3">
                    <label for="notes" class="form-label">Internal notes</label>
                    <textarea id="notes" name="notes" rows="5" maxlength="2000" class="form-control">{{ old('notes', $booking->notes) }}</textarea>
                </div>

                <button class="btn btn-primary" type="submit">Save</button>
                <a class="btn btn-outline-secondary" href="{{ route('admin.bookings.show', $booking) }}">Cancel</a>
            </form>
        </div>
    </div>
</div>
</x-admin-layout>
