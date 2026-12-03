<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Document extends Model
{
    use HasFactory;

    /**
     * owner_id is deliberately NOT fillable: ownership is assigned by the
     * server from the authenticated user, so it cannot be spoofed through
     * request input.
     */
    protected $fillable = ['title', 'body', 'department', 'sensitivity'];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function sensitivityLabel(): string
    {
        return match ($this->sensitivity) {
            1 => 'Public',
            2 => 'Internal',
            3 => 'Confidential',
            default => 'Secret',
        };
    }
}
