<?php

namespace App\Exceptions;

class SubmissionLockedException extends LmsException
{
    public function __construct()
    {
        parent::__construct('Tugas sudah dinilai sehingga tidak dapat dikirim ulang.');
    }
}
