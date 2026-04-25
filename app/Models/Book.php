<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title','author','publisher','year','stock',
        'category_id','rack_id','photo'
    ];

    public function category(){
        return $this->belongsTo(Category::class);
    }

    public function rack(){
        return $this->belongsTo(Rack::class);
    }
}