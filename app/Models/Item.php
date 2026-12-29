<?php

namespace App\Models;

use App\Enums\BuyTime;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['category_id', 'name', 'brand', 'is_checked', 'shopee_url', 'tiktok_url', 'budget', 'actual', 'buy_time', 'note'])]
class Item extends Model
{
    protected function casts(): array
    {
        return [
            'is_checked' => 'boolean',
            'budget' => 'integer',
            'actual' => 'integer',
            'buy_time' => BuyTime::class,
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
