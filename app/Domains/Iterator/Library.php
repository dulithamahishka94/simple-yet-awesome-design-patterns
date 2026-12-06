<?php

declare(strict_types=1);

namespace App\Domains\Iterator;

use IteratorAggregate;
use Traversable;

final class Library implements IteratorAggregate
{
    // Each shelf name holds a list of Book objects.
    private array $shelves = [];

    public function shelve(string $shelf, Book $book): void
    {
        $this->shelves[$shelf][] = $book;
    }

    public function getIterator(): Traversable
    {
        foreach ($this->shelves as $books) {
            foreach ($books as $book) {
                yield $book;
            }
        }
    }
}
