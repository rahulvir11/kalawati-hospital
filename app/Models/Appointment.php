<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Appointment extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'doctor_name',
        'patient_name',
        'patient_email',
        'patient_phone',
        'appointment_date',
        'appointment_time',
        'symptoms',
        'status',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'appointment_date' => 'date',
        'appointment_time' => 'datetime:H:i',
    ];

    /**
     * Appointment status constants
     */
    const STATUS_PENDING = 'pending';
    const STATUS_CONFIRMED = 'confirmed';
    const STATUS_COMPLETED = 'completed';
    const STATUS_CANCELLED = 'cancelled';

    /**
     * Get all available statuses
     *
     * @return array
     */
    public static function getStatuses()
    {
        return [
            self::STATUS_PENDING => 'Pending',
            self::STATUS_CONFIRMED => 'Confirmed',
            self::STATUS_COMPLETED => 'Completed',
            self::STATUS_CANCELLED => 'Cancelled',
        ];
    }

    /**
     * Get the user that owns the appointment.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope a query to only include appointments for a specific date.
     */
    public function scopeForDate($query, $date)
    {
        return $query->whereDate('appointment_date', $date);
    }

    /**
     * Scope a query to only include appointments with a specific status.
     */
    public function scopeWithStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope a query to only include upcoming appointments.
     */
    public function scopeUpcoming($query)
    {
        return $query->where('appointment_date', '>=', Carbon::today())
                    ->orderBy('appointment_date', 'asc')
                    ->orderBy('appointment_time', 'asc');
    }

    /**
     * Scope a query to only include past appointments.
     */
    public function scopePast($query)
    {
        return $query->where('appointment_date', '<', Carbon::today())
                    ->orderBy('appointment_date', 'desc');
    }

    /**
     * Get the formatted appointment date.
     */
    public function getFormattedDateAttribute()
    {
        return $this->appointment_date->format('F j, Y');
    }

    /**
     * Get the formatted appointment time.
     */
    public function getFormattedTimeAttribute()
    {
        return Carbon::parse($this->appointment_time)->format('g:i A');
    }

    /**
     * Get the full formatted appointment datetime.
     */
    public function getFormattedDatetimeAttribute()
    {
        return $this->formatted_date . ' at ' . $this->formatted_time;
    }

    /**
     * Check if the appointment is upcoming.
     */
    public function isUpcoming()
    {
        return $this->appointment_date >= Carbon::today();
    }

    /**
     * Check if the appointment is today.
     */
    public function isToday()
    {
        return $this->appointment_date->isToday();
    }

    /**
     * Check if the appointment can be cancelled.
     */
    public function canBeCancelled()
    {
        return in_array($this->status, [self::STATUS_PENDING, self::STATUS_CONFIRMED]) 
               && $this->isUpcoming();
    }

    /**
     * Get the status badge color for UI display.
     */
    public function getStatusColorAttribute()
    {
        switch ($this->status) {
            case self::STATUS_PENDING:
                return 'yellow';
            case self::STATUS_CONFIRMED:
                return 'blue';
            case self::STATUS_COMPLETED:
                return 'green';
            case self::STATUS_CANCELLED:
                return 'red';
            default:
                return 'gray';
        }
    }
}
