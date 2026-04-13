# Lunar Marketplace

Reusable marketplace integration scaffolding for Lunar stores.

## Included channels

- Amazon UK
- eBay UK
- Etsy

## Responsibilities

- Marketplace account persistence
- Listing, inventory, order, and sync-event models
- API clients and services
- Queue jobs for listing sync and order import
- Config publishing and migrations

## Store-side responsibilities

The consuming app is expected to provide:

- channel-specific sellable resolvers
- pricing parity calculators
- order transformers
- admin UI and product metadata models

## Development

```bash
composer install
composer test
```
