<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    public function category(){
        return $this->belongsTo(Category::class);
    }
    public function assignments()
    {
        return $this->hasMany(ItemAssignment::class);
    }

    public function currentAssignment()
    {
        return $this->hasOne(ItemAssignment::class)->whereNull('returned_at')->latestOfMany();
    }
    protected $fillable = ['name', 'category_id', 'status'];

}

