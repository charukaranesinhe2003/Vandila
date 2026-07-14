-- add_rich_tour_place_popup_fields.sql
-- Add fields to support rich map popups

ALTER TABLE places 
ADD COLUMN IF NOT EXISTS place_label VARCHAR(120) NULL AFTER type,
ADD COLUMN IF NOT EXISTS highlight_label VARCHAR(120) NULL AFTER estimated_duration,
ADD COLUMN IF NOT EXISTS activities LONGTEXT NULL AFTER gallery_images;

CREATE INDEX IF NOT EXISTS idx_places_is_active ON places(is_active);

-- Seed data for Tour ID 8
-- We will just update existing places assuming they exist for Tour ID 8 or insert them.
-- Assuming "Colombo (Start)" exists, we will update it.
UPDATE places 
SET place_label = 'City Stop', 
    estimated_duration = COALESCE(NULLIF(estimated_duration, ''), '2 hrs'),
    highlight_label = 'Scenic Intro', 
    activities = '["Meet your guide", "City orientation", "Scenic coastal drive"]'
WHERE name LIKE 'Colombo%';

UPDATE places 
SET place_label = 'Historic Fort', 
    estimated_duration = COALESCE(NULLIF(estimated_duration, ''), '2 hrs'),
    highlight_label = 'Sunset Views', 
    activities = '["Walk the ramparts", "Visit Dutch Hospital", "Lighthouse tour"]'
WHERE name LIKE 'Galle Fort%';

UPDATE places
SET place_label = COALESCE(NULLIF(place_label, ''), 'Beach Stop'),
    estimated_duration = COALESCE(NULLIF(estimated_duration, ''), '2 hrs'),
    highlight_label = COALESCE(NULLIF(highlight_label, ''), 'Coastal Escape'),
    activities = CASE WHEN activities IS NULL OR activities = '' OR activities = '[]'
        THEN '["Relax by the ocean", "Sunset viewpoint", "Coastal photo stop"]'
        ELSE activities
    END
WHERE name LIKE 'Mirissa%';
