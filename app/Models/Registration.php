<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'course', 'message',
        'dob', 'gender', 'nationality', 'previous_education',
        'institution', 'graduation_year', 'major', 'schedule', 'fyda_id',
        'photo_path', 'id_front_path', 'id_back_path', 'id_document_path',
        'ip', 'submitted_at',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'dob'          => 'date',
    ];

    public function hasPhoto(): bool
    {
        return (bool) $this->photo_path;
    }

    public function hasIdDocument(): bool
    {
        return $this->id_document_path || $this->id_front_path || $this->id_back_path;
    }
}
