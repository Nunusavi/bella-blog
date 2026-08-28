<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    protected $fillable = ['name', 'email', 'phone', 'course', 'message', 'ip', 'submitted_at'];

    protected $casts = [
        'submitted_at' => 'datetime',
    ];
}
