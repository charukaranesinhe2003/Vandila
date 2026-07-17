# Vandila Production Seed — Completion Report

Generated 2026-07-16.

## Results

| Metric | Result |
|---|---:|
| PDFs found | 13 |
| PDFs successfully processed | 13 |
| PDFs partially processed | 0 |
| Duplicate PDFs | 0 |
| Failed PDFs | 0 |
| PDF pages visually inspected | 63 |
| Hotels created | 11 |
| Hotel offers created | 17 |
| Room types created | 43 |
| Seasonal rate rows created | 255 |
| Offer supplements created | 106 |
| Destination catalog | 35 |
| New destination rows created | 29 |
| Existing destination rows reused without overwrite | 6 |
| Tours created on first apply | 21 |
| Tours updated on idempotency apply | 21 |
| Itinerary days created/rebuilt | 178 |
| Hotel assignments created/rebuilt | 77 |
| Image requirements mapped | 154 |
| Fake/broken image paths inserted | 0 |
| Document-level conflicts | 2 |
| Conflicting rate rows inactive | 18 |
| Import failures remaining | 0 |

The first write attempt encountered a reversed category lookup, rolled back its transaction, was fixed, and was recorded in `import_errors.log`. Subsequent complete applies and validation passed.

## Source and verification matrix

| Item | Source | Verification Status | Database Record | Notes |
|---|---|---|---|---|
| 13 hotel documents | Supplied PDFs in `tours/` | Visually verified | `source_documents` (13) | SHA-256, page count, relative path and import batch stored. |
| Hotel identities and rooms | Supplied PDFs plus official hotel sites | PDF and internet verified | `hotels` (11), `hotel_rooms` (43) | Generic room price intentionally `NULL`. |
| Contract rates | Supplied PDF rate tables | PDF verified or conflict | `hotel_offer_rates` (255) | Currency, date range, basis, source PDF and page stored. |
| Contract activation | Supplied PDFs | Manual confirmation required | `hotel_offers` (17, inactive) | Signed agent acceptance is not proven by the files. |
| Sri Lankan destinations | Sri Lanka Tourism, SLTDA, UNESCO, DWC and OpenStreetMap | Internet verified | 35 catalog destinations | Six pre-existing destination records were reused without overwrite. |
| Tour marketing content | Original content based on verified places | Generated marketing content | `tours` (21) | Published as request-a-quote, never as confirmed zero-price products. |
| Day itineraries | Verified geography plus practical planning estimates | Generated and database validated | Tour JSON and `tour_places` (178 itinerary days) | Distances/times are approximate and require final operational reconfirmation. |
| Hotel assignments | PDF hotel coverage matched by overnight destination | Date confirmation required | `tour_hotel_options` (77) | No contract rate attached until travel dates are known. |
| Images | Image requirements only | Pending licensed sourcing | `IMAGE_MANIFEST.json` (154) | No fake paths or temporary URLs inserted. |

## Database changes

Additive migration `2026_07_16_production_tour_seed_support.sql` created:

- `seed_import_batches`
- `source_documents`
- `hotel_offers`
- `hotel_offer_rates`
- `hotel_offer_supplements`
- `seeded_entities`

It added backward-compatible metadata to destinations, tours, hotels, hotel rooms, tour places and tour hotel options. No table was dropped or truncated. Existing manual tours, bookings, users and destinations were preserved.

## Testing

- Database validation: PASS (duplicate keys, date ranges, currencies, rate traceability, JSON itineraries, foreign keys and orphan checks).
- Idempotency: PASS; repeated complete applies created no duplicate source, destination, hotel, room, offer, rate, supplement or tour records.
- PHP syntax: PASS for 263 PHP files.
- Public HTTP: PASS for all 21 seeded tour details and all 11 seeded hotel details.
- Tour search, destination, category, duration and combined filters: PASS after fixing reused PDO search placeholders.
- Public API filter response: PASS.
- Quote safety: PASS; no seeded tour or hotel page displays `LKR 0`, hardcoded currency conversion, invented reviews or generic free-cancellation claims.
- Booking safety: PASS; direct booking of a quote-required tour redirects to the custom quotation workflow.
- Admin HTTP: PASS for tours list, seeded tour editor, hotels list, hotel contract-offer report and destinations list.
- Local referenced assets: PASS; no broken local image response found in tested seeded detail pages.
- Apache error log: no new PHP warnings/fatals during tested public/filter routes.
- Mobile/tablet/desktop visual interaction: NOT RUN because the required in-app browser runtime reported no available browser instance. Server-rendered responsive pages were exercised over HTTP, but visual viewport verification remains manual.

## Remaining manual review

1. Confirm the Water Garden Summer 2026 year discrepancies before activating the 18 conflicting rate rows.
2. Confirm the Amaya winter document’s `2025/26` subject against its 2026/27 validity and tables.
3. Confirm signed/accepted commercial contracts, then activate approved `hotel_offers` in the admin/database workflow.
4. Configure current transport, guide, entrance, safari, activity, service-fee and tax components; until then all seeded tours correctly require a quote.
5. Source owned or commercially licensed imagery from `IMAGE_MANIFEST.json` and upload it through the existing media workflow.
6. Complete visual responsive checks in a browser at desktop, tablet and mobile widths.

## Commands

First apply:

```powershell
C:\xampp\php\php.exe database\backup_database.php
C:\xampp\php\php.exe database\seed_vandila_production.php --dry-run
C:\xampp\php\php.exe database\seed_vandila_production.php --migrate --apply
C:\xampp\php\php.exe database\validate_vandila_production_seed.php
```

Repeat/idempotency apply:

```powershell
C:\xampp\php\php.exe database\seed_vandila_production.php --apply
```

Safe rollback of this seed namespace only:

```powershell
C:\xampp\php\php.exe database\seed_vandila_production.php --rollback
```

