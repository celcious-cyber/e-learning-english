<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReadingPassage extends Model
{
    use HasFactory;

    protected $table = 'reading_passages';

    protected $fillable = ['unit_id', 'title', 'text'];

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }
}
