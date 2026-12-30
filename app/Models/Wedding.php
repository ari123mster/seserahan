<?php

namespace App\Models;

use App\Enums\Theme;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/** The single wedding this list belongs to; read with Wedding::sole(). */
#[Fillable(['groom', 'bride', 'theme'])]
class Wedding extends Model
{
    protected function casts(): array
    {
        return [
            'theme' => Theme::class,
        ];
    }
}
