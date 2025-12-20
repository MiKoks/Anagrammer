<?php

namespace App\Services;

use App\Models\Word;
use Illuminate\Support\Facades\Http;

class WordbaseImporter
{
    public function __construct(
        private WordNormalizer $normalizer,
        private SignatureGenerator $signer
    ) {}

    public function import(int $chunkSize = 2000): array
    {
        $url = config('anagrammer.wordbase_url');
        set_time_limit(0);

        $response = Http::timeout(300)
            ->withOptions(['stream' => true])
            ->get($url);

        $response->throw();

        $stream = $response->toPsrResponse()->getBody();

        $imported = 0;
        $skipped = 0;

        $batch = [];

        foreach ($this->streamLines($stream) as $line) {

            $raw = trim($line);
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

    private function streamLines($stream): \Generator
    {
        $buffer = '';

        while (!$stream->eof()) {
            $buffer .= $stream->read(8192);
            while (($pos = strpos($buffer, "\n")) !== false) {
                $line = substr($buffer, 0, $pos);
                $buffer = substr($buffer, $pos + 1);
                yield rtrim($line, "\r");
            }
        }

        if ($buffer !== '') {
            yield rtrim($buffer, "\r");
        }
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
