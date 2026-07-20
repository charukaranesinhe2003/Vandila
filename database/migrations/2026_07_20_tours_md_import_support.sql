-- Keep the database enum aligned with the room-tier choices exposed by the
-- admin hotel form. "Standard" appears in tours.md and in the form UI.
ALTER TABLE hotel_rooms
    MODIFY COLUMN tier ENUM('standard', 'silver', 'gold', 'premium', 'custom')
    DEFAULT 'gold';

ALTER TABLE tour_hotel_options
    MODIFY COLUMN tier ENUM('standard', 'silver', 'gold', 'premium', 'custom')
    DEFAULT 'gold';
