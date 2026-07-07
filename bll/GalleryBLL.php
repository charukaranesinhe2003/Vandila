<?php
class GalleryBLL {
    private $dal;

    public function __construct($dal) {
        $this->dal = $dal;
    }

    public function getGalleryData(?string $category = null): array {
        $images = $this->dal->getImages($category);
        return [
            'images' => $images,
            'columns' => $this->balanceImagesIntoColumns($images, 4),
            'categories' => $this->dal->getCategories(),
            'stories' => $this->dal->getStories(),
        ];
    }

    public function getStoryPage(string $slug): ?array {
        $story = $this->dal->getStoryBySlug($slug);
        if (!$story) {
            return null;
        }

        $images = $this->dal->getImagesByStoryId((int)$story['id']);
        return [
            'story' => $story,
            'images' => $images,
            'columns' => $this->balanceImagesIntoColumns($images, 3),
            'tours' => $this->dal->getToursByStoryId((int)$story['id']),
        ];
    }

    private function balanceImagesIntoColumns(array $images, int $columnCount): array {
        $columns = array_fill(0, $columnCount, []);
        $heights = array_fill(0, $columnCount, 0.0);

        foreach ($images as $image) {
            $ratio = max(0.45, min(2.2, (float)($image['aspect_ratio'] ?? 1)));
            $estimatedHeight = 1 / $ratio;
            $target = array_search(min($heights), $heights, true);
            if ($target === false) {
                $target = 0;
            }
            $columns[$target][] = $image;
            $heights[$target] += $estimatedHeight;
        }

        return $columns;
    }
}
