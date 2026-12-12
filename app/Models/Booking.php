<?php

namespace App\Models;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'booking_number',
        'public_token',
        'type',
        'appointment_date',
        'appointment_time',
        'first_name',
        'last_name',
        'email',
        'phone',
        'relationship',
        'address',
        'city',
        'zip',
        'job_description',
        'photos',
        'resident_name',
        'attendees',
        'special_requests',
        'status',
        'confirmed_at',
        'cancelled_at',
        'reminder_sent_at',
        'notes'
    ];

    protected $casts = [
        'appointment_date' => 'date',
        'confirmed_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'reminder_sent_at' => 'datetime',
        'attendees' => 'integer',
        'photos' => 'array',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($booking) {
            $booking->booking_number = 'AP-' . strtoupper(uniqid());
            // Unguessable token used in every customer-facing link (never the numeric id)
            $booking->public_token = \Illuminate\Support\Str::random(40);
            $booking->status = 'pending';
        });
    }

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function followUps()
    {
        return $this->hasMany(BookingFollowUp::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeConfirmed($query)
    {
        return $query->where('status', 'confirmed');
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }

    public function scopeUpcoming($query)
    {
        return $query->where('appointment_date', '>=', now()->toDateString())
                     ->where('status', 'confirmed');
    }

    public function scopeToday($query)
    {
        return $query->where('appointment_date', today())
                     ->where('status', 'confirmed');
    }

    // Accessors
    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    public function getFormattedDateAttribute()
    {
        return $this->appointment_date->format('l, F j, Y');
    }

    /** Arrival window, e.g. "9:00 - 11:00 AM" (business time). */
    public function getFormattedTimeAttribute()
    {
        $start = Carbon::createFromFormat('H:i', $this->appointment_time);
        $end = $start->copy()->addMinutes((int) config('booking.window_minutes', 120));

        return $start->format('g:i') . ' - ' . $end->format('g:i A');
    }

    public function getDurationAttribute()
    {
        return config("booking.services.{$this->type}.duration", 60);
    }

    public function getTypeLabelAttribute()
    {
        return config("booking.services.{$this->type}.label", Str::headline((string) $this->type));
    }

    public function getFullAddressAttribute()
    {
        return trim(implode(', ', array_filter([$this->address, $this->city, 'WA ' . $this->zip])));
    }

    // Methods
    public function confirm()
    {
        $this->update([
            'status' => 'confirmed',
            'confirmed_at' => now()
        ]);
    }

    public function cancel($reason = null)
    {
        $this->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'notes' => trim($this->notes . "\nCancellation reason: " . ($reason ?: 'not given'))
        ]);
    }

    public function isUpcoming()
    {
        return in_array($this->status, ['pending', 'confirmed'], true) &&
               $this->appointment_date->toDateString() >= Carbon::now(config('booking.timezone'))->toDateString();
    }

    public function shouldSendReminder()
    {
        $reminderDate = $this->appointment_date->subDay();
        return $this->status === 'confirmed' &&
               now()->toDateString() === $reminderDate->toDateString() &&
               !$this->reminder_sent_at;
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'booking_service', 'booking_id', 'service_id')
                    ->withTimestamps();
    }
}
