<?php

namespace App\Wordbase;

use App\Contracts\WordbaseSource;
use Illuminate\Support\Facades\Http;
use Psr\Http\Message\StreamInterface;

class HttpWordbaseSource implements WordbaseSource
{
    public function openStream(): StreamInterface
    {
        $url = config('anagrammer.wordbase_url');

        if (!$url) {
            throw new \RuntimeException('WORDBASE_URL is not configured');
        }

        $response = Http::timeout(300)
            ->withOptions(['stream' => true])
            ->get($url);

        $response->throw();

        return $response->toPsrResponse()->getBody();
    }
}
