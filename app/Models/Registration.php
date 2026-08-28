<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'course', 'message',
        'photo_path', 'id_document_path', 'ip', 'submitted_at',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
    ];

    public function hasPhoto(): bool
    {
        return (bool) $this->photo_path;
    }

    public function hasIdDocument(): bool
    {
        return (bool) $this->id_document_path;
    }
}
