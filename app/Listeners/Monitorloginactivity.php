<?php

namespace App\Listeners;

use App\Events\Loginactivity;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class Monitorloginactivity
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
    public function handle(Loginactivity $event): void
    {
        //
    }
}
