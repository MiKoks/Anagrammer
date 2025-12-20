<?php

namespace App\Wordbase;

use App\Contracts\WordbaseParser;
use Psr\Http\Message\StreamInterface;

class LineStreamWordbaseParser implements WordbaseParser
{
    public function parse(StreamInterface $stream): iterable
    {
        $buffer = '';

        while (!$stream->eof()) {
            $buffer .= $stream->read(8192);

            while (($pos = strpos($buffer, "\n")) !== false) {
                $line = substr($buffer, 0, $pos);
                $buffer = substr($buffer, $pos + 1);
                $word = rtrim($line, "\r");
                if ($word !== '') {
                    yield $word;
                }
            }
        }

        if ($buffer !== '') {
            $word = rtrim($buffer, "\r");
            if ($word !== '') {
                yield $word;
            }
        }
    }
}
