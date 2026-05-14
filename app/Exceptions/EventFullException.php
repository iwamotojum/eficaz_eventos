<?php

namespace App\Exceptions;

class EventFullException extends \DomainException
{
    public function __construct(string $message = 'Este evento já atingiu a capacidade máxima de inscrições.')
    {
        parent::__construct($message);
    }
}
