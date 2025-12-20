<?php

namespace App\Formatters;

use App\Contracts\AnagramResponseFormatter;

class DefaultAnagramJsonFormatter implements AnagramResponseFormatter
{
    public function format(string $inputWord, array $anagrams): array
    {
        return [
            'word' => $inputWord,
            'count' => count($anagrams),
            'anagrams' => $anagrams,
        ];
    }
}
