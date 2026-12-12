<?php

use App\Mail\BookingConfirmation;
use App\Mail\NewBookingNotification;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    // Monday 1 March 2027, 09:00 in the business time zone
    $this->travelTo(\Carbon\Carbon::parse('2027-03-01 09:00:00', 'America/Los_Angeles'));
    config(['booking.email.admin' => 'office@example.com', 'booking.capacity_per_slot' => 2]);
});

function payload(array $overrides = []): array
{
    return array_merge([
        'service' => 'estimate',
        'appointment_date' => '2027-03-03', // Wednesday
        'appointment_time' => '09:00',
        'first_name' => 'Ada',
        'last_name' => 'Lovelace',
        'email' => 'ada@example.com',
        'phone' => '(206) 555-0100',
        'address' => '100 Main St',
        'city' => 'Kent',
        'zip' => '98032',
        'job_description' => 'Replace the bathroom vanity and mirror',
    ], $overrides);
}

test('a valid booking is saved, redirects to its token page and emails both sides', function () {
    Mail::fake();

    $response = $this->post(route('booking.submit'), payload());

    $booking = Booking::firstOrFail();
    $response->assertRedirect(route('booking.confirm', $booking));

    expect($booking->type)->toBe('estimate')
        ->and($booking->status)->toBe('pending')
        ->and($booking->phone)->toBe('2065550100');

    Mail::assertSent(BookingConfirmation::class, fn ($m) => $m->hasTo('ada@example.com'));
    Mail::assertSent(NewBookingNotification::class, fn ($m) => $m->hasTo('office@example.com'));
});

test('availability lists windows for a weekday and none for Sunday', function () {
    $this->postJson(route('booking.checkAvailability'), ['date' => '2027-03-03'])
        ->assertOk()
        ->assertJsonCount(6, 'available_slots');

    $this->postJson(route('booking.checkAvailability'), ['date' => '2027-03-07']) // Sunday
        ->assertOk()
        ->assertJson(['is_available' => false]);
});

test('Sundays cannot be booked by posting directly', function () {
    $this->post(route('booking.submit'), payload(['appointment_date' => '2027-03-07']))
        ->assertSessionHasErrors('appointment_time');

    expect(Booking::count())->toBe(0);
});

test('windows inside the minimum notice period are rejected', function () {
    // It is Monday 09:00 and 12 hours notice is required
    $this->post(route('booking.submit'), payload(['appointment_date' => '2027-03-01', 'appointment_time' => '11:00']))
        ->assertSessionHasErrors('appointment_time');
});

test('dates beyond the booking horizon are rejected', function () {
    $this->post(route('booking.submit'), payload(['appointment_date' => '2027-12-01']))
        ->assertSessionHasErrors('appointment_time');
});

test('a full window cannot be double booked', function () {
    Mail::fake();

    foreach (['a@example.com', 'b@example.com'] as $email) {
        $this->post(route('booking.submit'), payload(['email' => $email]))->assertRedirect();
    }

    $this->post(route('booking.submit'), payload(['email' => 'c@example.com']))
        ->assertSessionHasErrors('appointment_time');

    expect(Booking::count())->toBe(2);
});

test('one customer cannot hold two bookings on the same day', function () {
    Mail::fake();

    $this->post(route('booking.submit'), payload())->assertRedirect();
    $this->post(route('booking.submit'), payload(['appointment_time' => '11:00']))
        ->assertSessionHasErrors('appointment_date');
});

test('addresses outside the service area are rejected', function () {
    $this->post(route('booking.submit'), payload(['zip' => '90210']))
        ->assertSessionHasErrors('zip');
});

test('photos are stored on the private disk', function () {
    Mail::fake();
    Storage::fake('local');

    $this->post(route('booking.submit'), payload([
        'photos' => [UploadedFile::fake()->image('sink.jpg')],
    ]))->assertRedirect();

    $booking = Booking::firstOrFail();

    expect($booking->photos)->toHaveCount(1);
    Storage::disk('local')->assertExists($booking->photos[0]);
});

test('guests cannot view booking photos', function () {
    $booking = Booking::create([
        'type' => 'estimate', 'appointment_date' => '2027-03-03', 'appointment_time' => '09:00',
        'first_name' => 'A', 'last_name' => 'B', 'email' => 'a@example.com', 'phone' => '2065550100',
        'address' => '1 St', 'city' => 'Kent', 'zip' => '98032', 'job_description' => 'Fix the door hinge',
        'photos' => ['booking_photos/x/y.jpg'],
    ]);

    $this->get(route('admin.bookings.photo', [$booking, 0]))->assertRedirect(route('login'));
});

test('staff can open the admin bookings list', function () {
    Role::findOrCreate('master', 'web');
    $staff = User::factory()->create();
    $staff->syncRoles(['master']);

    $this->actingAs($staff)->get(route('admin.bookings.index'))->assertOk();
});
