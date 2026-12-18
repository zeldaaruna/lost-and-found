<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengembalian extends Model
{
    use HasFactory;

    protected $fillable = [
        'return_code',
        'user_id',
        'laporan_id',
        'return_date',
        'contact_information',
        'found_photo',
        'additional_notes',
        'return_status',
        'verified_by',
        'verification_date',
        'verification_notes',
    ];

    protected function casts(): array
    {
        return [
            'return_date' => 'datetime',
            'verification_date' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function laporan(): BelongsTo
    {
        return $this->belongsTo(Laporan::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
