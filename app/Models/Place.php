<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Place extends Model
{
    protected $fillable = [
        'user_id', 'category_id', 'name', 'location',
        'description', 'estimated_cost', 'priority', 'status',
    ];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function visits(): HasMany { return $this->hasMany(Visit::class); }
    public function packingItems(): HasMany { return $this->hasMany(PackingItem::class); }
}