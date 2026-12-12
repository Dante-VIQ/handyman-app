<?php

namespace App\Exceptions;

use RuntimeException;

/** Thrown inside the booking transaction to roll it back with a user-facing message. */
class SlotUnavailable extends RuntimeException
{
    public function __construct(
        string $message = 'That arrival window was just taken. Please choose another time.',
        public string $field = 'appointment_time',
    ) {
        parent::__construct($message);
    }
}
