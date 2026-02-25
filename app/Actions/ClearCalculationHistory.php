<?php

namespace App\Actions;

use App\Models\Calculation;

class ClearCalculationHistory
{
    public function __invoke(): void
    {
        Calculation::truncate();
    }
}
