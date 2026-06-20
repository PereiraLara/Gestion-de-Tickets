<?php

namespace PEREILAR\Routing;

use PEREILAR\Exception\ControllerNotFoundException;
use PEREILAR\Exception\ActionNotFoundException;

class Router
{
    private string $uri;
    private array $Troutes;

    public function __construct(array $T_routes)
    {
        $this->Troutes = $T_routes;
        $regexp = "/^\/PEREILAR\/([^?]*)[\?]?.*/";
        if(preg_match($regexp, $_SERVER['REQUEST_URI'], $Tcaptures))
        {
            $this->uri = $Tcaptures[1] ?? '';
        }
        else
        {
            throw new \Exception("URL invalide");
        }
    }

    public function get_Ctrl() : string
    {
        if(array_key_exists($this->uri, $this->Troutes))
        {
            $TcoupleCtrlAct = $this->Troutes[$this->uri];
            $Ctrl = key($TcoupleCtrlAct);
            return $Ctrl;
        }
        else
        {
            throw new controllerNotFoundException();
        }
    }

    public function get_Act() : string
    {
        /*
        $Ctrl = key($TcoupleCtrlAct);
        $Act = $TcoupleCtrlAct[$Ctrl];
        */

        $TcoupleCtrlAct = $this->Troutes[$this->uri];
        $Ctrl = $this->get_Ctrl();
        if(array_key_exists($Ctrl, $TcoupleCtrlAct))
        {
            $Act = $TcoupleCtrlAct[$this->get_Ctrl()];
            return $Act;
        }
        else
        {
            throw new ActionNotFoundException();
        }
    }
}