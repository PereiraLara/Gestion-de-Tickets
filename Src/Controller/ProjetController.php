<?php

namespace PEREILAR\Controller;

use Exception;
use PEREILAR\Controller\BaseController;
use PEREILAR\Model\Entity\Projet as ProjetEntity;
use PEREILAR\Model\Service\Manager\ProjetM as ProjetManager;

class ProjetController extends BaseController
{
    private $ProjetM;

    public function __construct()
    {
        parent::__construct();
        if(!$this->requireLogin()) return;
        $this->ProjetM = new ProjetManager();
    }

    public function create() : void
    {
        $PkRecue = 0;
        if(isset($_POST['Ident']) && isset($_POST['Descr']) && isset($_POST['Dstart']) && isset($_POST['DClotEst']) && isset($_POST['Budget']))
        {
            try{
                $ProjetE = ProjetEntity::fromArray($_POST);
                $this->ProjetM->create($ProjetE);
                $PkRecue = $ProjetE->get_Pk();
            }
            catch (\Exception $e) {
                $ErrorMess = $e->getMessage();
            }
        }

        $_SESSION['Token'] = rand(10000, 999999);
        echo $this->TemplateEngine->render("Projet/Create.twig",
            ['FokCreate' => $PkRecue,
                'ErrorMess' => $ErrorMess ?? '',
                'PgAct' => "createProjet",
                'Token' => "$_SESSION[Token]" ]);
    }

    public function list() : void
    {
        $TProjet = $this->ProjetM->list();
        echo $this->TemplateEngine->render("Projet/List.twig", ['TProjetTwig' => $TProjet, 'PgAct' => "listProjet"]);
    }

    public function read() : void
    {
        if(isset($_GET['Pk']))
        {
            if(func_num_args()) $NbUpdat = func_get_arg(0);
            try
            {
                $Pk = (int) $_GET['Pk'];
                $ProjetE = $this->ProjetM->read($Pk);
                if(isset($NbUpdat)) echo $this->TemplateEngine->render("Projet/Read.twig",
                    ['pProjetTwig' => $ProjetE,
                        'NbUpdate' => $NbUpdat,
                        'PgAct' => "readProjet"]);
                else echo $this->TemplateEngine->render("Projet/Read.twig",
                    ['pProjetTwig' => $ProjetE,
                        'PgAct' => "readProjet"]);
            }
            catch (Exception)
            {
                header("Location: ?Ctrl=Home&Act=page404");
            }
        }
        else
        {
            $TProjet = $this->ProjetM->list();
            if(func_num_args())
            {
                $arg = func_get_arg(0);
                // Suppression refusée : liaison existante (jobs liés)
                if($arg === false)
                {
                    echo $this->TemplateEngine->render("Projet/List.twig", ['TProjetTwig' => $TProjet,
                        'ErrorMess' => "Suppression impossible : des tickets sont liés à ce projet",
                        'PgAct' => "readProjet"]);
                }
                else
                {
                    $NbDelete = $arg;
                    echo $this->TemplateEngine->render("Projet/List.twig", ['TProjetTwig' => $TProjet,
                        'NbDelete' => $NbDelete,
                        'PgAct' => "readProjet"]);
                }
            }
            else echo $this->TemplateEngine->render("Projet/List.twig", ['TProjetTwig' => $TProjet,
                'PgAct' => "readProjet"]) ;
        }

    }

    public function update() : void
    {
        $Pk = (int) $_GET['Pk'];
        if(isset($_POST['Ident']) && isset($_POST['Descr']) && isset($_POST['Dstart']) && isset($_POST['DClotEst']))
        {
            $ProjetE = ProjetEntity::fromArray($_POST);
            $ProjetE->set_Pk($Pk);
            $Fupdate = $this->ProjetM->update($ProjetE);

            if($Fupdate === false)
            {
                echo $this->TemplateEngine->render("Projet/Update.twig", [
                    'pProjetTwig' => $ProjetE,
                    'ErrorMess' => "Modification impossible : cet projet existe déja",
                    'PgAct' => "readProjet"
                ]);
            }
            else {
                $this->read($Fupdate);
            }
        }
        else
        {
            $ProjetE = $this->ProjetM->read($Pk);
            echo $this->TemplateEngine->render("Projet/Update.twig", ['pProjetTwig' => $ProjetE,
                'PgAct' => "readProjet"]);
        }
    }

    public function delete() : void
    {
        $Fdelete = 0;
        if(isset($_GET['Pk']))
        {
            $Pk = (int) $_GET['Pk'];
            $Fdelete = $this->ProjetM->delete($Pk);
        }
        unset($_GET['Pk']);
        $this->read($Fdelete);
    }

}