<?php

namespace PEREILAR\Controller;

use Exception;
use PEREILAR\Controller\BaseController;
use PEREILAR\Model\Entity\Tech as TechEntity;
use PEREILAR\Model\Service\Manager\TechM as TechManager;
use PEREILAR\Model\Service\Manager\FonctionsM as FonctionsManager;

class TechController extends BaseController
{
    private $TechM;
    private $FonctionsM;

    public function __construct()
    {
        parent::__construct();
        if(!$this->requireLogin()) return;
        $this->TechM = new TechManager();
        $this->FonctionsM = new FonctionsManager();
    }

    public function create() : void
    {
        $PkRecue = 0;
        if(isset($_POST['Nom']) && isset($_POST['Pren']) && isset($_POST['Email']))
        {
            try {
                $TechE = TechEntity::fromArray($_POST);
                $this->TechM->create($TechE);
                $PkRecue = $TechE->get_Pk();
            } catch (\Exception $e) {
                $ErrorMess = $e->getMessage();
            }
        }

        $_SESSION['Token'] = rand(10000, 999999);
        echo $this->TemplateEngine->render("Tech/Create.twig",
            ['FokCreate' => $PkRecue,
                'ErrorMess' => $ErrorMess ?? '',
                'PgAct' => "createTech",
                'Token' => "$_SESSION[Token]" ]);
    }

    public function list() : void
    {
        $TTech = $this->TechM->list();
        echo $this->TemplateEngine->render("Tech/List.twig", ['TTechTwig' => $TTech, 'PgAct' => "listTech"]);
    }

    public function read() : void
    {
        if(isset($_GET['Pk']))
        {
            if(func_num_args()) $NbUpdat = func_get_arg(0);
            try
            {
                $Pk = (int) $_GET['Pk'];
                $TechE = $this->TechM->read($Pk);
                if(isset($NbUpdat)) echo $this->TemplateEngine->render("Tech/Read.twig",
                    ['pTechTwig' => $TechE,
                        'NbUpdate' => $NbUpdat,
                        'PgAct' => "readTech"]);
                else echo $this->TemplateEngine->render("Tech/Read.twig",
                    ['pTechTwig' => $TechE,
                        'PgAct' => "readTech"]);
            }
            catch (Exception)
            {
                header("Location: ?Ctrl=Home&Act=page404");
            }
        }
        else
        {
            $TTech = $this->TechM->list();
            if(func_num_args())
            {
                $arg = func_get_arg(0);
                // Suppression refusée : liaison existante (fonctions liés)
                if($arg === false)
                {
                    echo $this->TemplateEngine->render("Tech/List.twig", ['TTechTwig' => $TTech,
                        'ErrorMess' => "Suppression impossible : des tickets sont liés à ce tech",
                        'PgAct' => "readTech"]);
                }
                else
                {
                    $NbDelete = $arg;
                    echo $this->TemplateEngine->render("Tech/List.twig", ['TTechTwig' => $TTech,
                        'NbDelete' => $NbDelete,
                        'PgAct' => "readTech"]);
                }
            }
            else echo $this->TemplateEngine->render("Tech/List.twig", ['TTechTwig' => $TTech,
                'PgAct' => "readTech"]) ;
        }

    }

    public function update() : void
    {
        $Pk = (int) $_GET['Pk'];
        if(isset($_POST['Nom']) && isset($_POST['Pren']) && isset($_POST['Email']))
        {
            $TechE = TechEntity::fromArray($_POST);
            $TechE->set_Pk($Pk);
            $Fupdate = $this->TechM->update($TechE);
            
            if($Fupdate === false)
            {
                // Stay on update form and show error
                echo $this->TemplateEngine->render("Tech/Update.twig", [
                    'pTechTwig' => $TechE,
                    'ErrorMess' => "Modification impossible : cet email est déjà utilisé",
                    'PgAct' => "readTech"
                ]);
            }
            else
            {
                $this->read($Fupdate);
            }
        }
        else
        {
            $TechE = $this->TechM->read($Pk);
            echo $this->TemplateEngine->render("Tech/Update.twig", ['pTechTwig' => $TechE,
                'PgAct' => "readTech"]);
        }
    }

    public function delete() : void
    {
        $Fdelete = 0;
        if(isset($_GET['Pk']))
        {
            $Pk = (int) $_GET['Pk'];
            $Fdelete = $this->TechM->delete($Pk);
        }
        unset($_GET['Pk']);
        $this->read($Fdelete);
    }

//    affectation de fonctions a un tech
    public function assignFonctions() : void
    {
        $Pk = (!isset($_GET['Pk']) || $_GET['Pk'] === '') ? null : (int) $_GET['Pk'];

        if($Pk !== null && isset($_POST['Valider']))
        {
            $TFonctionsPks = array_map('intval', $_POST['Fonctions'] ?? []);
            $this->TechM->setAssignedFonctions($Pk, $TFonctionsPks);
            $FokAssign = true;
        }
        else $FokAssign = false;

        $pTechTwig = $Pk !== null ? $this->TechM->read($Pk) : null;
        $TAssignedFonctionsPks = $Pk !== null ? $this->TechM->getAssignedFonctionsPks($Pk) : [];

        echo $this->TemplateEngine->render("Tech/AssignFonctions.twig", [
            'pTechTwig' => $pTechTwig,
            'TTechTwig' => $this->TechM->list(),
            'TFonctionsTwig' => $this->FonctionsM->list(),
            'TAssignedFonctionsPks' => $TAssignedFonctionsPks,
            'FokAssign' => $FokAssign,
            'PgAct' => "listTech"]);
    }

//    get toutes les fonctions affectees a un tech
    public function FonctionsDetails() : void
    {
        $Pk = (int) $_GET['Pk'];
        $TechE = $this->TechM->read($Pk);
        echo $this->TemplateEngine->render("Tech/Fonctions.twig", [
            'pTechTwig' => $TechE,
            'TFonctionsTwig' => $this->FonctionsM->list(),
            'TAssignedFonctionsPks' => $this->TechM->getAssignedFonctionsPks($Pk),
            'PgAct' => "listTech"]);
    }

}