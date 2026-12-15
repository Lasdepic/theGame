<?php

namespace Personnage\Zarek;

use Personnage\Personnage;

class Zarek extends Personnage
{
    public function __construct()
    {
        parent::__construct(
            "Zarek",
            "M",
            80,
            65,
            50,
            100
        );
    }
}