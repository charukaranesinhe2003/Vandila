<?php
// services/AIContentImporter/EntitySchemaRegistry.php

class EntitySchemaRegistry {
    
    public static function getSchema(string $entityType): ?array {
        $schemas = self::getAllSchemas();
        return $schemas[$entityType] ?? null;
    }

    public static function getAllSchemas(): array {
        return [
            'tour' => self::getTourSchema(),
            'destination' => self::getDestinationSchema(),
            'hotel' => self::getHotelSchema(),
            'place' => self::getPlaceSchema(),
            'activity' => self::getActivitySchema(),
            'story' => self::getStorySchema()
        ];
    }

    private static function getTourSchema(): array {
        return [
            'table' => 'tours',
            'primary_key' => 'id',
            'title' => 'Tour',
            'description' => 'A complete tour package with pricing and itinerary.',
            'fields' => [
                'title' => ['label' => 'Tour Title', 'type' => 'string', 'required' => true, 'ai_editable' => true, 'description' => 'The main name of the tour'],
                'subtitle' => ['label' => 'Subtitle', 'type' => 'string', 'required' => false, 'ai_editable' => true, 'description' => 'A short catchy subtitle'],
                'location' => ['label' => 'Location Details', 'type' => 'string', 'required' => false, 'ai_editable' => true, 'description' => 'General location (e.g., Colombo, Sri Lanka)'],
                'price' => ['label' => 'Base Price (Adult)', 'type' => 'decimal', 'required' => true, 'ai_editable' => true, 'description' => 'Adult price in LKR. Must be a number.'],
                'child_price' => ['label' => 'Child Price', 'type' => 'decimal', 'required' => false, 'ai_editable' => true, 'description' => 'Child price in LKR. Leave empty if same as adult.'],
                'group_size' => ['label' => 'Group Size', 'type' => 'string', 'required' => false, 'ai_editable' => true, 'description' => 'E.g., 1-4 people'],
                'start_end_location' => ['label' => 'Start/End Location', 'type' => 'string', 'required' => false, 'ai_editable' => true],
                'transport' => ['label' => 'Transport Type', 'type' => 'string', 'required' => false, 'ai_editable' => true],
                'best_time_to_visit' => ['label' => 'Best Time To Visit', 'type' => 'string', 'required' => false, 'ai_editable' => true],
                'duration' => ['label' => 'Duration', 'type' => 'string', 'required' => true, 'ai_editable' => true, 'description' => 'E.g., 5 Days / 4 Nights'],
                'nights' => ['label' => 'Nights', 'type' => 'string', 'required' => false, 'ai_editable' => true],
                'overview' => ['label' => 'Overview / Description', 'type' => 'longtext', 'required' => true, 'ai_editable' => true, 'description' => 'Full description of the tour. HTML is allowed.'],
                'category' => ['label' => 'Category', 'type' => 'string', 'required' => true, 'ai_editable' => true, 'description' => 'e.g., Wildlife, Cultural, Beach, Adventure'],
                'tour_type' => ['label' => 'Tour Type', 'type' => 'string', 'required' => false, 'ai_editable' => true, 'description' => 'e.g., Private, Group, Honeymoon'],
                'badge_label' => ['label' => 'Badge Label', 'type' => 'string', 'required' => false, 'ai_editable' => true, 'description' => 'e.g., Best Seller, New, Popular'],
                'is_popular' => ['label' => 'Is Popular', 'type' => 'boolean', 'required' => false, 'ai_editable' => true, 'allowed_values' => ['1', '0', 'true', 'false', 'yes', 'no']],
                'is_best_seller' => ['label' => 'Is Best Seller', 'type' => 'boolean', 'required' => false, 'ai_editable' => true, 'allowed_values' => ['1', '0', 'true', 'false', 'yes', 'no']],
                'default_pickup_location' => ['label' => 'Default Pickup Location', 'type' => 'string', 'required' => false, 'ai_editable' => true],
                // Relations
                'destination_names' => ['label' => 'Linked Destinations (Names)', 'type' => 'string', 'required' => false, 'ai_editable' => true, 'description' => 'A comma-separated list of destination names (e.g., Colombo, Kandy, Ella). The system will map these to the database automatically.'],
                'route_places' => ['label' => 'Route Stops', 'type' => 'json_array', 'required' => false, 'ai_editable' => true, 'description' => "A JSON array of objects representing route stops. Each object must have:\n- 'place_name' (string, e.g. 'Sigiriya')\n- 'place_type' (string, MUST be 'visit', 'activity', or 'hotel')\n- 'nights' (integer, 0 for visits, >0 for hotels)\nExample: [{\"place_name\": \"Sigiriya\", \"place_type\": \"visit\", \"nights\": 0}, {\"place_name\": \"Amaya Hills\", \"place_type\": \"hotel\", \"nights\": 1}]"],
                'itinerary' => ['label' => 'Itinerary', 'type' => 'json_array', 'required' => false, 'ai_editable' => true, 'description' => "A JSON array of daily itinerary objects. Each object must have:\n- 'title' (string, e.g. 'Day 1: Arrival in Colombo')\n- 'description' (string, the detailed text)\nExample: [{\"title\": \"Day 1\", \"description\": \"...\"}]"],
                'highlights' => ['label' => 'Highlights', 'type' => 'json_list', 'required' => false, 'ai_editable' => true, 'description' => 'Provide a bulleted list of highlights. One per line.'],
                'inclusions' => ['label' => 'Inclusions', 'type' => 'json_list', 'required' => false, 'ai_editable' => true, 'description' => 'Provide a bulleted list of inclusions. One per line.'],
                'exclusions' => ['label' => 'Exclusions', 'type' => 'json_list', 'required' => false, 'ai_editable' => true, 'description' => 'Provide a bulleted list of exclusions. One per line.']
            ]
        ];
    }

    private static function getDestinationSchema(): array {
        return [
            'table' => 'destinations',
            'primary_key' => 'id',
            'title' => 'Destination',
            'description' => 'A major city or region in Sri Lanka.',
            'fields' => [
                'name' => ['label' => 'Destination Name', 'type' => 'string', 'required' => true, 'ai_editable' => true],
                'header_text' => ['label' => 'Header Text', 'type' => 'string', 'required' => false, 'ai_editable' => true, 'description' => 'A catchy hero banner text'],
                'description' => ['label' => 'Description', 'type' => 'longtext', 'required' => true, 'ai_editable' => true, 'description' => 'Detailed description of the destination'],
                'region' => ['label' => 'Region', 'type' => 'string', 'required' => false, 'ai_editable' => true],
                'category' => ['label' => 'Category', 'type' => 'string', 'required' => false, 'ai_editable' => true],
                'best_for' => ['label' => 'Best For', 'type' => 'string', 'required' => false, 'ai_editable' => true, 'description' => 'e.g., Families, Couples, Solo Travelers'],
                'quote_text' => ['label' => 'Quote Text', 'type' => 'longtext', 'required' => false, 'ai_editable' => true],
                'quote_credit' => ['label' => 'Quote Credit', 'type' => 'string', 'required' => false, 'ai_editable' => true],
                'spotlight_title' => ['label' => 'Spotlight Title', 'type' => 'string', 'required' => false, 'ai_editable' => true],
                'spotlight_description' => ['label' => 'Spotlight Description', 'type' => 'longtext', 'required' => false, 'ai_editable' => true],
                'stat_one_value' => ['label' => 'Statistic 1 Value', 'type' => 'string', 'required' => false, 'ai_editable' => true, 'description' => 'e.g., 20+'],
                'stat_one_label' => ['label' => 'Statistic 1 Label', 'type' => 'string', 'required' => false, 'ai_editable' => true, 'description' => 'e.g., Ancient Ruins'],
                'stat_two_value' => ['label' => 'Statistic 2 Value', 'type' => 'string', 'required' => false, 'ai_editable' => true],
                'stat_two_label' => ['label' => 'Statistic 2 Label', 'type' => 'string', 'required' => false, 'ai_editable' => true],
                'stat_three_value' => ['label' => 'Statistic 3 Value', 'type' => 'string', 'required' => false, 'ai_editable' => true],
                'stat_three_label' => ['label' => 'Statistic 3 Label', 'type' => 'string', 'required' => false, 'ai_editable' => true]
            ]
        ];
    }

    private static function getHotelSchema(): array {
        return [
            'table' => 'hotels',
            'primary_key' => 'id',
            'title' => 'Hotel',
            'description' => 'Accommodation options like Hotels, Villas, Resorts.',
            'fields' => [
                'name' => ['label' => 'Hotel Name', 'type' => 'string', 'required' => true, 'ai_editable' => true],
                'type' => ['label' => 'Property Type', 'type' => 'enum', 'required' => false, 'ai_editable' => true, 'allowed_values' => ['hotel', 'villa', 'lodge', 'resort', 'restaurant', 'guesthouse', 'other']],
                'tier' => ['label' => 'Tier', 'type' => 'enum', 'required' => false, 'ai_editable' => true, 'allowed_values' => ['premium', 'gold', 'silver']],
                'badge_label' => ['label' => 'Badge Label', 'type' => 'string', 'required' => false, 'ai_editable' => true],
                'location_name' => ['label' => 'Location Name', 'type' => 'string', 'required' => false, 'ai_editable' => true],
                'best_for' => ['label' => 'Best For', 'type' => 'string', 'required' => false, 'ai_editable' => true],
                'distance_note' => ['label' => 'Distance Note', 'type' => 'string', 'required' => false, 'ai_editable' => true],
                'check_in_time' => ['label' => 'Check-in Time', 'type' => 'string', 'required' => false, 'ai_editable' => true, 'description' => 'e.g., 14:00'],
                'check_out_time' => ['label' => 'Check-out Time', 'type' => 'string', 'required' => false, 'ai_editable' => true, 'description' => 'e.g., 11:00'],
                'meal_plan' => ['label' => 'Meal Plan', 'type' => 'string', 'required' => false, 'ai_editable' => true],
                'cancellation_policy' => ['label' => 'Cancellation Policy', 'type' => 'string', 'required' => false, 'ai_editable' => true],
                'latitude' => ['label' => 'Latitude', 'type' => 'decimal', 'required' => false, 'ai_editable' => true, 'description' => 'Decimal coordinate (e.g., 7.9570)'],
                'longitude' => ['label' => 'Longitude', 'type' => 'decimal', 'required' => false, 'ai_editable' => true, 'description' => 'Decimal coordinate (e.g., 80.7603)'],
                'short_description' => ['label' => 'Short Description', 'type' => 'longtext', 'required' => false, 'ai_editable' => true],
                'full_description' => ['label' => 'Full Description', 'type' => 'longtext', 'required' => false, 'ai_editable' => true],
                'website_url' => ['label' => 'Website URL', 'type' => 'string', 'required' => false, 'ai_editable' => true],
                'contact_email' => ['label' => 'Contact Email', 'type' => 'string', 'required' => false, 'ai_editable' => true],
                'contact_phone' => ['label' => 'Contact Phone', 'type' => 'string', 'required' => false, 'ai_editable' => true],
                'is_active' => ['label' => 'Is Active', 'type' => 'boolean', 'required' => false, 'ai_editable' => true, 'allowed_values' => ['1', '0', 'true', 'false', 'yes', 'no']]
            ]
        ];
    }

    private static function getPlaceSchema(): array {
        return [
            'table' => 'places',
            'primary_key' => 'id',
            'title' => 'Place (Visit)',
            'description' => 'A tourist attraction, viewpoint, or location to visit.',
            'fields' => [
                'name' => ['label' => 'Place Name', 'type' => 'string', 'required' => true, 'ai_editable' => true],
                'type' => ['label' => 'Place Type', 'type' => 'enum', 'required' => false, 'ai_editable' => true, 'default' => 'visit', 'allowed_values' => ['visit', 'activity', 'viewpoint', 'temple', 'beach', 'wildlife', 'cultural', 'food', 'other']],
                'place_label' => ['label' => 'Place Label', 'type' => 'string', 'required' => false, 'ai_editable' => true],
                'short_description' => ['label' => 'Short Description', 'type' => 'longtext', 'required' => false, 'ai_editable' => true],
                'full_description' => ['label' => 'Full Description', 'type' => 'longtext', 'required' => false, 'ai_editable' => true],
                'latitude' => ['label' => 'Latitude', 'type' => 'decimal', 'required' => false, 'ai_editable' => true],
                'longitude' => ['label' => 'Longitude', 'type' => 'decimal', 'required' => false, 'ai_editable' => true],
                'estimated_duration' => ['label' => 'Estimated Duration', 'type' => 'string', 'required' => false, 'ai_editable' => true, 'description' => 'e.g., 2-3 hours'],
                'highlight_label' => ['label' => 'Highlight Label', 'type' => 'string', 'required' => false, 'ai_editable' => true],
                'is_active' => ['label' => 'Is Active', 'type' => 'boolean', 'required' => false, 'ai_editable' => true, 'allowed_values' => ['1', '0', 'true', 'false', 'yes', 'no']]
            ]
        ];
    }

    private static function getActivitySchema(): array {
        $schema = self::getPlaceSchema();
        $schema['title'] = 'Activity';
        $schema['description'] = 'An experience or activity available at a location (stored as a Place).';
        // Force type to 'activity' as default instruction
        $schema['fields']['type']['default'] = 'activity';
        return $schema;
    }

    private static function getStorySchema(): array {
        return [
            'table' => 'gallery_stories',
            'primary_key' => 'id',
            'title' => 'Gallery Story',
            'description' => 'A rich storytelling article for the Vandila gallery.',
            'fields' => [
                'topic' => ['label' => 'Topic', 'type' => 'string', 'required' => true, 'ai_editable' => true],
                'subtitle' => ['label' => 'Subtitle', 'type' => 'string', 'required' => true, 'ai_editable' => true],
                'description' => ['label' => 'Main Description', 'type' => 'longtext', 'required' => true, 'ai_editable' => true],
                'best_for' => ['label' => 'Best For', 'type' => 'string', 'required' => true, 'ai_editable' => true],
                'category' => ['label' => 'Category', 'type' => 'string', 'required' => false, 'ai_editable' => true],
                'intro_title' => ['label' => 'Intro Title', 'type' => 'string', 'required' => false, 'ai_editable' => true],
                'intro_body' => ['label' => 'Intro Body', 'type' => 'longtext', 'required' => false, 'ai_editable' => true],
                'quote_text' => ['label' => 'Quote Text', 'type' => 'longtext', 'required' => false, 'ai_editable' => true],
                'quote_author' => ['label' => 'Quote Author', 'type' => 'string', 'required' => false, 'ai_editable' => true],
                'content_body' => ['label' => 'Content Body', 'type' => 'longtext', 'required' => true, 'ai_editable' => true, 'description' => 'The main article body. HTML is allowed.'],
                'is_active' => ['label' => 'Is Active', 'type' => 'boolean', 'required' => false, 'ai_editable' => true, 'allowed_values' => ['1', '0', 'true', 'false', 'yes', 'no']]
            ]
        ];
    }
}
