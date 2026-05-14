<?php

namespace App\Exceptions;

class DuplicateSubscriptionException extends \DomainException
{
    public function __construct(string $message = 'Você já está inscrito neste evento.')
    {
        parent::__construct($message);
    }
}
