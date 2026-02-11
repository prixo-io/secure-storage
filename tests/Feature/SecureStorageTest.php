<?php

use Native\Mobile\Facades\SecureStorage;

it('renders the secure storage page', function () {
    $this->withoutVite();

    $response = $this->get(route('secure-storage.index'));

    $response->assertOk();
});

it('stores a value via SET', function () {
    SecureStorage::shouldReceive('set')
        ->once()
        ->with('api_token', 'abc123')
        ->andReturn(true);

    $response = $this->postJson(route('secure-storage.store'), [
        'key' => 'api_token',
        'value' => 'abc123',
    ]);

    $response->assertOk()
        ->assertJson([
            'operation' => 'SET',
            'key' => 'api_token',
            'value' => 'abc123',
            'result' => true,
        ]);
});

it('retrieves a value via GET', function () {
    SecureStorage::shouldReceive('get')
        ->once()
        ->with('api_token')
        ->andReturn('abc123');

    $response = $this->postJson(route('secure-storage.show'), [
        'key' => 'api_token',
    ]);

    $response->assertOk()
        ->assertJson([
            'operation' => 'GET',
            'key' => 'api_token',
            'result' => 'abc123',
        ]);
});

it('deletes a value via DELETE', function () {
    SecureStorage::shouldReceive('delete')
        ->once()
        ->with('api_token')
        ->andReturn(true);

    $response = $this->postJson(route('secure-storage.destroy'), [
        'key' => 'api_token',
    ]);

    $response->assertOk()
        ->assertJson([
            'operation' => 'DELETE',
            'key' => 'api_token',
            'result' => true,
        ]);
});

it('validates key is required for SET', function () {
    $response = $this->postJson(route('secure-storage.store'), [
        'value' => 'abc123',
    ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors(['key']);
});

it('validates value is required for SET', function () {
    $response = $this->postJson(route('secure-storage.store'), [
        'key' => 'api_token',
    ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors(['value']);
});

it('validates key is required for GET', function () {
    $response = $this->postJson(route('secure-storage.show'), []);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors(['key']);
});

it('validates key is required for DELETE', function () {
    $response = $this->postJson(route('secure-storage.destroy'), []);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors(['key']);
});
