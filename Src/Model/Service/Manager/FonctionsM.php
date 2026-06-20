<?php

namespace PEREILAR\Model\Service\Manager;


use Exception;
use PDO;
use PEREILAR\Model\Service\CrudInterface;
use PEREILAR\Model\Entity\Fonctions as FonctionEntity;
use PEREILAR\Exception\UnexpectedClassException;

class FonctionsM implements CrudInterface
{
    private PDO $pdb;

    public function __construct()
    {
        $this->pdb = DBM::get_pdb();
    }

    public function create($entity)
    {
        if(!$entity instanceof FonctionEntity)
        {
            throw new UnexpectedClassException(FonctionEntity::class, get_class($entity));
        }
        $Descr = htmlspecialchars($entity->get_Descr());
        $Niveau = $entity->get_Niveau();

        $Check = <<<SQL
            SELECT COUNT(*) FROM `fonctions` WHERE Descr = '$Descr' && Niveau = '$Niveau';
        SQL;
        $Exists = $this->pdb->query($Check)->fetchColumn();
        if($Exists > 0) {
            throw new \Exception('Création impossible, Fonction existante');
        }

        $query = <<< SQL
            INSERT INTO fonctions(Pk, Descr, Niveau) 
            VALUES (null, '$Descr', '$Niveau')
        SQL;

        $run = $this->pdb->query($query);
        if($run) $entity->set_Pk($this->pdb->lastInsertId());
        else throw new Exception("Erreur lors de l'insertion de l'Fonction");
    }

    public function read(int $id) : ?FonctionEntity
    {
        $Pk = $id;
        $query = <<< SQL
            SELECT *
            FROM fonctions WHERE Pk = $Pk
        SQL;

        $retour = $this->pdb->query($query);
        if($record = $retour->fetch())
        {
            $pFonction = FonctionEntity::fromArray($record);
            return $pFonction;
        }
        throw new Exception("FonctionM->Read : Aucun enregistrement correspondant");
    }

    public function list() : array
    {
        $query = <<< SQL
            SELECT * FROM fonctions ORDER BY Descr ASC;
        SQL;
        $retour = $this->pdb->query($query);
        $TabpFonction = array();

        while ($record = $retour->fetch())
        {
            $pFonction = FonctionEntity::fromArray($record);
            $TabpFonction[] = clone $pFonction;
        }
        return $TabpFonction;
    }

    public function update($entity)
    {
        $Pk = $entity->get_Pk();
        $Descr = htmlspecialchars($entity->get_Descr());
        $Niveau = $entity->get_Niveau();

        $Check = <<<SQL
            SELECT COUNT(*) FROM `tech` WHERE Descr = '$Descr' AND Pk != $Pk AND Niveau = '$Niveau';
        SQL;
        $Exists = $this->pdb->query($Check)->fetchColumn();
        if($Exists > 0) { return false; }

        $query = <<< SQL
            UPDATE fonctions SET Descr='$Descr', Niveau='$Niveau'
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
            SELECT COUNT(*) FROM `tech_fonctions` WHERE Fk_Fonction = $Pk
        SQL;
        $NbLinkedTech = $this->pdb->query($Check)->fetchColumn();

        if($NbLinkedTech > 0) { return false; }
        $query = <<<SQL
            DELETE FROM `fonctions` WHERE Pk=$Pk
        SQL;

        $NbRecordsDel = $this->pdb->exec($query);
        return $NbRecordsDel;
    }

}