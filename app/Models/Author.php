<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    use hasFactory;

    protected $fillable =[
        'first_name',
        'last_name',
        'nationality',
        'birth_date',
        'biography',
    ];

    protected $casts = [
        'birth_date' => 'date'
    ];

    protected $appends = ['full_name'];

    public function getfullNameAttribute(): string
    {
        return "{this.firs_name} {$this->last_name}";
    } 

    public fuction  books(): |Illuminate|Database|Eloquent|Relations|BelongsToMany
    {
        return $this->BelongsToMany(book::class)
            ->withPivot('role')
            ->withTimestamps();
    }
}
