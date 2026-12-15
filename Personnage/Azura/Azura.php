<?php

namespace Personnage\Azura;

use Personnage\Personnage;

class Azura extends Personnage
{
    public function __construct()
    {
        parent::__construct(
            "Azura",
            "F",
            30,
            100,
            100,
            100
        );
    }
}