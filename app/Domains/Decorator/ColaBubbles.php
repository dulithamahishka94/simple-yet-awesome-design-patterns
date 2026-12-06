<?php

declare(strict_types=1);

namespace App\Domains\Decorator;

class ColaBubbles extends BubbleTeaDecorator {

    private $bubble_tea;

    public function __construct(BubbleTea $basic_bubble_tea) {
        $this->bubble_tea = $basic_bubble_tea;
    }

    public function description() {
        return $this->bubble_tea->description() . ' With 1 x Cola Bubbles.';
    }

    public function cost() {
        return $this->bubble_tea->cost() + 0.55;
    }
}
