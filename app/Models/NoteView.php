<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NoteView extends Model
{
    protected $fillable = [
        'note_id',
        'user_id',
        'ip_address',
        'user_agent',
        'viewed_at',
    ];

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'viewed_at' => 'datetime',
        ];
    }

    public function note()
    {
        return $this->belongsTo(Note::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
