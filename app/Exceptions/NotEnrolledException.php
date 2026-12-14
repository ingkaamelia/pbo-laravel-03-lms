<?php

namespace App\Exceptions;

class NotEnrolledException extends LmsException
{
    public function __construct(string $courseTitle = '')
    {
        parent::__construct("Anda belum terdaftar di kelas \"{$courseTitle}\". Silakan daftar terlebih dahulu.");
    }
}
