<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'user_id',
        'location_id',
        'title',
        'description',
        'before_photo',
        'after_photo',
        'repair_note',
        'status',
    ];

    // ── Relationships ──
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class)->whereNull('parent_id');
    }

    public function allComments()
    {
        return $this->hasMany(Comment::class);
    }

    // ── Helpers ──
    public function statusLabel(): string
    {
        return match ($this->status) {
            'pending' => 'Menunggu',
            'process' => 'Diproses',
            'repair'  => 'Diperbaiki',
            'done'    => 'Selesai',
            default   => $this->status,
        };
    }

    public function statusColor(): string
    {
        return match ($this->status) {
            'pending' => 'yellow',
            'process' => 'blue',
            'repair'  => 'orange',
            'done'    => 'green',
            default   => 'gray',
        };
    }
}
