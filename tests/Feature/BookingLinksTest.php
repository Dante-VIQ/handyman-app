<?php

use App\Models\Booking;

function makeBooking(array $overrides = []): Booking
{
    return Booking::create(array_merge([
        'type' => 'tour',
        'appointment_date' => now()->addDays(3)->toDateString(),
        'appointment_time' => '10:00',
        'first_name' => 'Test',
        'last_name' => 'Customer',
        'email' => 'customer@example.com',
        'phone' => '2065550100',
        'relationship' => 'self',
        'attendees' => 1,
    ], $overrides));
}

test('new bookings get an unguessable public token', function () {
    $booking = makeBooking();

    expect($booking->public_token)->toBeString()->toHaveLength(40);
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
