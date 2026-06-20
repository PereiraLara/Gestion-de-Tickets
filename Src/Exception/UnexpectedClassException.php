<?php

namespace PEREILAR\Exception;

class UnexpectedClassException extends \Exception
{
    public function __construct($Expected, $Real)
    {
        $message = "Class not found : Expected -> $Expected, Real -> $Real";
        parent::__construct($message);
    }
}