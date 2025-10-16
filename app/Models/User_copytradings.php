<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class User_copytradings extends Model
{
    use HasFactory;



    public function dcopytrading(){
        return $this->belongsTo(Copytrading::class, 'cptrading', 'id');
    }

    public function cuser(){
    	return $this->belongsTo(User::class, 'user', 'id');
    }
}
