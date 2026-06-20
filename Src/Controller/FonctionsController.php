<?php

namespace PEREILAR\Controller;

use Exception;
use PEREILAR\Controller\BaseController;
use PEREILAR\Model\Entity\Fonctions as FonctionEntity;
use PEREILAR\Model\Service\Manager\FonctionsM as FonctionsManager;

class FonctionsController extends BaseController
{
    private $FonctionsM;

    public function __construct()
    {
        parent::__construct();
        if(!$this->requireLogin()) return;
        $this->FonctionsM = new FonctionsManager();
    }

    public function create() : void
    {
        $PkRecue = 0;
        if(isset($_POST['Descr']) && isset($_POST['Niveau']))
        {
            try {
                $FonctionE = FonctionEntity::fromArray($_POST);
                $this->FonctionsM->create($FonctionE);
                $PkRecue = $FonctionE->get_Pk();
            }
            catch (\Exception $e) {
                $ErrorMess = $e->getMessage();
            }
        }

        $_SESSION['Token'] = rand(10000, 999999);
        echo $this->TemplateEngine->render("Fonctions/Create.twig",
            ['FokCreate' => $PkRecue,
                'ErrorMess' => $ErrorMess ?? '',
                'PgAct' => "createFonctions",
                'Token' => "$_SESSION[Token]" ]);
    }

    public function list() : void
    {
        $TFonction = $this->FonctionsM->list();
        echo $this->TemplateEngine->render("Fonctions/List.twig", ['TFonctionsTwig' => $TFonction, 'PgAct' => "listFonctions"]);
    }

    public function read() : void
    {
        if(isset($_GET['Pk']))
        {
            if(func_num_args()) $NbUpdat = func_get_arg(0);
            try
            {
                $Pk = (int) $_GET['Pk'];
                $FonctionE = $this->FonctionsM->read($Pk);
                if(isset($NbUpdat)) echo $this->TemplateEngine->render("Fonctions/Read.twig",
                    ['pFonctionsTwig' => $FonctionE,
                        'NbUpdate' => $NbUpdat,
                        'PgAct' => "readFonctions"]);
                else echo $this->TemplateEngine->render("Fonctions/Read.twig",
                    ['pFonctionsTwig' => $FonctionE,
                        'PgAct' => "readFonctions"]);
            }
            catch (Exception)
            {
                header("Location: ?Ctrl=Home&Act=page404");
            }
        }
        else
        {
            $TFonction = $this->FonctionsM->list();
            if(func_num_args())
            {
                $arg = func_get_arg(0);
                // Suppression refusée : liaison existante (jobs liés)
                if($arg === false)
                {
                    echo $this->TemplateEngine->render("Fonctions/List.twig", ['TFonctionsTwig' => $TFonction,
                        'ErrorMess' => "Suppression impossible : des tickets sont liés à cette fonction",
                        'PgAct' => "readFonctions"]);
                }
                else
                {
                    $NbDelete = $arg;
                    echo $this->TemplateEngine->render("Fonctions/List.twig", ['TFonctionsTwig' => $TFonction,
                        'NbDelete' => $NbDelete,
                        'PgAct' => "readFonctions"]);
                }
            }
            else echo $this->TemplateEngine->render("Fonctions/List.twig", ['TFonctionsTwig' => $TFonction,
                'PgAct' => "readFonctions"]) ;
        }

    }

    public function update() : void
    {
        $Pk = (int) $_GET['Pk'];
        if(isset($_POST['Descr']) && isset($_POST['Niveau']))
        {
            $FonctionE = FonctionEntity::fromArray($_POST);
            $FonctionE->set_Pk($Pk);
            $Fupdate = $this->FonctionsM->update($FonctionE);

            if($Fupdate === false)
            {
                // Stay on update form and show error
                echo $this->TemplateEngine->render("Fonctions/Update.twig", [
                    'pFonctionsTwig' => $FonctionE,
                    'ErrorMess' => "Modification impossible : cette fonction existe déja",
                    'PgAct' => "readFonctions"
                ]);
            }
            else
            {
                $this->read($Fupdate);
            }
        }
        else
        {
            $FonctionE = $this->FonctionsM->read($Pk);
            echo $this->TemplateEngine->render("Fonctions/Update.twig", ['pFonctionsTwig' => $FonctionE,
                'PgAct' => "readFonctions"]);
        }
    }

    public function delete() : void
    {
        $Fdelete = 0;
        if(isset($_GET['Pk']))
        {
            $Pk = (int) $_GET['Pk'];
            $Fdelete = $this->FonctionsM->delete($Pk);
        }
        unset($_GET['Pk']);
        $this->read($Fdelete);
    }

}