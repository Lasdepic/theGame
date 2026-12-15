<?php

namespace Personnage\Astrid;

use Personnage\Personnage;

class Astrid extends Personnage
{
    public function __construct()
    {
        parent::__construct(
            "Astrid",
            "F",
            75,
            60,
            55,
            100
        );
    }
}