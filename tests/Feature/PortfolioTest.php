<?php

test('portfolio home page renders resume details successfully', function () {
    $response = $this->get(route('portfolio'));

    $response->assertSuccessful()
        ->assertSee('Nandhakumar Ganapathy')
        ->assertSee('Laravel Developer')
        ->assertSee('nandy.g0306@gmail.com')
        ->assertSee('Fairlands Technology Services Private Limited')
        ->assertSee('HR Management Application')
        ->assertSee('AWS SES &amp; SNS Email Notification System', false)
        ->assertSee('FASTag Management Applications &amp; APIs', false)
        ->assertSee('PAN Management Application')
        ->assertSee('Flutter Mobile Application')
        ->assertSee('Knowledge Institute of Technology');
});
