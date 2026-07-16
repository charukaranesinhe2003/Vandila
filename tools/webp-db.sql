UPDATE gallery_images SET image_path = REPLACE(REPLACE(REPLACE(image_path, '.jpg', '.webp'), '.jpeg', '.webp'), '.png', '.webp') WHERE image_path REGEXP '\\.(jpg|jpeg|png)$' AND image_path NOT REGEXP '(logo|favicon|apple-touch)';
UPDATE client_experiences SET photo_path = REPLACE(REPLACE(REPLACE(photo_path, '.jpg', '.webp'), '.jpeg', '.webp'), '.png', '.webp') WHERE photo_path REGEXP '\\.(jpg|jpeg|png)$';
UPDATE client_experience_photos SET photo_path = REPLACE(REPLACE(REPLACE(photo_path, '.jpg', '.webp'), '.jpeg', '.webp'), '.png', '.webp') WHERE photo_path REGEXP '\\.(jpg|jpeg|png)$';
UPDATE tours SET cover_image = REPLACE(REPLACE(REPLACE(cover_image, '.jpg', '.webp'), '.jpeg', '.webp'), '.png', '.webp') WHERE cover_image REGEXP '\\.(jpg|jpeg|png)$';
UPDATE destinations SET image = REPLACE(REPLACE(REPLACE(image, '.jpg', '.webp'), '.jpeg', '.webp'), '.png', '.webp') WHERE image REGEXP '\\.(jpg|jpeg|png)$';
UPDATE stories SET cover_image = REPLACE(REPLACE(REPLACE(cover_image, '.jpg', '.webp'), '.jpeg', '.webp'), '.png', '.webp') WHERE cover_image REGEXP '\\.(jpg|jpeg|png)$';
