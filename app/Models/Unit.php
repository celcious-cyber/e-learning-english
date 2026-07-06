<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Unit extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'slug', 'sort_order', 'is_published'];

    public function vocabularies(): HasMany
    {
        return $this->hasMany(Vocabulary::class)->orderBy('word');
    }

    public function passage(): HasOne
    {
        return $this->hasOne(ReadingPassage::class);
    }

    public function quizzes(): HasMany
    {
        return $this->hasMany(Quiz::class);
    }
}
