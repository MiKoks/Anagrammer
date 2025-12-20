<?php

namespace App\Services;

use App\Contracts\WordbaseParser;
use App\Contracts\WordbaseSource;
use App\Models\Word;

class WordbaseImporter
{
    public function __construct(
        private WordbaseSource $source,
        private WordbaseParser $parser,
        private WordNormalizer $normalizer,
        private SignatureGenerator $signer
    ) {}

    public function import(int $chunkSize = 2000): array
    {
        set_time_limit(0);

        $stream = $this->source->openStream();

        $imported = 0;
        $skipped = 0;
        $batch = [];

        foreach ($this->parser->parse($stream) as $raw) {
            $raw = trim($raw);
            if ($raw === '') { $skipped++; continue; }

            $normalized = $this->normalizer->normalize($raw);
            if ($normalized === '') { $skipped++; continue; }

            $batch[] = [
                'word' => $raw,
                'normalized' => $normalized,
                'signature' => $this->signer->signature($normalized),
                'length' => mb_strlen($normalized, 'UTF-8'),
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if (count($batch) >= $chunkSize) {
                $imported += $this->flush($batch);
                $batch = [];
            }
        }

        if (!empty($batch)) {
            $imported += $this->flush($batch);
        }

        return ['imported' => $imported, 'skipped' => $skipped];
    }

    private function flush(array $rows): int
    {
        Word::query()->upsert(
            $rows,
            ['normalized'],
            ['word', 'signature', 'length', 'updated_at']
        );

        return count($rows);
    }
}
