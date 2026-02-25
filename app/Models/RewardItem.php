<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RewardItem extends Model
{
    use HasFactory;

    protected $table = 'reward_items';
    protected $primaryKey = 'rewarditemID';

    protected $fillable = [
        'name',
        'description',
        'pointcost',
        'imageUrl'
    ];

    protected $casts = [
        'pointcost' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function rewardClaims()
    {
        return $this->hasMany(RewardClaims::class, 'rewardItemID', 'rewarditemID');
    }

    // Accessor to get the primary key value
    public function getIdAttribute()
    {
        return $this->rewarditemID;
    }
}