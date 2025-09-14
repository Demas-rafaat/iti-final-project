<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class blog extends Model
{

    protected $fillable=[
        'name',
        'description',
        'photo',
        'user_id',
    ];

    public function user(){

        return $this->belongsTo(User::class);
    }
}
