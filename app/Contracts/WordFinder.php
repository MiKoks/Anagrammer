<?php

namespace App\Contracts;

interface WordFinder
{
    public function find(string $inputWord, bool $excludeInput = true): array;
}
