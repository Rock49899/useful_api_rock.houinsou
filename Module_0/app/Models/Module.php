<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Module extends Model
{
    use HasFactory;
  
    protected $fillable= [ 'name', 'description'];
  
    
    public function user()
    {
        return $this->belongsToMany(User::class)
            ->using(User_module::class)
            ->withPivot('active');
    }

}


