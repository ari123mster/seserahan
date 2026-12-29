<?php

namespace App\Models;

use App\Enums\Section;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['section', 'name'])]
class Category extends Model
{
    protected function casts(): array
    {
        return [
            'section' => Section::class,
        ];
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
