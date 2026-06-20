<?php

namespace PEREILAR\Controller;

use Exception;
use PEREILAR\Controller\BaseController;
use PEREILAR\Model\Entity\Job as JobEntity;
use PEREILAR\Model\Service\Manager\JobM as JobManager;
use PEREILAR\Model\Service\Manager\ProjetM as ProjetManager;
use PEREILAR\Model\Service\Manager\TechM as TechManager;

class JobController extends BaseController
{
    private $JobM;
    private $ProjetM;
    private $TechM;

    public function __construct()
    {
        parent::__construct();
        if(!$this->requireLogin()) return;
        $this->JobM = new JobManager();
        $this->ProjetM = new ProjetManager();
        $this->TechM = new TechManager();
    }

    public function create() : void
    {
        $PkRecue = 0;
        if(isset($_POST['Fk_Projet']) && isset($_POST['Titre']) && isset($_POST['Dstart']) && isset($_POST['Dech']) && isset($_POST['Statut']) && isset($_POST['Prior']))
        {
            $JobE = JobEntity::fromArray($_POST);
            $this->JobM->create($JobE);
            $PkRecue = $JobE->get_Pk();
        }

        $_SESSION['Token'] = rand(10000, 999999);
        echo $this->TemplateEngine->render("Job/Create.twig",
            ['FokCreate' => $PkRecue,
                'TProjetTwig' => $this->ProjetM->list(),
                'TJobTwig' => $this->JobM->list(),
                'PgAct' => "createJob",
                'Token' => "$_SESSION[Token]" ]);
    }

    public function list() : void
    {
        $TJob = $this->JobM->list();
        echo $this->TemplateEngine->render("Job/List.twig", [
            'TJobTwig' => $TJob,
            'TProjetTwig' => $this->ProjetM->list(),
            'PgAct' => "listJob"]);
    }

    public function read() : void
    {
        if(isset($_GET['Pk']))
        {
            if(func_num_args()) $NbUpdat = func_get_arg(0);
            try
            {
                $Pk = (int) $_GET['Pk'];
                $JobE = $this->JobM->read($Pk);
                if(isset($NbUpdat)) echo $this->TemplateEngine->render("Job/Read.twig",
                    ['pJobTwig' => $JobE,
                        'TProjetTwig' => $this->ProjetM->list(),
                        'TJobTwig' => $this->JobM->list(),
                        'NbUpdate' => $NbUpdat,
                        'PgAct' => "readJob"]);
                else echo $this->TemplateEngine->render("Job/Read.twig",
                    ['pJobTwig' => $JobE,
                        'TProjetTwig' => $this->ProjetM->list(),
                        'TJobTwig' => $this->JobM->list(),
                        'PgAct' => "readJob"]);
            }
            catch (Exception)
            {
                header("Location: ?Ctrl=Home&Act=page404");
            }
        }
        else
        {
            $TJob = $this->JobM->list();
            if(func_num_args())
            {
                $arg = func_get_arg(0);
                // Suppression refusée : liaison existante (jobs liés)
                if($arg === false)
                {
                    echo $this->TemplateEngine->render("Job/List.twig", ['TJobTwig' => $TJob,
                        'ErrorMess' => "Suppression impossible : des tickets sont liés à ce job",
                        'PgAct' => "readJob"]);
                }
                else
                {
                    $NbDelete = $arg;
                    echo $this->TemplateEngine->render("Job/List.twig", ['TJobTwig' => $TJob,
                        'NbDelete' => $NbDelete,
                        'PgAct' => "readJob"]);
                }
            }
            else echo $this->TemplateEngine->render("Job/List.twig", ['TJobTwig' => $TJob,
                'PgAct' => "readJob"]) ;
        }

    }

    public function update() : void
    {
        $Pk = (int) $_GET['Pk'];
        if(isset($_POST['Fk_Projet']) && isset($_POST['Titre']) && isset($_POST['Dstart']) && isset($_POST['Dech']) && isset($_POST['Statut']) && isset($_POST['Prior']))
        {
            $JobE = JobEntity::fromArray($_POST);
            $JobE->set_Pk($Pk);
            $Fupdate = $this->JobM->update($JobE);
            $this->read($Fupdate);
        }
        else
        {
            $JobE = $this->JobM->read($Pk);
            echo $this->TemplateEngine->render("Job/Update.twig", [
                'pJobTwig' => $JobE,
                'TProjetTwig' => $this->ProjetM->list(),
                'TJobTwig' => $this->JobM->list(),
                'PgAct' => "readJob"]);
        }
    }

    public function delete() : void
    {
        $Fdelete = 0;
        if(isset($_GET['Pk']))
        {
            $Pk = (int) $_GET['Pk'];
            $Fdelete = $this->JobM->delete($Pk);
        }
        unset($_GET['Pk']);
        $this->read($Fdelete);
    }

//    affectation de tech a un job
    public function assignTech() : void
    {
        $Pk = (!isset($_GET['Pk']) || $_GET['Pk'] === '') ? null : (int) $_GET['Pk'];

        if($Pk !== null && isset($_POST['Valider']))
        {
            $TTechPks = array_map('intval', $_POST['Techs'] ?? []);
            $this->JobM->setAssignedTechs($Pk, $TTechPks);
            $FokAssign = true;
        }
        else $FokAssign = false;

        $pJobTwig = $Pk !== null ? $this->JobM->read($Pk) : null;
        $TAssignedTechPks = $Pk !== null ? $this->JobM->getAssignedTechPks($Pk) : [];

        echo $this->TemplateEngine->render("Job/AssignTech.twig", [
            'pJobTwig' => $pJobTwig,
            'TJobTwig' => $this->JobM->list(),
            'TTechTwig' => $this->TechM->list(),
            'TAssignedTechPks' => $TAssignedTechPks,
            'FokAssign' => $FokAssign,
            'PgAct' => "listJob"]);
    }

//    get tous les techs affectes a un job
    public function techsDetails() : void
    {
        $Pk = (int) $_GET['Pk'];
        $JobE = $this->JobM->read($Pk);
        echo $this->TemplateEngine->render("Job/Techs.twig", [
            'pJobTwig' => $JobE,
            'TTechTwig' => $this->TechM->list(),
            'TAssignedTechPks' => $this->JobM->getAssignedTechPks($Pk),
            'PgAct' => "listJob"]);
    }

}