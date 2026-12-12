<x-admin-layout>
<div class="container-fluid px-4">
    <h1 class="mt-4">Bookings</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('analysis') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">All bookings</li>
    </ol>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="mb-3 d-flex flex-wrap gap-2">
        @foreach ($statusCounts as $status => $count)
            <a class="btn btn-sm {{ ($filters['status'] ?? 'all') === $status ? 'btn-primary' : 'btn-outline-secondary' }}"
                href="{{ route('admin.bookings.index', ['status' => $status]) }}">
                {{ ucfirst($status) }} <span class="badge bg-light text-dark">{{ $count }}</span>
            </a>
        @endforeach
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.bookings.index') }}" class="row g-2">
                <div class="col-md-3">
                    <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control"
                        placeholder="Name, phone, email, address, number">
                </div>
                <div class="col-md-2">
                    <select name="service" class="form-select">
                        <option value="all">All services</option>
                        @foreach ($services as $key => $service)
                            <option value="{{ $key }}" @selected(($filters['service'] ?? '') === $key)>{{ $service['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2"><input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="form-control" aria-label="From date"></div>
                <div class="col-md-2"><input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="form-control" aria-label="To date"></div>
                <input type="hidden" name="status" value="{{ $filters['status'] ?? 'all' }}">
                <div class="col-md-3 d-flex gap-2">
                    <button class="btn btn-primary" type="submit">Filter</button>
                    <a class="btn btn-outline-secondary" href="{{ route('admin.bookings.index') }}">Reset</a>
                    <a class="btn btn-outline-success" href="{{ route('admin.bookings.export', request()->query()) }}">Export CSV</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card mb-4">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead>
                    <tr>
                        <th>Date</th><th>Window</th><th>Customer</th><th>Service</th><th>Location</th><th>Status</th><th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $booking)
                        <tr>
                            <td>{{ $booking->appointment_date->format('D, M j') }}</td>
                            <td>{{ $booking->formatted_time }}</td>
                            <td>{{ $booking->full_name }}<br><small class="text-muted">{{ $booking->phone }}</small></td>
                            <td>{{ $booking->type_label }}</td>
                            <td>{{ $booking->city }} {{ $booking->zip }}</td>
                            <td>
                                <span class="badge bg-{{ ['pending' => 'warning', 'confirmed' => 'success', 'completed' => 'secondary', 'cancelled' => 'danger'][$booking->status] ?? 'light' }}">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.bookings.show', $booking) }}">Open</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">No bookings match these filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">{{ $bookings->links() }}</div>
    </div>
</div>
</x-admin-layout>
