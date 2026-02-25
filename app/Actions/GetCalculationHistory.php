<?php

namespace App\Actions;

use App\Models\Calculation;
use Illuminate\Database\Eloquent\Collection;

class GetCalculationHistory
{
    /** @return Collection<int, Calculation> */
    public function __invoke(): Collection
    {
        return Calculation::orderByDesc('created_at')->get();
    }
}
