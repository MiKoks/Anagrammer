<?php

namespace Tests\Feature;

use App\Models\Word;
use App\Services\SignatureGenerator;
use App\Services\WordNormalizer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnagramsEndpointTest extends TestCase
{
    use RefreshDatabase;

    public function test_returns_anagrams_from_database(): void
    {
        $normalizer = app(WordNormalizer::class);
        $signer = app(SignatureGenerator::class);

        $a = 'listen';
        $b = 'silent';
        $normA = $normalizer->normalize($a);
        $normB = $normalizer->normalize($b);

        Word::create([
            'word' => $a,
            'normalized' => $normA,
            'signature' => $signer->signature($normA),
            'length' => mb_strlen($normA, 'UTF-8'),
        ]);

        Word::create([
            'word' => $b,
            'normalized' => $normB,
            'signature' => $signer->signature($normB),
            'length' => mb_strlen($normB, 'UTF-8'),
        ]);

        $response = $this->getJson('/api/anagrams?word=listen');
        $response->assertOk();
        $response->assertJson([
            'word' => 'listen',
            'count' => 1,
        ]);
        $response->assertJsonFragment(['silent']);
    }

    public function test_validates_missing_word(): void
    {
        $response = $this->getJson('/api/anagrams');
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['word']);
    }
}
