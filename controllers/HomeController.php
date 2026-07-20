<?php
class HomeController {
    public function handleHome() {
        require_once __DIR__ . '/../dal/DestinationDAL.php';
        require_once __DIR__ . '/../dal/TourDAL.php';
        require_once __DIR__ . '/../dal/GalleryDAL.php';
        require_once __DIR__ . '/../dal/ExperienceDAL.php';
        require_once __DIR__ . '/../bll/TourBLL.php';
        require_once __DIR__ . '/../bll/GalleryBLL.php';
        require_once __DIR__ . '/../bll/ExperienceBLL.php';
        global $pdo;

        $destDAL = new DestinationDAL($pdo);
        $destRows = $destDAL->getAllDestinations();
        $destinationOptions = [];
        foreach ($destRows as $row) {
            $name = trim((string)($row['name'] ?? ''));
            if ($name !== '') {
                $destinationOptions[] = $name;
            }
        }
        $destinationOptions = array_values(array_unique($destinationOptions));
        sort($destinationOptions, SORT_NATURAL | SORT_FLAG_CASE);

        $tDAL = new TourDAL($pdo);
        $tBLL = new TourBLL($tDAL);

        $tourTypes = $tBLL->getAllTourCategories();

        // Load the complete public collection, with popular tours ordered first.
        $featuredTours = $tBLL->getAllTours('', '', '', '', 'Popular', null, 0, 0);

        $galleryBLL = new GalleryBLL(new GalleryDAL($pdo));
        $galleryData = $galleryBLL->getGalleryData('All');
        $storyCollections = $galleryData['stories'];

        // Use the same approved/featured database collection and ordering as the
        // Experiences page. Photos come from client_experience_photos through
        // ExperienceDAL; no home-only stories or image substitutions are used.
        $experienceBLL = new ExperienceBLL(new ExperienceDAL($pdo));
        $homeExperienceCount = $experienceBLL->countExperiences();
        $homeExperiences = $homeExperienceCount > 0
            ? $experienceBLL->getExperiences($homeExperienceCount, 0)
            : [];

        require_once __DIR__ . '/../views/home.php';
    }
}
