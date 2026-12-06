<?php

declare(strict_types=1);

namespace App\Domains\Decorator;

class BasicBubbleTea implements BubbleTea {

    public function description() {
        return "Basic Bubble Tea";
    }

    public function cost() {
        return 2.25;
    }
}
