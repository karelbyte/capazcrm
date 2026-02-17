<?php

use Illuminate\Support\Facades\Schema;

it('has vehicles table with required columns', function () {
    expect(Schema::hasTable('vehicles'))->toBeTrue();

    expect(Schema::hasColumns('vehicles', [
        'code',
        'license_plate',
        'brand',
        'model',
        'year',
        'color',
        'is_active',
        'notes',
    ]))->toBeTrue();
});
