<?php

namespace App\Events;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DemoEvent implements ShouldQueue
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public int $id,
        public ?int $userId,
        public string $event,
        public ?string $description = null,
        public array $metadata = []
    ) {}
}
