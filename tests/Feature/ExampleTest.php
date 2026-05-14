<?php

it('a aplicação redireciona para eventos', function () {
    $response = $this->get('/');

    $response->assertRedirect(route('events.index'));
});
