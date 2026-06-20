<?php

namespace PEREILAR\Model\Service\Manager;

use Exception;
use PDO;
use PEREILAR\Model\Service\CrudInterface;
use PEREILAR\Model\Entity\Tech as TechEntity;
use PEREILAR\Exception\UnexpectedClassException;

class TechM implements CrudInterface
{
    private PDO $pdb;

    public function __construct()
    {
        $this->pdb = DBM::get_pdb();
    }

    public function create($entity)
    {
        if(!$entity instanceof TechEntity)
        {
            throw new UnexpectedClassException(TechEntity::class, get_class($entity));
        }

        $Email = htmlspecialchars($entity->get_Email());

        $Check = <<<SQL
            SELECT COUNT(*) FROM `tech` WHERE Email = '$Email'
        SQL;
        $Exists = $this->pdb->query($Check)->fetchColumn();
        if($Exists > 0) {
            throw new \Exception('Création impossible, Email existant');
        }

        $Nom = htmlspecialchars($entity->get_Nom());
        $Pren = htmlspecialchars($entity->get_Pren());
        $Actif = 1;

        $query = <<< SQL
            INSERT INTO tech(Pk, Nom, Pren, Email, Actif) 
            VALUES (null,'$Nom','$Pren','$Email','$Actif');
        SQL;

        $run = $this->pdb->query($query);
        if($run) $entity->set_Pk($this->pdb->lastInsertId());
        else throw new Exception("Erreur lors de l'insertion du Technicien");
    }

    public function read(int $id) : ?TechEntity
    {
        $Pk = $id;
        $query = <<< SQL
            SELECT *
            FROM tech WHERE Pk = $Pk
        SQL;

        $retour = $this->pdb->query($query);
        if($record = $retour->fetch())
        {
            $pTech = TechEntity::fromArray($record);
            return $pTech;
        }
        throw new Exception("TechM->Read : Aucun enregistrement correspondant");
    }

    public function list() : array
    {
        $query = <<< SQL
            SELECT * FROM tech ORDER BY Nom ASC
        SQL;
        $retour = $this->pdb->query($query);
        $TabpTech = array();

        while ($record = $retour->fetch())
        {
            $pTech = TechEntity::fromArray($record);
            $TabpTech[] = clone $pTech;
        }
        return $TabpTech;
    }

    public function update($entity)
    {
        $Email = htmlspecialchars($entity->get_Email());
        $Pk = $entity->get_Pk();

        $Check = <<<SQL
            SELECT COUNT(*) FROM `tech` WHERE Email = '$Email' AND Pk != $Pk
        SQL;
        $Exists = $this->pdb->query($Check)->fetchColumn();
        if($Exists > 0) { return false; }

        $Nom = htmlspecialchars($entity->get_Nom());
        $Pren = htmlspecialchars($entity->get_Pren());
        $Actif = $entity->get_Actif() ? 1 : 0;

        $query = <<< SQL
            UPDATE tech SET Nom='$Nom',Pren='$Pren',`Email`='$Email', Actif='$Actif'
            WHERE Pk = '$Pk'
        SQL;

        $NbUpdate = $this->pdb->exec($query);
        return $NbUpdate;
    }

    public function delete(int $id)
    {
        $Pk = $id;

        $Check = <<<SQL
            SELECT COUNT(*) FROM `tech_job` WHERE Fk_Tech = $Pk
        SQL;
        $NbLinkedJobs = $this->pdb->query($Check)->fetchColumn();
        if($NbLinkedJobs > 0) { return false; }

        $delFonctions = <<<SQL
            DELETE FROM `tech_fonctions` WHERE Fk_Tech = $Pk
        SQL;
        $this->pdb->query($delFonctions)->fetchColumn();

        $query = <<<SQL
            UPDATE tech SET Actif = false WHERE Pk = $id
        SQL;

        $NbRecordsDel = $this->pdb->exec($query);
        return $NbRecordsDel;
    }

//    get toutes les affectation de fonctions a un tech
    public function getAssignedFonctionsPks(int $id) : array
    {
        $Pk = $id;

        $query = <<<SQL
            SELECT Fk_Fonction FROM tech_fonctions WHERE Fk_Tech = $Pk
        SQL;
        $LinkedTechs = $this->pdb->query($query);
        return array_map('intval', $LinkedTechs->fetchAll(PDO::FETCH_COLUMN));
    }

//    affectation de fonctions a un tech
    public function setAssignedFonctions(int $id, array $TFonctions) : void
    {
        $Pk = $id;

        $delTech = <<<SQL
            DELETE FROM tech_fonctions WHERE Fk_Tech = $Pk
        SQL;
        $this->pdb->exec($delTech);

        foreach($TFonctions as $Pk_fonctions)
        {
            $Pk_fonctions = (int) $Pk_fonctions;

            $newTech = <<<SQL
                INSERT INTO tech_fonctions (Fk_Tech, Fk_Fonction) VALUES ($Pk, $Pk_fonctions)
            SQL;
            $this->pdb->exec($newTech);
        }
    }

//    compte nombre de techniciens actifs
    public function count() : int
    {
        $query = <<<SQL
            SELECT COUNT(*) FROM tech WHERE Actif = 1
        SQL;
        return (int) $this->pdb->query($query)->fetchColumn();
    }

}