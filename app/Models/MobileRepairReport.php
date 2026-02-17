<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MobileRepairReport extends Model
{
    /** @use HasFactory<\Database\Factories\MobileRepairReportFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'vehicle_id',
        'driver_id',
        'receiving_mechanic_id',
        'entry_at',
        'reported_issue',
        'service_type',
        'revision',
        'observations',
        'exit_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'entry_at' => 'datetime',
            'exit_at' => 'datetime',
        ];
    }

    /**
     * Get the mobile unit assigned to the report.
     */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    /**
     * Get the driver associated with the report.
     */
    public function driver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    /**
     * Get the receiving mechanic associated with the report.
     */
    public function receivingMechanic(): BelongsTo
    {
        return $this->belongsTo(User::class, 'receiving_mechanic_id');
    }
}
