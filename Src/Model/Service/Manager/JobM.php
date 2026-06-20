<?php

namespace PEREILAR\Model\Service\Manager;


use Exception;
use PDO;
use PEREILAR\Model\Service\CrudInterface;
use PEREILAR\Model\Entity\Job as JobEntity;
use PEREILAR\Exception\UnexpectedClassException;

class JobM implements CrudInterface
{
    private PDO $pdb;

    public function __construct()
    {
        $this->pdb = DBM::get_pdb();

    }

    public function create($entity)
    {
        if(!$entity instanceof JobEntity)
        {
            throw new UnexpectedClassException(JobEntity::class, get_class($entity));
        }
        $Fk_Projet = $entity->get_Fk_Projet();
        $Parent = $entity->get_Parent();
        $ParentSql = $Parent === null ? 'NULL' : "'$Parent'";

        if($Parent !== null) {
            $Check = <<<SQL
                SELECT COUNT(*) FROM `job` WHERE Pk = $ParentSql
            SQL;
            $NbLinkedJobs = $this->pdb->query($Check)->fetchColumn();
            if ($NbLinkedJobs == 0) {
                return false;
            }
        }

        $Descr = htmlspecialchars($entity->get_Descr());
        $Dstart = htmlspecialchars($entity->get_Dstart());
        $DClot = htmlspecialchars($entity->get_DClot());
        $Titre = htmlspecialchars($entity->get_Titre());
        $Statut = htmlspecialchars($entity->get_Statut());
        $Dech = htmlspecialchars($entity->get_Dech());
        $Prior = $entity->get_Prior();

        $query = <<< SQL
            INSERT INTO job(Pk, Fk_Projet, Descr, Dstart, DClot, Titre,Statut,Dech, Prior,Parent) 
            VALUES (null,'$Fk_Projet','$Descr','$Dstart','$DClot','$Titre','$Statut','$Dech','$Prior',$ParentSql);
        SQL;

        $run = $this->pdb->query($query);
        if($run) $entity->set_Pk($this->pdb->lastInsertId());
        else throw new Exception("Erreur lors de l'insertion de l'Job");
    }

    public function read(int $id) : ?JobEntity
    {
        $Pk = $id;
        $query = <<< SQL
            SELECT *
            FROM job WHERE Pk = $Pk
        SQL;

        $retour = $this->pdb->query($query);
        if($record = $retour->fetch())
        {
            $pJob = JobEntity::fromArray($record);
            return $pJob;
        }
        throw new Exception("JobM->Read : Aucun enregistrement correspondant");
    }

    public function list() : array
    {
        $query = <<< SQL
            SELECT * FROM job ORDER BY Titre ASC
        SQL;
        $retour = $this->pdb->query($query);
        $TabpJob = array();

        while ($record = $retour->fetch())
        {
            $pJob = JobEntity::fromArray($record);
            $TabpJob[] = clone $pJob;
        }
        return $TabpJob;
    }

    public function update($entity)
    {
        $Pk = $entity->get_Pk();
        $Parent = $entity->get_Parent();
        $ParentSql = $Parent === null ? 'NULL' : "'$Parent'";

        if($Parent !== null) {
            $Check = <<<SQL
                SELECT COUNT(*) FROM `job` WHERE Pk = $ParentSql
            SQL;
            $NbLinkedJobs = $this->pdb->query($Check)->fetchColumn();
            if ($NbLinkedJobs == 0) {
                return false;
            }
        }

        $Fk_Projet = htmlspecialchars($entity->get_Fk_Projet());
        $Descr = htmlspecialchars($entity->get_Descr());
        $Dstart = htmlspecialchars($entity->get_Dstart());
        $DClot = htmlspecialchars($entity->get_DClot());
        $Titre = htmlspecialchars($entity->get_Titre());
        $Statut = htmlspecialchars($entity->get_Statut());
        $Dech = htmlspecialchars($entity->get_Dech());
        $Prior = $entity->get_Prior();

        $query = <<< SQL
            UPDATE job SET Parent=$ParentSql,Dech='$Dech',Statut='$Statut', Titre='$Titre', Fk_Projet='$Fk_Projet',Descr='$Descr',`Dstart`='$Dstart', DClot='$DClot', Prior='$Prior'
            WHERE Pk = '$Pk'
        SQL;

        $NbUpdate = $this->pdb->exec($query);
        return $NbUpdate;
    }

    public function delete(int $id)
    {
        $Pk = $id;

        // Liaison existante -> suppression refusée
        $Check = <<<SQL
            SELECT COUNT(*) FROM `tech_job` WHERE Fk_Job = $Pk
        SQL;
        $NbLinkedTechs = $this->pdb->query($Check)->fetchColumn();
        if($NbLinkedTechs > 0) { return false; }

        $Check = <<<SQL
            SELECT COUNT(*) FROM `job` WHERE Parent = $Pk
        SQL;
        $NbLinkedJobs = $this->pdb->query($Check)->fetchColumn();
        if($NbLinkedJobs > 0) { return false; }

        $query = <<<SQL
            DELETE FROM `job` WHERE Pk=$Pk
        SQL;

        $NbRecordsDel = $this->pdb->exec($query);
        return $NbRecordsDel;
    }

//    get toutes affectation de techs a un job
    public function getAssignedTechPks(int $id) : array
    {
        $Pk = $id;

        $query = <<<SQL
            SELECT Fk_Tech FROM tech_job WHERE Fk_Job = $Pk
        SQL;
        $LinkedTechs = $this->pdb->query($query);
        return array_map('intval', $LinkedTechs->fetchAll(PDO::FETCH_COLUMN));
    }

//    affectation de techs a un job
    public function setAssignedTechs(int $id, array $TTech) : void
    {
        $Pk = $id;

        $delTech = <<<SQL
            DELETE FROM tech_job WHERE Fk_Job = $Pk
        SQL;
        $this->pdb->exec($delTech);

        foreach($TTech as $Pk_tech)
        {
            $Pk_tech = (int) $Pk_tech;

            $newTech = <<<SQL
                INSERT INTO tech_job (Fk_Tech, Fk_Job) VALUES ($Pk_tech, $Pk)
            SQL;
            $this->pdb->exec($newTech);
        }
    }

//    compte nombre de tickets actifs
    public function count() : int
    {
        $query = <<<SQL
            SELECT COUNT(*) FROM job WHERE Statut NOT IN ('resolu', 'annule','en_attente')
        SQL;
        return (int) $this->pdb->query($query)->fetchColumn();
    }

}