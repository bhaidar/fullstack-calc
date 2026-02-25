<?php

use App\Actions\EvaluateExpression;
use App\Models\Calculation;
use Illuminate\Validation\ValidationException;

beforeEach(function () {
    $this->action = new EvaluateExpression;
});

it('evaluates addition', function () {
    $calc = ($this->action)('5+3');

    expect($calc)->toBeInstanceOf(Calculation::class);
    expect((float) $calc->result)->toBe(8.0);
    $this->assertDatabaseHas('calculations', ['expression' => '5+3']);
});

it('evaluates subtraction', function () {
    $calc = ($this->action)('10-4');

    expect((float) $calc->result)->toBe(6.0);
    $this->assertDatabaseHas('calculations', ['expression' => '10-4']);
});

it('evaluates multiplication', function () {
    $calc = ($this->action)('6*7');

    expect((float) $calc->result)->toBe(42.0);
    $this->assertDatabaseHas('calculations', ['expression' => '6*7']);
});

it('evaluates division', function () {
    $calc = ($this->action)('20/5');

    expect((float) $calc->result)->toBe(4.0);
    $this->assertDatabaseHas('calculations', ['expression' => '20/5']);
});

it('evaluates exponentiation', function () {
    $calc = ($this->action)('2^8');

    expect((float) $calc->result)->toBe(256.0);
    $this->assertDatabaseHas('calculations', ['expression' => '2^8']);
});

it('evaluates square root', function () {
    $calc = ($this->action)('sqrt(144)');

    expect((float) $calc->result)->toBe(12.0);
    $this->assertDatabaseHas('calculations', ['expression' => 'sqrt(144)']);
});

it('evaluates nested parentheses', function () {
    $calc = ($this->action)('(3+4)*2');

    expect((float) $calc->result)->toBe(14.0);
});

it('evaluates complex chained expression', function () {
    $calc = ($this->action)('sqrt((((9*9)/12)+(13-4))*2)');

    expect(round((float) $calc->result, 4))->toBe(round(5.6124860801609, 4));
});

it('evaluates complex expression with sqrt and exponent', function () {
    $calc = ($this->action)('(sqrt((((9*9)/12)+(13-4))*2))^2');

    expect((float) $calc->result)->toBe(31.5);
});

it('throws validation exception for invalid characters', function () {
    ($this->action)('invalid!!!');
})->throws(ValidationException::class);

it('throws validation exception for bad syntax', function () {
    ($this->action)('5++3');
})->throws(ValidationException::class);

it('throws validation exception for division by zero', function () {
    ($this->action)('5/0');
})->throws(ValidationException::class);

it('creates a database record on success', function () {
    $this->assertDatabaseCount('calculations', 0);

    ($this->action)('1+1');

    $this->assertDatabaseCount('calculations', 1);
});

it('does not create a database record on failure', function () {
    try {
        ($this->action)('bad!!!');
    } catch (ValidationException) {
    }

    $this->assertDatabaseCount('calculations', 0);
});
