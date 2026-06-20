<?php

namespace PEREILAR\Model\Service\Session;

use PEREILAR\Model\Service\CrudInterface;
use PEREILAR\Model\Entity\User as UserEntity;

class UserS implements CrudInterface
{

    public function create($entity)
    {
        $_SESSION['UserC'] = serialize($entity);
    }

    public function update($entity)
    {
        // TODO: Implement update() method.
    }

    public function delete(? int $id)
    {
        session_unset();
    }

    /**
     * @param int|null $id
     * @return UserEntity|null
     */
    public function read(? int $id) : ?UserEntity
    {
        if(isset($_SESSION['UserC'])) return unserialize($_SESSION['UserC']);
        else return null;

        //return isset($_SESSION['UserC']) ? unserialize($_SESSION['UserC']) : null;
    }
}