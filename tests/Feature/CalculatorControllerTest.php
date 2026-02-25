<?php

use App\Models\Calculation;

it('renders the calculator page with calculations prop', function () {
    Calculation::create(['expression' => '1+1', 'result' => 2]);

    $response = $this->get('/');

    $response->assertStatus(200);
    $response->assertInertia(fn ($page) => $page
        ->component('Calculator/Index')
        ->has('calculations', 1)
    );
});

it('stores a valid expression and redirects with flash', function () {
    $response = $this->post('/calculations', ['expression' => '5+3']);

    $response->assertRedirect();
    $response->assertSessionHas('result');
    $this->assertDatabaseHas('calculations', ['expression' => '5+3']);
});

it('returns validation error for invalid expression', function () {
    $response = $this->post('/calculations', ['expression' => 'bad!!!']);

    $response->assertSessionHasErrors('expression');
    $this->assertDatabaseCount('calculations', 0);
});

it('returns validation error for missing expression', function () {
    $response = $this->post('/calculations', []);

    $response->assertSessionHasErrors('expression');
});

it('deletes a specific calculation', function () {
    $calc = Calculation::create(['expression' => '2+2', 'result' => 4]);

    $response = $this->delete("/calculations/{$calc->id}");

    $response->assertRedirect();
    $this->assertDatabaseMissing('calculations', ['id' => $calc->id]);
});

it('returns 404 for nonexistent calculation', function () {
    $response = $this->delete('/calculations/999');

    $response->assertNotFound();
});

it('clears all calculations', function () {
    Calculation::create(['expression' => '1+1', 'result' => 2]);
    Calculation::create(['expression' => '2+2', 'result' => 4]);
    Calculation::create(['expression' => '3+3', 'result' => 6]);

    $response = $this->delete('/calculations');

    $response->assertRedirect();
    $this->assertDatabaseCount('calculations', 0);
});
