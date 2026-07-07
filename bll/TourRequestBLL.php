<?php
class TourRequestBLL {
    private $dal;
    private $fileUploadService;

    public function __construct(TourRequestDAL $dal, FileUploadService $fileUploadService) {
        $this->dal = $dal;
        $this->fileUploadService = $fileUploadService;
    }

    public function processRequest($postData, $files, $clientId) {
        $uploaded_document = null;

        if (isset($files['document']) && $files['document']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = $this->fileUploadService->uploadDocument($files['document'], 'custom_tours');
            if (!$uploadResult['success']) {
                return ['success' => false, 'error' => $uploadResult['error']];
            }
            $uploaded_document = $uploadResult['filename'];
        }

        $destination = trim($postData['destination'] ?? $postData['destination_route'] ?? '');
        $durationDays = (int)($postData['duration_days'] ?? 0);
        $startDate = trim($postData['start_date'] ?? '');
        $endDate = trim($postData['end_date'] ?? '');
        if ($endDate === '' && $startDate !== '' && $durationDays > 1) {
            $endDate = date('Y-m-d', strtotime($startDate . ' +' . ($durationDays - 1) . ' days'));
        }

        if (trim($postData['full_name'] ?? '') === '' || trim($postData['email'] ?? '') === '') {
            return ['success' => false, 'error' => 'Please enter your full name and email address.'];
        }

        if ($destination === '') {
            return ['success' => false, 'error' => 'Please enter your destination or preferred route.'];
        }

        $interests = $this->arrayValue($postData['interests'] ?? $postData['activities'] ?? []);
        $dietary = $this->arrayValue($postData['dietary'] ?? []);
        $purpose = trim($postData['trip_purpose'] ?? $postData['purpose'] ?? '');
        $notes = trim(($postData['allergies'] ?? '') . "\n" . ($postData['accessibility_details'] ?? '') . "\n" . ($postData['special_requests'] ?? ''));

        $messagePayload = [
            'title' => 'Custom Trip Request',
            'fields' => [
                'Request For' => trim($postData['full_name'] ?? ''),
                'Email' => trim($postData['email'] ?? ''),
                'Phone / WhatsApp' => trim(($postData['phone_code'] ?? '') . ' ' . ($postData['phone'] ?? '')),
                'Country' => trim($postData['country'] ?? ''),
                'Destination / Route' => $destination,
                'Tour Category' => trim($postData['tour_category'] ?? ''),
                'Start Date' => $startDate ?: 'Flexible',
                'Duration' => $durationDays ? $durationDays . ' days' : '',
                'Travelers' => max(1, (int)($postData['adults'] ?? 1)) . ' adults, ' . max(0, (int)($postData['children'] ?? 0)) . ' children',
                'Children Ages' => trim($postData['children_ages'] ?? ''),
                'Flights Booked' => trim($postData['flights_booked'] ?? ''),
                'Arrival / Departure' => trim(($postData['arrival_time'] ?? '') . ' / ' . ($postData['departure_time'] ?? ''), ' /'),
                'Budget' => trim($postData['budget_tier'] ?? ''),
                'Pace' => trim($postData['pace'] ?? ''),
                'Interests' => $interests,
                'Dietary' => $dietary,
                'Accessibility' => trim($postData['mobility_restrictions'] ?? ''),
                'Trip Purpose' => $purpose,
            ],
            'notes' => $notes,
        ];

        $data = [
            'client_id' => $clientId,
            'full_name' => trim($postData['full_name'] ?? ''),
            'email' => trim($postData['email'] ?? ''),
            'phone_code' => trim($postData['phone_code'] ?? ''),
            'phone' => trim($postData['phone'] ?? ''),
            'country' => trim($postData['country'] ?? ''),
            'destination' => $destination,
            'route' => trim($postData['route'] ?? ''),
            'tour_category' => trim($postData['tour_category'] ?? ''),
            'start_date' => $startDate ?: null,
            'end_date' => $endDate ?: null,
            'duration_days' => $durationDays,
            'flexible_dates' => !empty($postData['flexible_dates']) ? 1 : 0,
            'adults' => max(1, (int)($postData['adults'] ?? 1)),
            'children' => max(0, (int)($postData['children'] ?? 0)),
            'flights_booked' => trim($postData['flights_booked'] ?? ''),
            'children_ages' => trim($postData['children_ages'] ?? ''),
            'hotel_category' => trim($postData['hotel_category'] ?? ''),
            'room_type' => trim($postData['room_type'] ?? ''),
            'transport_preference' => trim($postData['transport_preference'] ?? ''),
            'meal_plan' => trim($postData['meal_plan'] ?? ''),
            'preferred_language' => trim($postData['preferred_language'] ?? ''),
            'pickup_location' => trim($postData['pickup_location'] ?? ''),
            'arrival_time' => trim($postData['arrival_time'] ?? ''),
            'departure_time' => trim($postData['departure_time'] ?? ''),
            'activities' => json_encode($interests),
            'interests_json' => json_encode($interests),
            'dietary_json' => json_encode($dietary),
            'allergies' => trim($postData['allergies'] ?? ''),
            'budget_min' => $postData['budget_min'] ?? 0,
            'budget_max' => $postData['budget_max'] ?? 0,
            'budget_tier' => trim($postData['budget_tier'] ?? ''),
            'pace' => trim($postData['pace'] ?? ''),
            'mobility_restrictions' => trim($postData['mobility_restrictions'] ?? ''),
            'accessibility_details' => trim($postData['accessibility_details'] ?? ''),
            'trip_purpose' => $purpose,
            'special_requests' => trim($postData['special_requests'] ?? ''),
            'agree_contact' => !empty($postData['agree_contact']) ? 1 : 0,
            'message_summary' => vt_trip_contact_message($messagePayload),
            'uploaded_document' => $uploaded_document
        ];

        $isUpdate = !empty($postData['request_id']);

        if ($isUpdate) {
            if ($this->dal->updateRequest($postData['request_id'], $data)) {
                return ['success' => true, 'message' => 'Your custom tour request has been updated successfully! It is now back under review.'];
            }
        } else {
            $requestId = $this->dal->createRequest($data);
            if ($requestId) {
                $messagePayload['fields']['Request ID'] = '#' . $requestId;
                $messagePayload['message'] = vt_trip_contact_message($messagePayload);
                return [
                    'success' => true,
                    'message' => 'Your custom tour request has been submitted successfully! Our team will review it and send you a budget quote shortly.',
                    'request_id' => $requestId,
                    'contact_payload' => $messagePayload
                ];
            }
        }

        return ['success' => false, 'error' => 'An error occurred while saving your request.'];
    }

    public function getAllRequests() {
        return $this->dal->getAllRequests();
    }

    public function getRequestsByClientId($clientId) {
        return $this->dal->getRequestsByClientId($clientId);
    }

    public function getRequestById($id) {
        return $this->dal->getRequestById($id);
    }

    public function updateRequestStatus($id, $status) {
        if ($this->dal->updateRequestStatus($id, $status)) {
            return ['success' => true, 'message' => 'Status updated successfully.'];
        }
        return ['success' => false, 'error' => 'Failed to update status.'];
    }

    private function arrayValue($value) {
        if (is_array($value)) {
            return array_values(array_filter(array_map('trim', $value), fn($item) => $item !== ''));
        }
        $value = trim((string)$value);
        return $value === '' ? [] : [$value];
    }
}
