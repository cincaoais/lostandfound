<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SearchBookmark extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'user_id',
        'name',
        'search_params',
        'scroll_position',
        'page'
    ];
    
    protected $casts = [
        'search_params' => 'array',
        'scroll_position' => 'integer',
        'page' => 'integer'
    ];

    /**
     * Get the user that owns the bookmark
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'userID');
    }

    /**
     * Create a bookmark from current request
     */
    public static function createFromRequest($request, $userId, $name)
    {
        $searchParams = $request->except(['_token', 'name', 'scroll_position', 'page']);
        
        return self::create([
            'user_id' => $userId,
            'name' => $name,
            'search_params' => $searchParams,
            'scroll_position' => $request->input('scroll_position', 0),
            'page' => $request->input('page', 1)
        ]);
    }
    
    public function getUrlAttribute()
    {
        $params = $this->search_params ?? [];
        $params['bookmark_id'] = $this->id;
        $params['page'] = $this->page ?? 1;
        
        // Determine the correct route based on item_type
        $route = 'items.lost'; // default
        if (isset($params['item_type'])) {
            $route = $params['item_type'] === 'found' ? 'items.found' : 'items.lost';
        }
        
        return route($route, $params);
    }

    /**
     * Scope for user's bookmarks
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }
}