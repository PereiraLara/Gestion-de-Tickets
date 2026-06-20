<?php

namespace PEREILAR\Model\Entity;

class Tech
{
    private $Pk;
    private $Nom;
    private $Pren;
    private $Email;
    private $Actif;

    public function set_Pk(? int $t_Pk) : void
    {
        $this->Pk = $t_Pk;
    }
    public function get_Pk()
    {
        return $this->Pk;
    }

    public function set_Nom(string $t_Nom) : void
    {
        $this->Nom = $t_Nom;
    }
    public function get_Nom() : string
    {
        return $this->Nom;
    }

    public function set_Pren(string $t_Pren) : void
    {
        $this->Pren = $t_Pren;
    }

    public function get_Pren() : string
    {
        return $this->Pren;
    }

    public function set_Email(string $t_Email) : void
    {
        $this->Email = $t_Email;
    }
    public function get_Email() : string
    {
        return $this->Email;
    }
    public function set_Actif(bool $t_Actif) : void
    {
        $this->Actif = $t_Actif;
    }
    public function get_Actif() : bool
    {
        return $this->Actif;
    }

    public static function fromArray(array $Targs) : Tech
    {
        $instance = new self();     // équivalent du pointeur this sur autoinstanciation
        $instance->set_Pk($Targs['Pk'] ?? null);     //if(isset($Targs['Pk'])) $instance->set_Pk($Targs['Pk']); else $instance->set_Pk(null);
        $instance->set_Nom(htmlspecialchars_decode($Targs['Nom']) ?? '');
        $instance->set_Pren(htmlspecialchars_decode($Targs['Pren'] ?? ''));
        $instance->set_Email(htmlspecialchars_decode($Targs['Email']) ?? '');
        $instance->set_Actif($Targs['Actif'] ?? false);
//        $instance->set_Actif(!empty($Targs['Actif']));

        return $instance;
    }

}