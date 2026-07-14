<?php
class PlaceDAL {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAllPlaces() {
        $sql = "SELECT p.*, d.name as destination_name 
                FROM places p 
                LEFT JOIN destinations d ON p.destination_id = d.id 
                ORDER BY p.name ASC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getPlaceById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM places WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function createPlace($data) {
        $sql = "INSERT INTO places (
                    name, type, place_label, destination_id, short_description, full_description, 
                    latitude, longitude, estimated_duration, highlight_label, main_image, gallery_images, activities, is_active
                ) VALUES (
                    :name, :type, :place_label, :destination_id, :short_description, :full_description,
                    :latitude, :longitude, :estimated_duration, :highlight_label, :main_image, :gallery_images, :activities, :is_active
                )";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'name'               => $data['name'],
            'type'               => $data['type'],
            'place_label'        => $data['place_label'] ?? null,
            'destination_id'     => !empty($data['destination_id']) ? $data['destination_id'] : null,
            'short_description'  => $data['short_description'],
            'full_description'   => $data['full_description'],
            'latitude'           => !empty($data['latitude']) ? $data['latitude'] : null,
            'longitude'          => !empty($data['longitude']) ? $data['longitude'] : null,
            'estimated_duration' => $data['estimated_duration'] ?? null,
            'highlight_label'    => $data['highlight_label'] ?? null,
            'main_image'         => $data['main_image'],
            'gallery_images'     => $data['gallery_images'] ?? '[]',
            'activities'         => $data['activities'] ?? '[]',
            'is_active'          => isset($data['is_active']) ? (int)$data['is_active'] : 1
        ]);
    }

    public function updatePlace($id, $data) {
        $sql = "UPDATE places SET 
                    name = :name,
                    type = :type,
                    place_label = :place_label,
                    destination_id = :destination_id,
                    short_description = :short_description,
                    full_description = :full_description,
                    latitude = :latitude,
                    longitude = :longitude,
                    estimated_duration = :estimated_duration,
                    highlight_label = :highlight_label,
                    main_image = :main_image,
                    gallery_images = :gallery_images,
                    activities = :activities,
                    is_active = :is_active
                WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'id'                 => $id,
            'name'               => $data['name'],
            'type'               => $data['type'],
            'place_label'        => $data['place_label'] ?? null,
            'destination_id'     => !empty($data['destination_id']) ? $data['destination_id'] : null,
            'short_description'  => $data['short_description'],
            'full_description'   => $data['full_description'],
            'latitude'           => !empty($data['latitude']) ? $data['latitude'] : null,
            'longitude'          => !empty($data['longitude']) ? $data['longitude'] : null,
            'estimated_duration' => $data['estimated_duration'] ?? null,
            'highlight_label'    => $data['highlight_label'] ?? null,
            'main_image'         => $data['main_image'],
            'gallery_images'     => $data['gallery_images'] ?? '[]',
            'activities'         => $data['activities'] ?? '[]',
            'is_active'          => isset($data['is_active']) ? (int)$data['is_active'] : 1
        ]);
    }

    public function deletePlace($id) {
        $stmt = $this->pdo->prepare("DELETE FROM places WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
