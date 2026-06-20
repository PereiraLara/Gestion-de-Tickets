<?php

namespace PEREILAR\Controller;

use PEREILAR\Model\Service\Session\UserS as UserSession;

abstract class BaseController
{
    protected $TemplateEngine;
    protected $UserS;
    protected $ConnectedUser;

    public function __construct()
    {
        $this->UserS = new UserSession();
        $this->ConnectedUser = $this->UserS->read(null);
        $loader = new \Twig\Loader\FilesystemLoader(__DIR__."/../View");

        //Activation PROD
        //$this->TemplateEngine = new \Twig\Environment($loader);

        // Activation debug => DEV
        $this->TemplateEngine = new \Twig\Environment($loader, ['cache' => 'c:\wamp64\www\PEREILAR\vendor\twig\twig\src\Cache',
                                                                'debug' => true,
                                                                'auto_reload' => true]);
        $this->TemplateEngine->enableDebug();
        $this->TemplateEngine->addExtension(new \Twig\Extension\DebugExtension());
        $this->TemplateEngine->addGlobal('ConnectedUser', $this->ConnectedUser);
    }

//    si ConnectedUser == null (user pas connecte) renvoye sur page connexion
    protected function requireLogin() : bool
    {
        if($this->ConnectedUser === null)
        {
            header("Location: connectUser");
            return false;
        }
        return true;
    }
}