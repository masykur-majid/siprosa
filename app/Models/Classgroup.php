<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable('class_name', 'grade', 'vocation_id')]
class Classgroup extends Model
{
    public function vocation(): BelongsTo
    {
        return $this->belongsTo(Vocation::class, 'vocation_id');
    }
}