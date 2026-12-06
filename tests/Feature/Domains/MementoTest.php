<?php

declare(strict_types=1);

namespace Tests\Feature\Domains;

use App\Domains\Memento\Demo;
use App\Domains\Memento\DraftHistory;
use App\Domains\Memento\SpeechDraft;
use LogicException;
use Tests\TestCase;

/**
 * Memento pattern: https://dulitharajapaksha.com/memento-design-pattern
 */
final class MementoTest extends TestCase
{
    public function test_the_demo_prints_the_output_from_the_blog_post(): void
    {
        $this->expectOutputString(<<<'TXT'
            Edited: Let me begin with my many achievements.
            Restored: Welcome to the night market.
            TXT.PHP_EOL);

        (new Demo)->run();
    }

    public function test_a_snapshot_cannot_restore_another_draft(): void
    {
        $snapshot = (new SpeechDraft('First speech'))->save();

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('Snapshot belongs to another draft.');

        (new SpeechDraft('Second speech'))->restore($snapshot);
    }

    public function test_undo_without_a_checkpoint_is_refused(): void
    {
        $this->expectException(LogicException::class);

        (new DraftHistory)->undo(new SpeechDraft('Hello'));
    }
}
