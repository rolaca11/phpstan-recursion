<?php

namespace App;

use Closure;
use Spatie\LaravelData\Data;

class DataWithClosure extends Data
{
    public function __construct(
        public readonly Closure $resolver,
    ) {
    }
}
