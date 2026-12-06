<?php

declare(strict_types=1);

namespace App\Domains\State;

class BananaMan
{
    private $state;

    public function __construct(BananaState $state)
    {
        $this->state = $state;
    }

    public function setState(BananaState $state)
    {
        $this->state = $state;
    }
    
    public function changeState()
    {
        $this->state->doYourThing();
    }
}
