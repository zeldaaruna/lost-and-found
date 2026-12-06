<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barang extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_name',
        'category',
        'color',
        'description',
        'item_type',
        'item_date',
        'location',
        'detail_location',
        'photo',
        'item_status',
    ];

    protected function casts(): array
    {
        return [
            'item_date' => 'datetime',
        ];
    }

    public function laporans(): HasMany
    {
        return $this->hasMany(Laporan::class);
    }
}
