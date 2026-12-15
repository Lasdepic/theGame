<?php

namespace Personnage;

class Personnage
{
public String $name;
public String $sexe;
public int $force;
public int $endurance;
public int $agility;
public int $life;
function  __construct($name,$sexe, $force, $endurance, $agility, $life)
{
    $this->name = $name;
    $this->sexe = $sexe;
    $this->force = $force;
    $this->endurance = $endurance;
    $this->agility = $agility;
    $this->life = $life;
}

public function getSexe(){
    if($this->sexe == "M"){
        echo "Masculin";
    } else if($this->sexe == "F"){
        echo "Femme";
    } else {
        echo "Pas de sexe";
    }
}

public function getForce(){
    $force = $this->force;
    $forceMax= min($force, 100);
    return $forceMax;
    }

public function getEndurance(){
    $endurance = $this->endurance;
    $enduranceMax= min($endurance, 100);
    return $enduranceMax;
}
public function getAgility(){
    $agility = $this->agility;
    $agilityMax= min($agility, 100);
    return $agilityMax;
}
public function getLife(){
    $life = $this->life;
    $lifeMax= min($life, 100);
    return $lifeMax;
}
}
$personnage = new Personnage("Jordan", "M", 30, 30, 20, 100);

echo $personnage->getEndurance();
