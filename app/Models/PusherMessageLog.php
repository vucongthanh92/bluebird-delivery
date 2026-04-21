<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PusherMessageLog extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'channel_name',
        'message',
    ];
} 