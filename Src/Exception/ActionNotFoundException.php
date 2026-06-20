<?php

namespace PEREILAR\Exception;

class ActionNotFoundException extends \Exception
{
    public function __construct()
    {
        $message = "Action not found";
        parent::__construct($message);
    }

}