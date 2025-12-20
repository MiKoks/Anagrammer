<?php

namespace App\Services;

use App\Models\Word;
use App\Contracts\WordFinder;

class AnagramFinder implements WordFinder
{
    public function __construct(
        private WordNormalizer $normalizer,
        private SignatureGenerator $signer
    ) {}

    public function find(string $inputWord, bool $excludeInput = true): array
    {
        $normalized = $this->normalizer->normalize($inputWord);
        $signature  = $this->signer->signature($normalized);
        $length     = mb_strlen($normalized, 'UTF-8');

        $query = Word::query()
            ->where('length', $length)
            ->where('signature', $signature);

        if ($excludeInput) {
            $query->where('normalized', '!=', $normalized);
        }

        return $query->orderBy('word')->pluck('word')->all();
    }
}
