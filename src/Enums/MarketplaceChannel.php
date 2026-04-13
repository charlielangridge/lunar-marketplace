<?php

namespace Charlielangridge\LunarMarketplace\Enums;

enum MarketplaceChannel: string
{
    case Amazon = 'amazon';
    case Ebay = 'ebay';
    case Etsy = 'etsy';
    case OnBuy = 'onbuy';
    case TikTokShop = 'tiktok_shop';
}
