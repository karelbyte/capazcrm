<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HypochloriteMeasurement extends Model
{
    /** @use HasFactory<\Database\Factories\HypochloriteMeasurementFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'well_id',
        'measured_on',
        'measurement',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'measured_on' => 'date',
            'measurement' => 'decimal:2',
        ];
    }

    /**
     * Get the well that owns this measurement.
     */
    public function well(): BelongsTo
    {
        return $this->belongsTo(Well::class);
    }
}
