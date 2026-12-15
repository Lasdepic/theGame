<?php

namespace Personnage\Thalion;

use Personnage\Personnage;

class Thalion extends Personnage
{
    public function __construct()
    {
        parent::__construct(
            "Thalion",
            "M",
            80,
            65,
            50,
            100
        );
    }
}