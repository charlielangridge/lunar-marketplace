<?php

namespace Charlielangridge\LunarMarketplace;

use Charlielangridge\LunarMarketplace\Models\AmazonChannelAccount;
use Charlielangridge\LunarMarketplace\Models\Ebay\EbayChannelAccount;
use Charlielangridge\LunarMarketplace\Models\Etsy\EtsyChannelAccount;
use Filament\Contracts\Plugin;
use Filament\Navigation\NavigationGroup;
use Filament\Panel;

class LunarMarketplacePlugin implements Plugin
{
    public static function make(): static
    {
        return app(static::class);
    }

    public function getId(): string
    {
        return 'lunar-marketplace';
    }

    public function register(Panel $panel): void {}

    public function boot(Panel $panel): void
    {
        $groups = [];

        if (AmazonChannelAccount::where('active', true)->exists()) {
            $groups[] = NavigationGroup::make('Amazon')
                ->icon('heroicon-o-shopping-bag');
        }

        if (EbayChannelAccount::where('active', true)->exists()) {
            $groups[] = NavigationGroup::make('eBay')
                ->icon('heroicon-o-tag');
        }

        if (EtsyChannelAccount::where('active', true)->exists()) {
            $groups[] = NavigationGroup::make('Etsy')
                ->icon('heroicon-o-sparkles');
        }

        $panel->navigationGroups($groups);
    }
}
