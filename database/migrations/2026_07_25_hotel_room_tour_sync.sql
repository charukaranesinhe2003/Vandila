-- Hotel -> room -> tour editor synchronization safeguards.
-- Preflight completed on 2026-07-25: no duplicate (tour, stay, room) rows.

ALTER TABLE hotels
    ADD INDEX idx_hotels_admin_catalog (is_active, publication_status, name);

ALTER TABLE hotel_rooms
    ADD INDEX idx_hotel_rooms_catalog (hotel_id, is_active, sort_order);

ALTER TABLE tour_hotel_options
    ADD UNIQUE INDEX uq_tour_stay_room (tour_id, tour_place_id, room_id);
