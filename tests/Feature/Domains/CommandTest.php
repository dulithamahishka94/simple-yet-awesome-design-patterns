<?php

declare(strict_types=1);

namespace Tests\Feature\Domains;

use App\Domains\Command\Curtain;
use App\Domains\Command\Demo;
use App\Domains\Command\SetCurtain;
use App\Domains\Command\StagePanel;
use LogicException;
use Tests\TestCase;

/**
 * Command pattern: https://dulitharajapaksha.com/command-design-pattern
 */
final class CommandTest extends TestCase
{
    public function test_the_demo_prints_the_output_from_the_blog_post(): void
    {
        $this->expectOutputString(<<<'TXT'
            Before show: closed
            Curtain open
            Curtain closed
            Undo: Curtain open
            Undo: Curtain closed
            TXT.PHP_EOL);

        (new Demo)->run();
    }

    public function test_undo_before_execute_is_refused(): void
    {
        $this->expectException(LogicException::class);

        (new SetCurtain(new Curtain, true))->undo();
    }

    public function test_a_command_runs_only_once(): void
    {
        $command = new SetCurtain(new Curtain, true);
        $command->execute();

        $this->expectException(LogicException::class);
        $command->execute();
    }

    public function test_undo_with_empty_history(): void
    {
        $this->assertSame('Nothing to undo', (new StagePanel)->undoLast());
    }
}
