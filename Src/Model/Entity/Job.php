<?php

namespace PEREILAR\Model\Entity;

class Job
{
    private $Pk;
    private $Fk_Projet;
    private $Parent;
    private $Titre;
    private $Descr;
    private $Statut;
    private $Prior;
    private $Dstart;
    private $Dech;
    private $DClot;

    public function set_Pk(? int $t_Pk) : void
    {
        $this->Pk = $t_Pk;
    }
    public function get_Pk()
    {
        return $this->Pk;
    }

    public function set_Fk_Projet(int $t_Fk_Projet) : void
    {
        $this->Fk_Projet = $t_Fk_Projet;
    }
    public function get_Fk_Projet() : int
    {
        return $this->Fk_Projet;
    }
    public function set_Parent(?int $t_Parent) : void
    {
        $this->Parent = $t_Parent;
    }
    public function get_Parent() : ?int
    {
        return $this->Parent;
    }

    public function set_Dstart(string $t_Dstart) : void
    {
        $this->Dstart = $t_Dstart;
    }

    public function get_Dstart() : string
    {
        return $this->Dstart;
    }

    public function set_Titre(string $t_Titre) : void
    {
        $this->Titre = $t_Titre;
    }
    public function get_Titre() : string
    {
        return $this->Titre;
    }
    public function set_Descr(string $t_Descr) : void
    {
        $this->Descr = $t_Descr;
    }
    public function get_Descr() : string
    {
        return $this->Descr;
    }

    public function set_DClot(string $t_DClot) : void
    {
        $this->DClot = $t_DClot;
    }
    public function get_DClot() : string
    {
        return $this->DClot;
    }
    public function set_Statut(string $t_Statut) : void
    {
        $this->Statut = $t_Statut;
    }
    public function get_Statut() : string
    {
        return $this->Statut;
    }
    public function set_Prior(int $t_Prior) : void
    {
        $this->Prior = $t_Prior;
    }
    public function get_Prior() : int
    {
        return $this->Prior;
    }
    public function set_Dech(string $t_Dech) : void
    {
        $this->Dech = $t_Dech;
    }
    public function get_Dech() : string
    {
        return $this->Dech;
    }

    public static function fromArray(array $Targs) : Job
    {
        $instance = new self();     // équivalent du pointeur this sur autoinstanciation
        $instance->set_Pk($Targs['Pk'] ?? null);     //if(isset($Targs['Pk'])) $instance->set_Pk($Targs['Pk']); else $instance->set_Pk(null);
        $instance->set_Statut(htmlspecialchars_decode($Targs['Statut']) ?? '');
        $instance->set_Titre(htmlspecialchars_decode($Targs['Titre']) ?? '');
        $instance->set_Dstart(htmlspecialchars_decode($Targs['Dstart'] ?? ''));
        $instance->set_Descr(htmlspecialchars_decode($Targs['Descr']) ?? '');
        $instance->set_DClot(htmlspecialchars_decode(($Targs['DClot']) ?? ''));
        $instance->set_Fk_Projet((int)($Targs['Fk_Projet']) ?? 0);
        $ParentRaw = $Targs['Parent'] ?? null;
        $instance->set_Parent(($ParentRaw === null || $ParentRaw === '') ? null : (int)$ParentRaw);
        $instance->set_Dech(htmlspecialchars_decode(($Targs['Dech']) ?? ''));
        $instance->set_Prior($Targs['Prior'] ?? 1);

        return $instance;
    }

}