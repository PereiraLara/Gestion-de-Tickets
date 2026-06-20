<?php

namespace PEREILAR\Model\Service\Manager;
use PDO;
class DBM
{
    private static $instance;
    protected PDO $pdb;

    private function __construct()
    {
        try
        {
            $this->pdb = new pdo('mysql:host=localhost;dbname=pereilar;charset=utf8', 'root', '');
        } catch (PDOException $e)
        {
            die("Erreur de connexion à la DB : " . $e->getMessage());
        }
    }

    public static function get_pdb() : PDO
    {
        if(empty(self::$instance))
        {
            self::$instance = new self();
        }
        return self::$instance->pdb;
    }
}