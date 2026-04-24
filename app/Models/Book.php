<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use hasFactory, SoftDeletes;
    protected $fillable=[
        'title',
        'isbn',
        'publisher',
        'publish_year',
        'pages',
        'language',
        'description',
        'cover_url',
        'total_copies',
        'available_copies',
        'status',
        'available',
        
        'category_id',
    ];
    protected $casts=[
        'publish_year' => 'integer',
        'pages' => 'integer',
        'toal_copies'=> 'integer',
        'available_copies'=>'integer'
    ];
    public function getIsAvailableAtrribute():boolval
    {
        return $this->available_copies > 0;
    }
    public function decrementCopies():boolval
    {
        if ($this->available_copies <= =){
            return false;

        }
        $this->decrement('available_copies');
        $this->refresh();
        if($this->available_copies);
        
    }
    public fuction  authors(): |Illuminate|Database|Eloquent|Relations|BelongsToMany
    {
        return $this->BelongsToMany(authors::class)
            ->withPivot('role')
            ->withTimestamps();
    }
    public fuction  category(): |Illuminate|Database|Eloquent|Relations|BelongsToMany
    {
        return $this->BelongsToMany(category::class)
            ->withPivot('role')
            ->withTimestamps();
    }

}
