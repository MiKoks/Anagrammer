<?php

namespace App\Contracts;

interface AnagramResponseFormatter
{
    public function format(string $inputWord, array $anagrams): array;
}
