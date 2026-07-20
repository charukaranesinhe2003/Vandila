<?php

class DestinationBLL {
    private $dal;

    public function __construct($dal) {
        $this->dal = $dal;
    }

    public function getAllDestinations() {
        $destinations = $this->dal->getAllDestinations();
        foreach ($destinations as &$destination) {
            $destination['photos'] = $this->dal->getPhotosByDestinationId((int)$destination['id']);
        }
        unset($destination);
        return $destinations;
    }

    public function getDestinationPageData(array $filters = []): array {
        $destinations = $this->dal->getDisplayDestinations($filters);
        return [
            'destinations' => $destinations,
            'categories' => $this->dal->getCategories(),
            'regions' => $this->dal->getRegions(),
            'spotlight' => $this->pickSpotlight($destinations),
            'experienceCards' => $this->buildExperienceCards(),
        ];
    }

    public function getDestinationDetail(string $slug): ?array {
        $slug = trim($slug);
        if ($slug === '') {
            return null;
        }

        $destination = $this->dal->getDestinationBySlug($slug);
        if (!$destination) {
            return null;
        }

        return [
            'destination' => $destination,
            'photos' => $this->dal->getPhotosByDestinationId((int)$destination['id']),
            'tours' => $this->dal->getToursByDestinationId((int)$destination['id']),
        ];
    }

    private function pickSpotlight(array $destinations): ?array {
        foreach ($destinations as $destination) {
            if (!empty($destination['is_featured'])) {
                return $destination;
            }
        }
        return $destinations[0] ?? null;
    }

    private function buildExperienceCards(): array {
        return [
            ['icon' => 'fa-umbrella-beach', 'title' => 'Beach Escapes', 'text' => 'Sun, sea & serenity'],
            ['icon' => 'fa-landmark', 'title' => 'Heritage Cities', 'text' => 'History & culture'],
            ['icon' => 'fa-paw', 'title' => 'Wildlife Adventures', 'text' => 'Safari & nature'],
            ['icon' => 'fa-seedling', 'title' => 'Tea Country', 'text' => 'Scenic highlands'],
            ['icon' => 'fa-heart', 'title' => 'Romantic Getaways', 'text' => 'Love & togetherness'],
            ['icon' => 'fa-people-group', 'title' => 'Family Trips', 'text' => 'Fun for everyone'],
        ];
    }

    public function countDestinations() {
        return $this->dal->countDestinations();
    }

    public function getDestinationsPaginated($limit, $offset) {
        $limit = max(1, (int) $limit);
        $offset = max(0, (int) $offset);
        return $this->dal->getDestinationsPaginated($limit, $offset);
    }

    public function getDestinationById($id) {
        if (!$id || !is_numeric($id)) {
            return null;
        }
        $destination = $this->dal->getDestinationById($id);
        if ($destination) {
            $destination['photos'] = $this->dal->getPhotosByDestinationId((int)$id);
        }
        return $destination;
    }
    
    public function getDestinationByName($name) {
        if (empty($name)) {
            return null;
        }
        return $this->dal->getDestinationByName($name);
    }

    public function createDestination($data) {
        if (empty($data['name'])) {
            return ['success' => false, 'error' => 'Destination name is required.'];
        }
        
        // Ensure selected_tours is an array if provided as a string somehow
        if (isset($data['selected_tours']) && !is_array($data['selected_tours'])) {
            $data['selected_tours'] = [$data['selected_tours']];
        }

        try {
            $id = $this->dal->createDestination($data);
            if (array_key_exists('photo_paths', $data)) {
                $this->dal->syncPhotoPaths((int)$id, $data['photo_paths'], $data['name']);
            }
            return ['success' => true, 'id' => $id];
        } catch (Exception $e) {
            return ['success' => false, 'error' => 'Database error: ' . $e->getMessage()];
        }
    }

    public function updateDestination($id, $data) {
        if (!$id || !is_numeric($id)) {
            return ['success' => false, 'error' => 'Invalid destination ID.'];
        }
        if (empty($data['name'])) {
            return ['success' => false, 'error' => 'Destination name is required.'];
        }
        
        if (isset($data['selected_tours']) && !is_array($data['selected_tours'])) {
            $data['selected_tours'] = [$data['selected_tours']];
        }

        try {
            $this->dal->updateDestination($id, $data);
            if (array_key_exists('photo_paths', $data)) {
                $this->dal->syncPhotoPaths((int)$id, $data['photo_paths'], $data['name']);
            }
            return ['success' => true];
        } catch (Exception $e) {
            return ['success' => false, 'error' => 'Database error: ' . $e->getMessage()];
        }
    }

    public function deleteDestination($id) {
        if (!$id || !is_numeric($id)) {
            return ['success' => false, 'error' => 'Invalid destination ID.'];
        }
        try {
            $this->dal->deleteDestination($id);
            return ['success' => true];
        } catch (Exception $e) {
            return ['success' => false, 'error' => 'Database error: ' . $e->getMessage()];
        }
    }
}
