<?php

namespace App\Models;

use App\Enums\CategoryIcon;
use App\Enums\Section;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['section', 'name', 'icon'])]
class Category extends Model
{
    protected function casts(): array
    {
        return [
            'section' => Section::class,
        ];
    }

    /**
     * Not a plain enum cast on purpose: a stored value that is no longer in the enum (an icon retired in a later
     * version) would make the cast throw on every page that lists categories, the edit form included, so it could
     * not even be corrected in the app. It reads as the plain box instead.
     */
    protected function icon(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => CategoryIcon::tryFrom((string) $value) ?? CategoryIcon::Kotak,
            set: fn (CategoryIcon|string $value) => $value instanceof CategoryIcon ? $value->value : $value,
        );
    }

    public function items(): HasMany
    {
        return $this->hasMany(Item::class)->orderBy('id');
    }

    public function budgetTotal(): int
    {
        return (int) $this->items->sum('budget');
    }

    public function actualTotal(): int
    {
        return (int) $this->items->sum('actual');
    }

    public function checkedCount(): int
    {
        return $this->items->where('is_checked', true)->count();
    }
}
