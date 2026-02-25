<?php

namespace App\Http\Controllers;

use App\Actions\ClearCalculationHistory;
use App\Actions\DeleteCalculation;
use App\Actions\EvaluateExpression;
use App\Actions\GetCalculationHistory;
use App\Http\Requests\StoreCalculationRequest;
use App\Models\Calculation;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class CalculatorController extends Controller
{
    public function index(): Response
    {
        $calculations = (new GetCalculationHistory)();

        return Inertia::render('Calculator/Index', [
            'calculations' => $calculations,
        ]);
    }

    public function store(StoreCalculationRequest $request): RedirectResponse
    {
        $calculation = (new EvaluateExpression)($request->validated('expression'));

        return redirect()->back()->with([
            'result' => $calculation->result,
            'calculation' => $calculation,
        ]);
    }

    public function destroy(Calculation $calculation): RedirectResponse
    {
        (new DeleteCalculation)($calculation);

        return redirect()->back();
    }

    public function destroyAll(): RedirectResponse
    {
        (new ClearCalculationHistory)();

        return redirect()->back();
    }
}
