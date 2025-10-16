<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;


class User_module extends Pivot
{
    use HasFactory;
  
    protected $fillable= ['user_id', 'module_id', 'active'];
  
    public function user(){
        return $this->belongsTo(User::class);
    }
}

