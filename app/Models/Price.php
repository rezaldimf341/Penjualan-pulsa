<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Price extends Model
{
    protected $fillable = [
        'category_id', 'category_name', 'category_slug',
        'type', 'nominal', 'price', 'status'
    ];
    protected $casts = [
        'nominal' => 'decimal:2',
        'price' => 'decimal:2',
    ];
    public function category(): BelongsTo
    {
        return $this->belongsTo(PriceCategory::class, 'category_id');
    }
}