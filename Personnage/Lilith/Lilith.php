<?php

namespace Personnage\Lilith;

use Personnage\Personnage;

class Lilith extends Personnage
{
    public function __construct()
    {
        parent::__construct(
            "Lilith",
            "F",
            60,
            70,
            90,
            100
        );
    }
}