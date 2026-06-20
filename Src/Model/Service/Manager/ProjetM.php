<?php

namespace PEREILAR\Model\Service\Manager;


use Exception;
use PDO;
use PEREILAR\Model\Service\CrudInterface;
use PEREILAR\Model\Entity\Projet as ProjetEntity;
use PEREILAR\Exception\UnexpectedClassException;

class ProjetM implements CrudInterface
{
    private PDO $pdb;

    public function __construct()
    {
        $this->pdb = DBM::get_pdb();
    }

    public function create($entity)
    {
        if(!$entity instanceof ProjetEntity)
        {
            throw new UnexpectedClassException(ProjetEntity::class, get_class($entity));
        }
        $Ident = htmlspecialchars($entity->get_Ident());

        $Check = <<<SQL
            SELECT COUNT(*) FROM `projet` WHERE Ident = '$Ident';
        SQL;
        $Exists = $this->pdb->query($Check)->fetchColumn();
        if($Exists > 0) {
            throw new \Exception('Création impossible, Projet déjà existant');
        }

        $Descr = htmlspecialchars($entity->get_Descr());
        $Dstart = htmlspecialchars($entity->get_Dstart());
        $DClotEst = htmlspecialchars($entity->get_DClotEst());
        $Budget = $entity->get_Budget();
        $query = <<< SQL
            INSERT INTO projet(Pk, Ident, Descr, Dstart, DClotEst, Budget) 
            VALUES (null,'$Ident','$Descr','$Dstart','$DClotEst','$Budget');
        SQL;

        $run = $this->pdb->query($query);
        if($run) $entity->set_Pk($this->pdb->lastInsertId());
        else throw new Exception("Erreur lors de l'insertion de l'Projet");
    }

    public function read(int $id) : ?ProjetEntity
    {
        $Pk = $id;
        $query = <<< SQL
            SELECT *
            FROM projet WHERE Pk = $Pk
        SQL;

        $retour = $this->pdb->query($query);
        if($record = $retour->fetch())
        {
            $pProjet = ProjetEntity::fromArray($record);
            return $pProjet;
        }
        throw new Exception("ProjetM->Read : Aucun enregistrement correspondant");
    }

    public function list() : array
    {
        $query = <<< SQL
            SELECT * FROM projet ORDER BY Ident ASC
        SQL;
        $retour = $this->pdb->query($query);
        $TabpProjet = array();

        while ($record = $retour->fetch())
        {
            $pProjet = ProjetEntity::fromArray($record);
            $TabpProjet[] = clone $pProjet;
        }
        return $TabpProjet;
    }

    public function update($entity)
    {
        $Pk = $entity->get_Pk();
        $Ident = htmlspecialchars($entity->get_Ident());

        $Check = <<<SQL
            SELECT COUNT(*) FROM `projet` WHERE Ident = '$Ident' AND Pk != $Pk;
        SQL;
        $Exists = $this->pdb->query($Check)->fetchColumn();
        if($Exists > 0) { return false; }

        $Descr = htmlspecialchars($entity->get_Descr());
        $Dstart = htmlspecialchars($entity->get_Dstart());
        $DClotEst = htmlspecialchars($entity->get_DClotEst());
        $Budget = $entity->get_Budget();
        $query = <<< SQL
            UPDATE projet SET Ident='$Ident',Descr='$Descr',`Dstart`='$Dstart', DClotEst='$DClotEst', Budget='$Budget'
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
            SELECT COUNT(*) FROM `job` WHERE Fk_Projet = $Pk
        SQL;
        $NbLinkedJobs = $this->pdb->query($Check)->fetchColumn();

        if($NbLinkedJobs > 0) { return false; }
        $query = <<<SQL
            DELETE FROM `projet` WHERE Pk=$Pk
        SQL;

        $NbRecordsDel = $this->pdb->exec($query);
        return $NbRecordsDel;
    }

//    compte nombre de projets actifs
    public function count() : int
    {
        $query = <<<SQL
            SELECT COUNT(*) FROM projet WHERE DClotEst > CURRENT_DATE
        SQL;
        return (int) $this->pdb->query($query)->fetchColumn();
    }

}