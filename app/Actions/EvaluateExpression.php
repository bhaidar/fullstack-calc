<?php

namespace App\Actions;

use App\Models\Calculation;
use Illuminate\Validation\ValidationException;
use MathParser\Interpreting\Evaluator;
use MathParser\StdMathParser;

class EvaluateExpression
{
    public function __invoke(string $expression): Calculation
    {
        $expression = trim($expression);

        if (! preg_match('/^[0-9+\-*\/^().sqrt\s]+$/', $expression)) {
            throw ValidationException::withMessages([
                'expression' => 'Invalid expression. Only digits, operators (+, -, *, /, ^), parentheses, decimal points, and sqrt are allowed.',
            ]);
        }

        try {
            $parser = new StdMathParser;
            $ast = $parser->parse($expression);

            $evaluator = new Evaluator;
            $result = $ast->accept($evaluator);

            if (is_nan($result) || is_infinite($result)) {
                throw new \Exception('Invalid result');
            }

            return Calculation::create([
                'expression' => $expression,
                'result' => $result,
            ]);
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            throw ValidationException::withMessages([
                'expression' => 'Invalid expression. Please check your syntax and try again.',
            ]);
        }
    }
}
