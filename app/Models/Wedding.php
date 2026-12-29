<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/** The single wedding this list belongs to; read with Wedding::sole(). */
#[Fillable(['groom', 'bride'])]
class Wedding extends Model {}
