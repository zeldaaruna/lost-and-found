<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Klaim extends Model
{
    use HasFactory;

    protected $fillable = [
        'claim_code',
        'user_id',
        'laporan_id',
        'claim_date',
        'claimant_relation',
        'contact_information',
        'ownership_proof',
        'ownership_proof_files',
        'additional_notes',
        'claim_status',
        'verified_by',
        'verification_date',
        'verification_notes',
    ];

    protected function casts(): array
    {
        return [
            'claim_date' => 'datetime',
            'verification_date' => 'datetime',
            'ownership_proof_files' => 'array',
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
