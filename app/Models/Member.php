<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'id_document', 
        'status', 'notes', 'approved_at'
    ];
    
    protected $casts = [
        'approved_at' => 'datetime',
    ];
}