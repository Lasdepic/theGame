<?php

namespace Personnage\Ragnar;

use Personnage\Personnage;

class Ragnar extends Personnage
{
    public function __construct()
    {
        parent::__construct(
            "Ragnar",
            "M",
            90,
            70,
            40,
            100
        );
    }
}