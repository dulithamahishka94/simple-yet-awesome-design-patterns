<?php

declare(strict_types=1);

namespace App\Domains\Builder;

final class KitBuilder
{
    private int $water = 0;
    private int $meals = 0;
    private int $blankets = 0;

    public function water(int $count): self
    {
        $this->water = $count;
        return $this;
    }

    public function meals(int $count): self
    {
        $this->meals = $count;
        return $this;
    }

    public function blankets(int $count): self
    {
        $this->blankets = $count;
        return $this;
    }

    public function build(): ReliefKit
    {
        return new ReliefKit($this->water, $this->meals, $this->blankets);
    }
}
