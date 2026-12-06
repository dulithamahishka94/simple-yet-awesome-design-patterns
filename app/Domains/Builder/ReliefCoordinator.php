<?php

declare(strict_types=1);

namespace App\Domains\Builder;

final class ReliefCoordinator
{
    public function riverKit(KitBuilder $builder): ReliefKit
    {
        return $builder->water(6)->meals(4)->blankets(2)->build();
    }
}
