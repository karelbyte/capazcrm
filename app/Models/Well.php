<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Well extends Model
{
    /** @use HasFactory<\Database\Factories\WellFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'supply_source_id',
        'description',
        'address',
    ];

    /**
     * Get the supply source for this well.
     */
    public function supplySource(): BelongsTo
    {
        return $this->belongsTo(SupplySource::class);
    }

    /**
     * Get measurements registered for this well.
     */
    public function measurements(): HasMany
    {
        return $this->hasMany(WellMeasurement::class);
    }

    /**
     * Get hypochlorite measurements registered for this well.
     */
    public function hypochloriteMeasurements(): HasMany
    {
        return $this->hasMany(HypochloriteMeasurement::class);
    }
}
