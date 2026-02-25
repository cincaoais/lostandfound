<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'notificationID',
        'userID',
        'message',
        'timestamp',
        'is_read',
        'data'
    ];

    protected $casts = [
        'timestamp' => 'datetime',
        'is_read' => 'boolean',
        'data' => 'json'
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class, 'userID');
    }
}
