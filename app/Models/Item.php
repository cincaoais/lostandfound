<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model {

    use HasFactory;

    // Set primary key to match your database
    protected $primaryKey = 'itemID';
    protected $fillable = [
        'userID',
        'category',
        'size',
        'color',
        'date',
        'location',
        'description',
        'statusID',
        'imageUrl', // This will store base64 data URLs
        'itemType',
        'statusID',
    ];
    protected $casts = [
        'date' => 'date',
    ];

    // Check if item has image
    public function hasImage() {
        return !empty($this->imageUrl);
    }

    // Get image URL (ready to use in src attribute)
    public function getImageUrl() {
        return $this->imageUrl; // Already a complete data URL
    }

    // Relationships
    public function user() {
        return $this->belongsTo(User::class, 'userID', 'userID');
    }

    public function status() {
        return $this->belongsTo(Status::class, 'statusID');
    }

    public function claims() {
        return $this->hasMany(Claim::class, 'itemID');
    }

    public function reportedItems() {
        return $this->hasMany(ReportedItem::class, 'reporterID');
    }

    // Add this method to get status name:
    public function getStatusNameAttribute() {
        return $this->status ? $this->status->name : 'Unknown';
    }

// Add this method to get status color:
    public function getStatusColorAttribute() {
        return $this->status ? $this->status->color : 'gray';
    }
    
    
    /**
 * Get item link when this item is the lost item
 */
public function linkedAsLost()
{
    return $this->hasOne(ItemLink::class, 'lost_item_id', 'itemID');
}

/**
 * Get item link when this item is the found item
 */
public function linkedAsFound()
{
    return $this->hasOne(ItemLink::class, 'found_item_id', 'itemID');
}

/**
 * Get the linked item (if any)
 */
public function linkedItem()
{
    return $this->belongsTo(Item::class, 'linked_item_id', 'itemID');
}

/**
 * Check if this item is resolved
 */
public function isResolved()
{
    return $this->itemType === 'resolved';
}

/**
 * Check if this item is linked to another item
 */
public function isLinked()
{
    return $this->linkedAsLost()->exists() || $this->linkedAsFound()->exists();
}

/**
 * Get the item link relationship (regardless of whether it's lost or found)
 */
public function getItemLinkAttribute()
{
    return $this->linkedAsLost ?: $this->linkedAsFound;
}




}
