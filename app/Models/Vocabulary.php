<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vocabulary extends Model
{
    use HasFactory;

    protected $table = 'vocabularies';

    protected $fillable = ['unit_id', 'word', 'part_of_speech', 'meaning', 'example'];

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }
}
