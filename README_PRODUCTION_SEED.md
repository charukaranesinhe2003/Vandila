# Vandila Sri Lanka Production Seed

This import adds Sri Lanka-only tour inventory without truncating or deleting existing manual records. Public tour prices are marked `quote_required` because the supplied contracts verify hotel rates only; transport, guides, tickets, safaris and activities require a current written quotation.

## Requirements

- XAMPP PHP and MySQL/MariaDB running.
- Existing `config/db.php` configured for the local database.
- Original PDFs retained in `F:\CHANDILA\Vandila\tours`.

## Exact execution commands

Run from `F:\CHANDILA\Vandila\Vandila_tours`:

```powershell
C:\xampp\php\php.exe database\backup_database.php
C:\xampp\php\php.exe database\seed_vandila_production.php --dry-run
C:\xampp\php\php.exe database\seed_vandila_production.php --migrate --apply
C:\xampp\php\php.exe database\seed_vandila_production.php --apply
C:\xampp\php\php.exe database\validate_vandila_production_seed.php
```

The second apply is the idempotency check. It updates owned records and rebuilds owned relationships without duplicating source documents, hotels, rooms, offers, rates, destinations or tours.

## Safe cleanup

Remove only records owned by this seed namespace:

```powershell
C:\xampp\php\php.exe database\seed_vandila_production.php --rollback
```

The cleanup uses the `seeded_entities` registry and does not delete pre-existing destinations or other manual records.

## Full local restore

If a complete pre-import restore is required, use the timestamped SQL file created under `database/backups/` in phpMyAdmin or the MySQL client. This contains local user and booking data and must not be committed or shared.

## Data locations

- `data/production_seed/destinations.php` — 35 researched destination records.
- `data/production_seed/hotels_and_offers.php` — 11 hotels, 43 room types, 17 contracts, rate matrices and supplements.
- `data/production_seed/tours.php` — 21 tours and 178 complete itinerary days.
- `data/pdf_extraction/pdf_inventory.json` — reproducible PDF inventory with hashes and extraction diagnostics.
- `data/pdf_extraction/text/` — page-delimited extracted text.
- `data/pdf_extraction/contact_sheets/` — visual inspection sheets.
- `reports/production_seed/` — import, conflict, source, image and validation reports.

## Commercial safety

- `hotel_rooms.price_per_night` remains `NULL`; it is not a seasonal contract table.
- Contract values live only in `hotel_offer_rates` with currency, date range, basis, source document and page.
- Hotel offers are imported inactive until Vandila confirms signed contract acceptance and commercial activation.
- Conflicting source rows are inactive or pending review.
- Seeded tours use price `0` with `pricing_status=quote_required`; the website renders “Request a tailored quote,” not a zero-price offer.
- No source PDF, bank-account detail or Windows file path is copied into public records.
