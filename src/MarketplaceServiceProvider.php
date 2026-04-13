<?php

namespace Charlielangridge\LunarMarketplace;

use Charlielangridge\LunarMarketplace\Services\AmazonClient;
use Charlielangridge\LunarMarketplace\Services\Ebay\EbayClient;
use Charlielangridge\LunarMarketplace\Services\Ebay\EbayInventoryService;
use Charlielangridge\LunarMarketplace\Services\Ebay\EbayOAuthService;
use Charlielangridge\LunarMarketplace\Services\Ebay\EbayOfferService;
use Charlielangridge\LunarMarketplace\Services\Ebay\EbayOrderService;
use Charlielangridge\LunarMarketplace\Services\Etsy\EtsyClient;
use Charlielangridge\LunarMarketplace\Services\Etsy\EtsyFulfillmentService;
use Charlielangridge\LunarMarketplace\Services\Etsy\EtsyInventoryService;
use Charlielangridge\LunarMarketplace\Services\Etsy\EtsyListingService;
use Charlielangridge\LunarMarketplace\Services\Etsy\EtsyOAuthService;
use Charlielangridge\LunarMarketplace\Services\Etsy\EtsyOrderService;
use Charlielangridge\LunarMarketplace\Services\FeedsService;
use Charlielangridge\LunarMarketplace\Services\ListingsService;
use Charlielangridge\LunarMarketplace\Services\LwaTokenService;
use Charlielangridge\LunarMarketplace\Services\NotificationsService;
use Charlielangridge\LunarMarketplace\Services\OrdersService;
use Charlielangridge\LunarMarketplace\Services\ProductTypeDefinitionsService;
use Charlielangridge\LunarMarketplace\Services\ReportsService;
use Illuminate\Support\ServiceProvider;

class MarketplaceServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/lunar-marketplace.php',
            'lunar-marketplace',
        );

        $this->app->singleton(LwaTokenService::class);
        $this->app->singleton(AmazonClient::class);
        $this->app->singleton(ListingsService::class);
        $this->app->singleton(FeedsService::class);
        $this->app->singleton(OrdersService::class);
        $this->app->singleton(NotificationsService::class);
        $this->app->singleton(ReportsService::class);
        $this->app->singleton(ProductTypeDefinitionsService::class);
        $this->app->singleton(EbayOAuthService::class);
        $this->app->singleton(EbayClient::class);
        $this->app->singleton(EbayInventoryService::class);
        $this->app->singleton(EbayOfferService::class);
        $this->app->singleton(EbayOrderService::class);
        $this->app->singleton(EtsyOAuthService::class);
        $this->app->singleton(EtsyClient::class);
        $this->app->singleton(EtsyListingService::class);
        $this->app->singleton(EtsyInventoryService::class);
        $this->app->singleton(EtsyOrderService::class);
        $this->app->singleton(EtsyFulfillmentService::class);
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        $this->publishes([
            __DIR__.'/../config/lunar-marketplace.php' => config_path('lunar-marketplace.php'),
        ], 'lunar-marketplace-config');
    }
}
