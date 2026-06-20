<?php
    session_start();
    include_once 'vendor/autoload.php';
    include_once 'config.php';


    /*
    if(isset($_GET['Ctrl'])) $Ctrl = ucfirst($_GET['Ctrl']);
    else $Ctrl = 'Home';
    if(isset($_GET['Act'])) $Act = $_GET['Act'];
    else $Act = 'index';
    */

    try
    {
        $router = new PEREILAR\Routing\Router(include 'Src/Routing/Routes.php');
        $Ctrl = $router->get_Ctrl();
        $Act = $router->get_Act();

        $ControllerName = $RootDir."\\Controller\\".$Ctrl."Controller";
        $Fstop = false;
        if(class_exists($ControllerName))
        {
            $pCtrl = new $ControllerName();
            if(method_exists($pCtrl, $Act)) $pCtrl->$Act();
            else $Fstop = true;
        }
        else $Fstop = true;

        if($Fstop)
        {
            $Ctrl = 'Home';
            $ControllerName = $RootDir."\\Controller\\".$Ctrl."Controller";
            $pCtrl = new $ControllerName();
            $pCtrl->page404();
        }
    }
   catch (\PEREILAR\Exception\ControllerNotFoundException | \PEREILAR\Exception\ActionNotFoundException)
   {
       $Ctrl = 'Home';
       $ControllerName = $RootDir."\\Controller\\".$Ctrl."Controller";
       $pCtrl = new $ControllerName();
       $pCtrl->page404();
   }


