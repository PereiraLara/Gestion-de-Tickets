<?php

namespace PEREILAR\Exception;

class ControllerNotFoundException extends \Exception
{
    public function __construct()
    {
        $message = "Controller not found";
        $code = 404;
        parent::__construct($message, $code);
    }
}