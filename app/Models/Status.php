<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    use HasFactory;

    protected $fillable = [
        'statusID',
        'userID',
        'itemId',
        'clientId',
        'name',
        'description', 
        'color',
        'status'
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class, 'userID');
    }

    public function item()
    {
        return $this->belongsTo(Item::class, 'itemId');
    }

    public function claims()
    {
        return $this->hasMany(Claim::class, 'statusID');
    }
    /**
     * Get available status options for items
     */
    public static function getItemStatuses()
    {
        return self::whereIn('status', ['pending', 'active', 'claimed', 'resolved', 'rejected', 'expired'])
                   ->orderBy('name')
                   ->get();
    }

    /**
     * Get default status for new items
     */
    public static function getDefaultStatus()
    {
        return self::where('status', 'active')->first() ?? self::first();
    }
}
