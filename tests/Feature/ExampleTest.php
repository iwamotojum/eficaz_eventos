<?php

it('a aplicação responde com sucesso', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});
