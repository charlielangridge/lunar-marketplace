<?php

namespace Charlielangridge\LunarMarketplace\Enums;

enum AmazonCustomizationMode: string
{
    case ApiManaged = 'api_managed';
    case HybridManaged = 'hybrid_managed';
    case ManualManaged = 'manual_managed';
}
