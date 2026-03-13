<?php

namespace App\Providers;

use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;
use App\Events\LowStockAlert;
use App\Events\SaleConfirmed;
use App\Events\PurchaseConfirmed;
use App\Listeners\SendLowStockEmail;
use App\Listeners\SendSaleConfirmationEmail;
use App\Listeners\SendPurchaseConfirmationEmail;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
        LowStockAlert::class => [
            SendLowStockEmail::class,
        ],
        SaleConfirmed::class => [
            SendSaleConfirmationEmail::class,
        ],
        PurchaseConfirmed::class => [
            SendPurchaseConfirmationEmail::class,
        ],
    ];

    protected $shouldDiscoverEvents = false;
}