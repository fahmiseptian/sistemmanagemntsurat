<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LetterCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'template_html',
        'template_type',
    ];

    public function letters(): HasMany
    {
        return $this->hasMany(Letter::class);
    }

    public function letterRequests(): HasMany
    {
        return $this->hasMany(LetterRequest::class);
    }
}
