<?php

namespace App\Models;

use App\Enums\BuyTime;
use App\Support\Photo;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['category_id', 'name', 'brand', 'is_checked', 'shopee_url', 'tiktok_url', 'photo_path', 'photo_url', 'budget', 'actual', 'buy_time', 'note'])]
class Item extends Model
{
    protected static function booted(): void
    {
        static::deleting(fn (Item $item) => Photo::delete($item->photo_path));
    }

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

    /** The uploaded photo if there is one, otherwise the pasted image link. */
    public function photoSrc(): ?string
    {
        // asset() rather than Storage::url(): it follows the host of the request, so photos also load under `artisan serve`.
        return $this->photo_path ? asset('storage/'.$this->photo_path) : $this->photo_url;
    }
}
