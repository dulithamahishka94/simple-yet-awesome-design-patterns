<?php

declare(strict_types=1);

namespace App\Domains\AbstractFactory;

final class RegistrationDesk
{
    public function issue(FestivalFactory $factory): string
    {
        $pass = $factory->makePass();
        $map = $factory->makeMap();

        return $pass->label() . ' | ' . $map->directions();
    }
}
