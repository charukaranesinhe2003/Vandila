<?php
class ExperienceBLL {
    private $dal;

    public function __construct($dal) {
        $this->dal = $dal;
    }

    public function submitExperience(array $data, ?array $files = null): array {
        $required = ['full_name', 'email', 'country', 'destination', 'rating', 'title', 'story'];
        foreach ($required as $field) {
            if (trim((string)($data[$field] ?? '')) === '') {
                return ['success' => false, 'error' => 'Please fill all required fields.'];
            }
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'error' => 'Please enter a valid email address.'];
        }

        $rating = (int)($data['rating'] ?? 0);
        if ($rating < 1 || $rating > 5) {
            return ['success' => false, 'error' => 'Please select a rating from 1 to 5.'];
        }

        $payload = [
            'full_name' => trim((string)$data['full_name']),
            'email' => trim((string)$data['email']),
            'country' => trim((string)$data['country']),
            'destination' => trim((string)$data['destination']),
            'trip_date' => trim((string)($data['trip_date'] ?? '')),
            'rating' => $rating,
            'title' => trim((string)$data['title']),
            'story' => trim((string)$data['story']),
            'trip_type' => trim((string)($data['trip_type'] ?? 'Solo Trip')),
            'photo_path' => null,
        ];

        $photoPaths = [];
        if ($files && isset($files['error']) && $files['error'] !== UPLOAD_ERR_NO_FILE) {
            require_once __DIR__ . '/../services/FileUploadService.php';
            $upload = (new FileUploadService())->uploadPublicImages($files, 'experiences');
            if (empty($upload['success'])) {
                return ['success' => false, 'error' => $upload['error'] ?? 'Failed to upload photo.'];
            }
            $photoPaths = $upload['paths'] ?? [];
            $payload['photo_path'] = $photoPaths[0] ?? null;
        }

        $approvalRequired = $this->dal->isApprovalRequired();
        $payload['status'] = $approvalRequired ? 'PENDING' : 'APPROVED';

        $experienceId = $this->dal->createExperience($payload);
        if ($experienceId) {
            $this->dal->addExperiencePhotos((int)$experienceId, $photoPaths);
            return ['success' => true, 'requires_approval' => $approvalRequired];
        }

        return ['success' => false, 'error' => 'Failed to submit your experience. Please try again.'];
    }

    public function getExperiences(int $limit = 18, int $offset = 0): array {
        return $this->dal->getApprovedExperiences($limit, $offset);
    }

    public function getApprovedExperiencesCount(): int {
        return $this->dal->getApprovedExperiencesCount();
    }
}
