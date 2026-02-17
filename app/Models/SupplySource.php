<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SupplySource extends Model
{
    /** @use HasFactory<\Database\Factories\SupplySourceFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'description',
    ];

    /**
     * Get the wells that belong to this supply source.
     */
    public function wells(): HasMany
    {
        return $this->hasMany(Well::class);
    }
}
