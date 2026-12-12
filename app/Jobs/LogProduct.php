<?php

namespace App\Jobs;

use App\Models\Product;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class LogProduct implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */

    public function __construct(public Product $product)
    {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info("a new product created with name {$this->product->name} and price {$this->product->price}");
    }
}
