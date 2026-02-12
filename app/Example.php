<?php

namespace App;

use Illuminate\Support\Collection;

class Example
{
    /**
     * Data::from() with a Closure property works fine.
     */
    public function fromWorks(): DataWithClosure
    {
        return DataWithClosure::from([
            'resolver' => fn () => null,
        ]);
    }

    /**
     * Data::collect() with a Closure property causes phpstan to OOM
     * via infinite type recursion in ClosureType.php / TypeTraverser.php.
     *
     * @return Collection<int, DataWithClosure>
     */
    public function collectCrashes(): Collection
    {
        return DataWithClosure::collect([
            ['resolver' => fn () => null],
        ]);
    }
}
