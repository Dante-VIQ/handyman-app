<?php

use App\Models\Booking;

beforeEach(function () {
    // Monday 1 March 2027, 09:00 in the business time zone
    $this->travelTo(\Carbon\Carbon::parse('2027-03-01 09:00:00', 'America/Los_Angeles'));
});

function makeBooking(array $overrides = []): Booking
{
    return Booking::create(array_merge([
        'type' => 'estimate',
        'appointment_date' => '2027-03-03',
        'appointment_time' => '09:00',
        'first_name' => 'Test',
        'last_name' => 'Customer',
        'email' => 'customer@example.com',
        'phone' => '2065550100',
        'address' => '100 Main St',
        'city' => 'Kent',
        'zip' => '98032',
        'job_description' => 'Fix a leaking kitchen faucet',
    ], $overrides));
}

test('new bookings get an unguessable public token', function () {
    expect(makeBooking()->public_token)->toBeString()->toHaveLength(40);
});

test('booking pages cannot be reached with the numeric id', function () {
    $booking = makeBooking();

    $this->get('/booking/confirm/' . $booking->id)->assertNotFound();
    $this->post('/booking/' . $booking->id . '/cancel')->assertNotFound();
    $this->post('/booking/' . $booking->id . '/reschedule')->assertNotFound();
});

test('a pending booking can be cancelled with its token', function () {
    Mail::fake();
    $booking = makeBooking();

    $this->postJson(route('booking.cancel', $booking))->assertOk()->assertJson(['success' => true]);

    expect($booking->fresh()->status)->toBe('cancelled');
});

test('the honeypot field rejects bot submissions', function () {
    $this->postJson(route('booking.submit'), ['website' => 'http://spam.example'])
        ->assertStatus(422)
        ->assertJsonValidationErrors('website');
});

test('the confirmation page is not indexable', function () {
    $this->get(route('booking.confirm', makeBooking()))
        ->assertOk()
        ->assertSee('noindex', false);
});
