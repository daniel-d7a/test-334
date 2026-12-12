<?php

namespace App\Listeners;

use App\Events\ProductCreatedEvent;
use App\Jobs\LogProduct;
use App\Mail\ProductCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class ProductCreationListner
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(ProductCreatedEvent $event): void
    {
        Mail::to(Auth::user()->email)->later(60, new ProductCreated($event->product));

        LogProduct::dispatch($event->product)->delay(now()->addSeconds(30));
    }
}
