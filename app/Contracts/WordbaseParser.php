<?php

namespace App\Contracts;

use Psr\Http\Message\StreamInterface;

interface WordbaseParser
{
    public function parse(StreamInterface $stream): iterable;
}
