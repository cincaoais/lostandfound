<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemLink extends Model
{
    use HasFactory;

    protected $fillable = [
        'lost_item_id',
        'found_item_id',
        'linked_by',
        'linking_reason',
        'status'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the lost item
     */
    public function lostItem()
    {
        return $this->belongsTo(Item::class, 'lost_item_id', 'itemID');
    }

    /**
     * Get the found item
     */
    public function foundItem()
    {
        return $this->belongsTo(Item::class, 'found_item_id', 'itemID');
    }

    /**
     * Get the admin who linked the items
     */
    public function linkedBy()
    {
        return $this->belongsTo(Admin::class, 'linked_by', 'adminID');
    }
}