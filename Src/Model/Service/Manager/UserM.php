<?php

namespace PEREILAR\Model\Service\Manager;

use Exception;
use PDO;
use PEREILAR\Model\Service\CrudInterface;
use PEREILAR\Exception\UnexpectedClassException;
use PEREILAR\Model\Entity\User as UserEntity;

class UserM implements CrudInterface
{
    private PDO $pdb;
    private $DbKey;

    function __construct()
    {
        $this->pdb = DBM::get_pdb();
        $this->DbKey = "KeyCrypt";
    }

    public function create($entity) : void
    {
        if(!$entity instanceof UserEntity)
        {
            throw new UnexpectedClassException(UserEntity::class, get_class($entity));
        }
        $Login = $entity->get_Login();
        $Pswd = $entity->get_Pswd();
        $Statut = $entity->get_Statut();
        $Actif = $entity->get_Actif() ? 1 : 0;
        $DbKey = $this->DbKey;

        $query= <<<SQL
            INSERT INTO user(`Pk`, `Login`, `Pswd`, `Statut`, `Actif`) 
            VALUES (null,'$Login',AES_ENCRYPT('$Pswd', '$DbKey'),'$Statut','$Actif')
        SQL;

        $run = $this->pdb->query($query);
        if($run) $entity->set_Pk($this->pdb->lastInsertId());
        else throw new \Exception("Erreur lors de l'insertion du User");
    }

    public function read(int $id) : ?UserEntity
    {
        $Pk = $id;
        $query = <<< SQL
            SELECT *
            FROM user WHERE Pk = $Pk
        SQL;

        $retour = $this->pdb->query($query);
        if($record = $retour->fetch())
        {
            $pUser = UserEntity::fromArray($record);
            return $pUser;
        }
        throw new Exception("UserM->Read : Aucun enregistrement correspondant");
    }

    public function list() : array
    {
        $query = <<<SQL
            SELECT * FROM user ORDER BY Login ASC
        SQL;
        $retour = $this->pdb->query($query);
        $TabpUser = array();

        while($record = $retour->fetch())
        {
            $pUser = UserEntity::fromArray($record);
            $TabpUser[] = clone $pUser;
        }
        return $TabpUser;
    }

    public function update($entity)
    {
        $Pk = $entity->get_Pk();
        $Pswd = $entity->get_Pswd();
        $DbKey = $this->DbKey;

        $query = <<<SQL
            UPDATE user SET Pswd = AES_ENCRYPT('$Pswd', '$DbKey')
            WHERE Pk = $Pk
        SQL;

        $NbUpdate = $this->pdb->exec($query);
        return $NbUpdate;
    }

    public function delete(int $id)
    {
        $Pk = $id;

        $query = <<<SQL
            UPDATE user SET Actif = false WHERE Pk = $Pk
        SQL;

        $NbRecordsDel = $this->pdb->exec($query);
        return $NbRecordsDel;
    }

    public function loginExist(string $Login) : bool
    {
        $query= <<<SQL
            SELECT COUNT(*) FROM user WHERE Login = '$Login'
        SQL;
        $NbRecords = $this->pdb->query($query)->fetch();
        return (bool) $NbRecords[0];
    }

    public function getByLoginAndPswd(string $Login, string $Pswd) : ?UserEntity
    {
        $DbKey = $this->DbKey;
        $query = <<<SQL
            SELECT * FROM user 
            WHERE Login = '$Login' AND Pswd = AES_ENCRYPT('$Pswd', '$DbKey')
        SQL;

        $Tuser = $this->pdb->query($query)->fetch();
        if($Tuser == null) return null;
        return UserEntity::fromArray($Tuser);
    }
}