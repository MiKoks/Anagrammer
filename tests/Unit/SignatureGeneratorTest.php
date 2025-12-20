<?php

namespace Tests\Unit;

use App\Services\SignatureGenerator;
use PHPUnit\Framework\TestCase;

class SignatureGeneratorTest extends TestCase
{
    public function test_generates_same_signature_for_anagrams(): void
    {
        $generator = new SignatureGenerator();

        $sig1 = $generator->signature('listen');
        $sig2 = $generator->signature('silent');

        $this->assertSame($sig1, $sig2);
        $this->assertSame('eilnst', $sig1);
    }

    public function test_handles_unicode_characters(): void
    {
        $generator = new SignatureGenerator();

        $sig1 = $generator->signature('õun');
        $sig2 = $generator->signature('unõ');

        $this->assertSame($sig1, $sig2);
    }
}
