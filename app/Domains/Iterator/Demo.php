<?php

declare(strict_types=1);

namespace App\Domains\Iterator;

/**
 * Runs the example from https://dulitharajapaksha.com/iterator-design-pattern
 */
final class Demo
{
    public function run(): void
    {
        $library = new Library();
        $library->shelve('history', new Book('A Short History of Bananas'));
        $library->shelve('cooking', new Book('Coconut Soup'));
        $library->shelve('history', new Book('The Harbour Years'));

        foreach ($library as $book) {
            echo $book->title . PHP_EOL;
        }

        $firstVisitor = $library->getIterator();
        $secondVisitor = $library->getIterator();
        $firstVisitor->rewind();
        $secondVisitor->rewind();
        $firstVisitor->next();

        echo 'First visitor: ' . $firstVisitor->current()->title . PHP_EOL;
        echo 'Second visitor: ' . $secondVisitor->current()->title . PHP_EOL;
        echo 'Fresh walk: ' . count(iterator_to_array($library, false)) . ' books' . PHP_EOL;
    }
}
