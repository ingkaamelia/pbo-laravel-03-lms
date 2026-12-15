<?php

namespace App\Exceptions;

class AttendanceClosedException extends LmsException
{
    public function __construct(string $message = 'Presensi untuk pertemuan ini sedang ditutup.')
    {
        parent::__construct($message);
    }
}
