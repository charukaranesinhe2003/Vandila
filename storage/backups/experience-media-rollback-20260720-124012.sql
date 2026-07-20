-- Vandila experience media rollback
START TRANSACTION;
DELETE FROM `client_experience_photos` WHERE `experience_id`=1 AND `photo_path`='assets/images/stories/story-sigiriya.webp';
UPDATE `client_experiences` SET `photo_path`=NULL WHERE `id`=1;
DELETE FROM `client_experience_photos` WHERE `experience_id`=2 AND `photo_path`='assets/images/stories/story-yala-wildlife.webp';
UPDATE `client_experiences` SET `photo_path`=NULL WHERE `id`=2;
DELETE FROM `client_experience_photos` WHERE `experience_id`=3 AND `photo_path`='assets/images/stories/story-ella-tea.webp';
UPDATE `client_experiences` SET `photo_path`=NULL WHERE `id`=3;
DELETE FROM `client_experience_photos` WHERE `experience_id`=4 AND `photo_path`='assets/images/stories/story-anuradhapura.webp';
UPDATE `client_experiences` SET `photo_path`=NULL WHERE `id`=4;
COMMIT;
