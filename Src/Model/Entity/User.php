<?php

namespace PEREILAR\Model\Entity;

class User
{
    private $Pk;
    private $Login;
    private $Pswd;
    private $Statut;
    private $Actif;

    public function set_Pk(? int $t_Pk) : void
    {
        $this->Pk = $t_Pk;
    }
    public function get_Pk()
    {
        return $this->Pk;
    }

    public function set_Login(string $t_Login) : void
    {
        $this->Login = $t_Login;
    }
    public function get_Login() : string
    {
        return $this->Login;
    }

    public function set_Pswd(string $t_Pswd) : void
    {
        $this->Pswd = $t_Pswd;
    }

    public function get_Pswd() : string
    {
        return $this->Pswd;
    }

    public function set_Statut(string $t_Statut) : void
    {
        $this->Statut = $t_Statut;
    }
    public function get_Statut() : string
    {
        return $this->Statut;
    }

    public function set_Actif(bool $t_Actif) : void
    {
        $this->Actif = $t_Actif;
    }
    public function get_Actif() : bool
    {
        return $this->Actif;
    }

    public static function fromArray(array $Targs) : User
    {
        $instance = new self();     // équivalent du pointeur this sur autoinstanciation
        $instance->set_Pk($Targs['Pk'] ?? null);     //if(isset($Targs['Pk'])) $instance->set_Pk($Targs['Pk']); else $instance->set_Pk(null);
        $instance->set_Login(htmlspecialchars_decode($Targs['Login']) ?? '');
        $instance->set_Pswd(htmlspecialchars_decode($Targs['Pswd'] ?? ''));
        $instance->set_Statut(htmlspecialchars_decode($Targs['Statut']) ?? 'admin');
        $instance->set_Actif($Targs['Actif'] ?? false);

        return $instance;
    }

}