<?php

namespace App\Actions;

use App\Models\Calculation;

class DeleteCalculation
{
    public function __invoke(Calculation $calculation): void
    {
        $calculation->delete();
    }
}
