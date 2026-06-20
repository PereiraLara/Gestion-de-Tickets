<?php

namespace PEREILAR\Model\Entity;

class Fonctions
{
    private $Pk;
    private $Descr;
    private $Niveau;

    public function set_Pk(? int $t_Pk) : void
    {
        $this->Pk = $t_Pk;
    }
    public function get_Pk()
    {
        return $this->Pk;
    }
    public function set_Descr(string $t_Descr) : void
    {
        $this->Descr = $t_Descr;
    }
    public function get_Descr() : string
    {
        return $this->Descr;
    }

    public function set_Niveau(int $t_Niveau) : void
    {
        $this->Niveau = $t_Niveau;
    }
    public function get_Niveau() : int
    {
        return $this->Niveau;
    }

    public static function fromArray(array $Targs) : self
    {
        $instance = new self();     // équivalent du pointeur this sur autoinstanciation
        $instance->set_Pk($Targs['Pk'] ?? null);     //if(isset($Targs['Pk'])) $instance->set_Pk($Targs['Pk']); else $instance->set_Pk(null);
        $instance->set_Descr(htmlspecialchars_decode($Targs['Descr']) ?? '');
        $instance->set_Niveau($Targs['Niveau'] ?? 0);

        return $instance;
    }

}