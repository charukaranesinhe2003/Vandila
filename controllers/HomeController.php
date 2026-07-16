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

        $experienceBLL = new ExperienceBLL(new ExperienceDAL($pdo));

        // Always use all 10 local story images on the home testimonials carousel
        $storyImageList = [
            'assets/images/stories/story-sigiriya.webp',
            'assets/images/stories/story-market.webp',
            'assets/images/stories/story-ella-tea.webp',
            'assets/images/stories/story-yala-wildlife.webp',
            'assets/images/stories/story-mirissa-beach.webp',
            'assets/images/stories/story-anuradhapura.webp',
            'assets/images/stories/story-family.webp',
            'assets/images/stories/story-train.webp',
            'assets/images/stories/story-waterfall.webp',
            'assets/images/stories/story-viewpoint.webp',
        ];

        $fallbackStories = [
            [
                'id' => 'fallback-1',
                'title' => 'Sunrise at Sigiriya — A Moment to Never Forget',
                'full_name' => 'Sophie Trip',
                'country' => 'United Kingdom',
                'destination' => 'Sigiriya',
                'trip_type' => 'Solo Trip',
                'trip_date' => '2026-05-12',
                'rating' => 5,
                'highlight' => 'The climb before sunrise was magical. The view made every step worth it.',
                'story' => 'The climb before sunrise was magical. Watching the rock fortress emerge from the mist made every step worth it. Our guide timed everything perfectly.',
            ],
            [
                'id' => 'fallback-2',
                'title' => 'A Colorful Morning at the Local Market',
                'full_name' => 'Sean Midality',
                'country' => 'Germany',
                'destination' => 'Local Market',
                'trip_type' => 'Food Trip',
                'trip_date' => '2026-05-03',
                'rating' => 5,
                'highlight' => 'A morning with local flavors, smiles, spices, and stories that made Sri Lanka feel like home.',
                'story' => 'A morning with local flavors, smiles, spices, and stories that made Sri Lanka feel like home. We tasted fruits we had never seen and met the friendliest vendors.',
            ],
            [
                'id' => 'fallback-3',
                'title' => 'Tea Hills & Misty Mornings in Ella',
                'full_name' => 'Amelia Chen',
                'country' => 'Singapore',
                'destination' => 'Ella',
                'trip_type' => 'Couple Holiday',
                'trip_date' => '2026-03-18',
                'rating' => 5,
                'highlight' => 'Walking through the tea estates felt like stepping into a postcard.',
                'story' => 'Walking through the tea estates felt like stepping into a postcard. The train ride, Little Adam’s Peak, and quiet evenings made this trip unforgettable.',
            ],
            [
                'id' => 'fallback-4',
                'title' => 'Wildlife Magic on a Yala Safari',
                'full_name' => 'Daniel Brooks',
                'country' => 'Australia',
                'destination' => 'Yala',
                'trip_type' => 'Wildlife Trip',
                'trip_date' => '2026-02-08',
                'rating' => 5,
                'highlight' => 'We spotted elephants, peacocks, and even a leopard before noon.',
                'story' => 'We spotted elephants, peacocks, and even a leopard before noon. The safari was well planned and our tracker knew exactly where to look.',
            ],
            [
                'id' => 'fallback-5',
                'title' => 'Golden Beaches & Slow Days in Mirissa',
                'full_name' => 'Laura Mendes',
                'country' => 'Portugal',
                'destination' => 'Mirissa',
                'trip_type' => 'Friends Trip',
                'trip_date' => '2026-01-22',
                'rating' => 5,
                'highlight' => 'Whale watching at dawn and sunset cocktails by the shore — perfect balance.',
                'story' => 'Whale watching at dawn and sunset cocktails by the shore — perfect balance. Vandila arranged everything smoothly from transfers to boat tickets.',
            ],
            [
                'id' => 'fallback-6',
                'title' => 'Sacred Cities & Ancient Wonders',
                'full_name' => 'Hiro Tanaka',
                'country' => 'Japan',
                'destination' => 'Anuradhapura',
                'trip_type' => 'Cultural Trip',
                'trip_date' => '2025-12-14',
                'rating' => 5,
                'highlight' => 'The temples, history, and calm atmosphere left a lasting impression.',
                'story' => 'The temples, history, and calm atmosphere left a lasting impression. Our local guide shared stories that brought every ruin to life.',
            ],
            [
                'id' => 'fallback-7',
                'title' => 'Family Fun Across the Island',
                'full_name' => 'The Patel Family',
                'country' => 'India',
                'destination' => 'Sri Lanka',
                'trip_type' => 'Family Trip',
                'trip_date' => '2026-04-02',
                'rating' => 5,
                'highlight' => 'Kid-friendly stays, flexible pacing, and memorable experiences for everyone.',
                'story' => 'Kid-friendly stays, flexible pacing, and memorable experiences for everyone. From beaches to cultural sites, the itinerary was thoughtfully balanced.',
            ],
            [
                'id' => 'fallback-8',
                'title' => 'Scenic Rails Through the Highlands',
                'full_name' => 'Emma Johansson',
                'country' => 'Sweden',
                'destination' => 'Nuwara Eliya',
                'trip_type' => 'Couple Holiday',
                'trip_date' => '2026-02-27',
                'rating' => 5,
                'highlight' => 'The train journey was the highlight — green hills, waterfalls, and pure calm.',
                'story' => 'The train journey was the highlight — green hills, waterfalls, and pure calm. Everything from seat booking to hotel pickup was handled with care.',
            ],
            [
                'id' => 'fallback-9',
                'title' => 'Hidden Waterfalls & Jungle Trails',
                'full_name' => 'Olivia Martin',
                'country' => 'France',
                'destination' => 'Knuckles',
                'trip_type' => 'Adventure Trip',
                'trip_date' => '2026-03-05',
                'rating' => 5,
                'highlight' => 'Cool mist, green trails, and the sound of falling water — pure escape.',
                'story' => 'Cool mist, green trails, and the sound of falling water — pure escape. Every stop felt carefully chosen and beautifully paced.',
            ],
            [
                'id' => 'fallback-10',
                'title' => 'Island Viewpoints Worth Every Climb',
                'full_name' => 'Noah Williams',
                'country' => 'Canada',
                'destination' => 'South Coast',
                'trip_type' => 'Solo Trip',
                'trip_date' => '2026-04-19',
                'rating' => 5,
                'highlight' => 'Standing above the coastline felt like the whole island opened up in front of me.',
                'story' => 'Standing above the coastline felt like the whole island opened up in front of me. A perfect final memory from our Vandila journey.',
            ],
        ];

        // Prefer DB stories, then fill up to 10 with curated fallbacks
        $homeExperiences = $experienceBLL->getFeaturedExperiences(10);
        if (count($homeExperiences) < 10) {
            $extraStories = $experienceBLL->getExperiences(20, 0);
            $seenIds = [];
            foreach ($homeExperiences as $story) {
                $seenIds[(int)($story['id'] ?? 0)] = true;
            }
            foreach ($extraStories as $story) {
                $id = (int)($story['id'] ?? 0);
                if ($id && isset($seenIds[$id])) {
                    continue;
                }
                $homeExperiences[] = $story;
                if ($id) {
                    $seenIds[$id] = true;
                }
                if (count($homeExperiences) >= 10) {
                    break;
                }
            }
        }

        $existingTitles = [];
        foreach ($homeExperiences as $story) {
            $existingTitles[strtolower(trim((string)($story['title'] ?? '')))] = true;
        }
        foreach ($fallbackStories as $story) {
            if (count($homeExperiences) >= 10) {
                break;
            }
            $titleKey = strtolower(trim((string)$story['title']));
            if (isset($existingTitles[$titleKey])) {
                continue;
            }
            $homeExperiences[] = $story;
            $existingTitles[$titleKey] = true;
        }

        // Keep exactly 10 slides and map one unique local image to each
        $homeExperiences = array_slice(array_values($homeExperiences), 0, 10);
        while (count($homeExperiences) < 10 && count($homeExperiences) < count($fallbackStories)) {
            $homeExperiences[] = $fallbackStories[count($homeExperiences)];
        }

        foreach ($homeExperiences as $index => &$story) {
            $imagePath = $storyImageList[$index % count($storyImageList)];
            $story['photos'] = [$imagePath];
            $story['photo_path'] = $imagePath;
        }
        unset($story);

        require_once __DIR__ . '/../views/home.php';
    }
}
