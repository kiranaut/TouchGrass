<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Visit extends Model
{
    protected $fillable = ['place_id', 'visit_date', 'rating', 'notes'];

    protected $casts = ['visit_date' => 'date'];

    public function place(): BelongsTo { return $this->belongsTo(Place::class); }
}