<?php

namespace App\Exceptions;

class AlreadyEnrolledException extends LmsException
{
    public function __construct(string $courseTitle = '')
    {
        parent::__construct("Anda sudah terdaftar di kelas \"{$courseTitle}\".");
    }
}
