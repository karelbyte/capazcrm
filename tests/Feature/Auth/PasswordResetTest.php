<?php

test('password recovery request screen is not available', function () {
    $response = $this->get('/forgot-password');

    $response->assertNotFound();
});

test('password recovery request endpoint is not available', function () {
    $response = $this->post('/forgot-password', [
        'email' => 'test@example.com',
    ]);

    $response->assertNotFound();
});

test('password reset screen is not available', function () {
    $response = $this->get('/reset-password/test-token');

    $response->assertNotFound();
});

test('password reset endpoint is not available', function () {
    $response = $this->post('/reset-password', [
        'token' => 'test-token',
        'email' => 'test@example.com',
        'password' => 'newpassword123',
        'password_confirmation' => 'newpassword123',
    ]);

    $response->assertNotFound();
});
