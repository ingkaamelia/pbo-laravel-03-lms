<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Materi 4 - Constructor & Destructor.
 * Mengumpulkan catatan aktivitas di memori, lalu menuliskannya ke log
 * ketika objek dihancurkan (__destruct) di akhir siklus hidup objek.
 */
class ActivityLogger
{
    /** @var array<int,array{message:string,context:array}> */
    private array $buffer = [];

    public function __construct(private string $channel = 'lms')
    {
    }

    public function record(string $message, array $context = []): void
    {
        $this->buffer[] = ['message' => $message, 'context' => $context];
    }

    public function pending(): int
    {
        return count($this->buffer);
    }

    public function flush(): void
    {
        foreach ($this->buffer as $entry) {
            Log::info("[{$this->channel}] {$entry['message']}", $entry['context']);
        }
        $this->buffer = [];
    }

    public function __destruct()
    {
        try {
            $this->flush();
        } catch (Throwable) {
            // Pada saat shutdown, facade Log bisa saja sudah tidak tersedia.
        }
    }
}
