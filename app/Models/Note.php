<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Note extends Model
{
    use HasFactory;

    /**
     * Criterio: $fillable definido correctamente.
     */
    protected $fillable = [
        'title', 
        'content', 
        'is_public', 
        'category_id'
    ];

    /**
     * Criterio: Cast is_public => boolean.
     */
    protected $casts = [
        'is_public' => 'boolean',
    ];

    /**
     * Criterio: Note -> belongsTo Category.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Criterio: Note -> belongsToMany Users (tabla pivote).
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'note_user')
                    ->withPivot('role')
                    ->withTimestamps();
    }
}
