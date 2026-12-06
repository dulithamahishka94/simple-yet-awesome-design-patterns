<?php

declare(strict_types=1);

namespace App\Domains\Command;

use LogicException;

final class SetCurtain implements StageCommand
{
    private ?bool $previous = null;

    private Curtain $curtain;
    private bool $target;

    public function __construct(Curtain $curtain, bool $target)
    {
        $this->curtain = $curtain;
        $this->target = $target;
    }

    public function execute(): string
    {
        if ($this->previous !== null) {
            throw new LogicException('Use a fresh command for another execution.');
        }
        $this->previous = $this->curtain->isOpen();
        return $this->curtain->moveTo($this->target);
    }

    public function undo(): string
    {
        if ($this->previous === null) {
            throw new LogicException('This command has not executed.');
        }
        return $this->curtain->moveTo($this->previous);
    }
}
