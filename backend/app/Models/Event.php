<?php

namespace App\Models;

use App\Enums\EventType;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'type',
        'ts',
        'session_id',
        'idempotency_key',
    ];

    protected $casts = [
        'type' => EventType::class,
        'ts' => 'datetime',
    ];
}
