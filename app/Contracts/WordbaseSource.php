<?php

namespace App\Contracts;

use Psr\Http\Message\StreamInterface;

interface WordbaseSource
{
    public function openStream(): StreamInterface;
}
