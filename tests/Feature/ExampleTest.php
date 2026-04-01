<?php

it('redirects guests from the home page to login', function () {
    $response = $this->get('/');

    $response->assertRedirect('/login');
});

it('renders the login page', function () {
    $response = $this->get('/login');

    $response->assertOk();
});
