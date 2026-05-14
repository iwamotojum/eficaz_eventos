<?php

namespace App\Exceptions;

class EventNotActiveException extends \DomainException
{
    public function __construct(string $message = 'Este evento não está ativo.')
    {
        parent::__construct($message);
    }
}
