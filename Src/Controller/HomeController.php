<?php

namespace PEREILAR\Controller;

use PEREILAR\Controller\BaseController;
use PEREILAR\Model\Service\Manager\TechM as TechManager;
use PEREILAR\Model\Service\Manager\JobM as JobManager;
use PEREILAR\Model\Service\Manager\ProjetM as ProjetManager;

class HomeController extends BaseController
{
//    initie stats a afficher en index call count()
    public function index()
    {
        if(!$this->requireLogin()) return;
        $TechM = new TechManager();
        $JobM = new JobManager();
        $ProjetM = new ProjetManager();

        echo $this->TemplateEngine->render('Home.twig', [
            'NbTech' => $TechM->count(),
            'NbJob' => $JobM->count(),
            'NbProjet' => $ProjetM->count(),
            'PgAct' => "index.php"]);
    }

    public function page404()
    {
        header("HTTP/1.0 404 Not Found");
    }

}