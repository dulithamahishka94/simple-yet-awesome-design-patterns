<?php

declare(strict_types=1);

namespace App\Domains\Decorator;

class Sugar extends BubbleTeaDecorator {

    private $bubble_tea;

    public function __construct(BubbleTea $basic_bubble_tea) {
        $this->bubble_tea = $basic_bubble_tea;
    }

    public function description() {
        return $this->bubble_tea->description() . ' With 1 x Sugar.';
    }

    public function cost() {
        return $this->bubble_tea->cost() + 0.15;
    }
}
