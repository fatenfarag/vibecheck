<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'organizer_user_id',
        'title',
        'description',
        'starts_at',
        'ends_at',
        'venue',
        'image_path',
        'status',
        'published_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'organizer_user_id' => 'integer',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }

    public function ticketTypes(): HasMany
    {
        return $this->hasMany(TicketType::class);
    }

    public function eventGateStaffs(): HasMany
    {
        return $this->hasMany(EventGateStaff::class);
    }

    public function ticketScanLogs(): HasMany
    {
        return $this->hasMany(TicketScanLog::class);
    }

    public function organizerUser(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
