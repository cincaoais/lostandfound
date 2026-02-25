<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model {

    use HasFactory;

    protected $table = 'audit_logs';
    protected $fillable = [
        'userID',
        'comment',
        'timestamp',
        'adminID',
        'action',
        'statusID',
        'itemID',
        'clientID'
    ];
    protected $casts = [
        'timestamp' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function user() {
        return $this->belongsTo(User::class, 'userID');
    }

    public function admin() {
        return $this->belongsTo(Admin::class, 'adminID');
    }

    public function status() {
        return $this->belongsTo(Status::class, 'statusID', 'id');
    }

    public function item() {
        return $this->belongsTo(Item::class, 'itemID', 'itemID');
    }

// Helper methods for item status logs
    public function isItemRelated() {
        return !is_null($this->clientID) ||
                in_array(strtolower($this->action), ['item created', 'item notifications created', 'status change']);
    }

    public function getItemTypeAttribute() {
        return $this->item ? ucfirst($this->item->itemType) : null;
    }

    public function getItemCategoryAttribute() {
        return $this->item ? $this->item->category : null;
    }

    public function getItemLocationAttribute() {
        return $this->item ? $this->item->location : null;
    }

    public function getItemPostedByAttribute() {
        return $this->item && $this->item->user ? $this->item->user->username : null;
    }
    
}
