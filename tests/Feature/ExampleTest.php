<?php

test('the home page redirects to the queue', function () {
    $response = $this->get('/');

    $response->assertRedirect(route('tickets.index'));
});
