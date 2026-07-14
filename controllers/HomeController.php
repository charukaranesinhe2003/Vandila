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
        
        // Fetch top 4 popular tours for the featured section
        $featuredTours = $tBLL->getAllTours('', '', '', '', 'Popular', null, 4, 0);

        $galleryBLL = new GalleryBLL(new GalleryDAL($pdo));
        $galleryData = $galleryBLL->getGalleryData('All');
        $storyCollections = array_slice($galleryData['stories'], 0, 3);
        $homeGalleryImages = array_slice($galleryData['images'], 0, 12);

        $experienceBLL = new ExperienceBLL(new ExperienceDAL($pdo));
        $homeExperiences = $experienceBLL->getFeaturedExperiences(5);

        require_once __DIR__ . '/../views/home.php';
    }
}
