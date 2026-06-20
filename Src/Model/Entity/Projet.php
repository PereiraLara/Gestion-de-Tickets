<?php

namespace PEREILAR\Model\Entity;

class Projet
{
    private $Pk;
    private $Ident;
    private $Descr;
    private $Dstart;
    private $DClotEst;
    private $Budget;

    public function set_Pk(? int $t_Pk) : void
    {
        $this->Pk = $t_Pk;
    }
    public function get_Pk()
    {
        return $this->Pk;
    }

    public function set_Ident(string $t_Ident) : void
    {
        $this->Ident = $t_Ident;
    }
    public function get_Ident() : string
    {
        return $this->Ident;
    }

    public function set_Dstart(string $t_Dstart) : void
    {
        $this->Dstart = $t_Dstart;
    }

    public function get_Dstart() : string
    {
        return $this->Dstart;
    }

    public function set_Descr(string $t_Descr) : void
    {
        $this->Descr = $t_Descr;
    }
    public function get_Descr() : string
    {
        return $this->Descr;
    }

    public function set_DClotEst(string $t_DClotEst) : void
    {
        $this->DClotEst = $t_DClotEst;
    }
    public function get_DClotEst() : string
    {
        return $this->DClotEst;
    }
    public function set_Budget(float $t_Budget) : void
    {
        $this->Budget = $t_Budget;
    }
    public function get_Budget() : float
    {
        return $this->Budget;
    }

    public static function fromArray(array $Targs) : Projet
    {
        $instance = new self();     // équivalent du pointeur this sur autoinstanciation
        $instance->set_Pk($Targs['Pk'] ?? null);     //if(isset($Targs['Pk'])) $instance->set_Pk($Targs['Pk']); else $instance->set_Pk(null);
        $instance->set_Ident(htmlspecialchars_decode($Targs['Ident']) ?? '');
        $instance->set_Dstart(htmlspecialchars_decode($Targs['Dstart'] ?? ''));
        $instance->set_Descr(htmlspecialchars_decode($Targs['Descr']) ?? '');
        $instance->set_DClotEst(htmlspecialchars_decode(($Targs['DClotEst']) ?? ''));
        $instance->set_Budget(htmlspecialchars_decode(($Targs['Budget']) ?? ''));

        return $instance;
    }
    
}