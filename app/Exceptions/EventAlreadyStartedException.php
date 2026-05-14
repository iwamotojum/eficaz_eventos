<?php

namespace App\Exceptions;

class EventAlreadyStartedException extends \DomainException
{
    public function __construct(string $message = 'Este evento já foi iniciado e não aceita novas inscrições.')
    {
        parent::__construct($message);
    }
}
