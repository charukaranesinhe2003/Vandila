<?php
shell_exec('git checkout views/gallery.php');
shell_exec('git checkout assets/css/gallery.css');
shell_exec('git checkout assets/css/about.css');
shell_exec('git checkout assets/css/contact.css');
shell_exec('git checkout assets/css/experiences.css');

$gallery = file_get_contents('views/gallery.php');
$gallery = str_replace('<a href="#gallery-grid" class="gallery-gold-btn">Explore the Gallery <i class="fas fa-chevron-right"></i></a>', '', $gallery);
file_put_contents('views/gallery.php', $gallery);

$css_files = [
    'assets/css/about.css' => ".page-about .about-hero-content {\n  position: relative;\n  z-index: 1;\n  text-align: left;\n  padding-top: 18px;\n}",
    'assets/css/gallery.css' => ".page-gallery .gallery-hero-content {\n  position: relative;\n  z-index: 1;\n  text-align: left;\n}",
    'assets/css/contact.css' => ".page-contact .contact-hero-content {\n  position: relative;\n  z-index: 1;\n  text-align: left;\n  padding-top: 18px;\n  padding-bottom: 22px;\n}",
    'assets/css/experiences.css' => ".page-experiences .experience-hero-content {\n  position: relative;\n  z-index: 1;\n  text-align: left;\n}"
];

// About
$about = file_get_contents('assets/css/about.css');
$about = preg_replace('/\.page-about \.about-hero-content\s*\{[^\}]*\}/', $css_files['assets/css/about.css'], $about);
file_put_contents('assets/css/about.css', $about);

// Gallery
$gallery_css = file_get_contents('assets/css/gallery.css');
$gallery_css = preg_replace('/\.page-gallery \.gallery-hero-content\s*\{[^\}]*\}/', $css_files['assets/css/gallery.css'], $gallery_css);
file_put_contents('assets/css/gallery.css', $gallery_css);

// Contact
$contact = file_get_contents('assets/css/contact.css');
$contact = preg_replace('/\.page-contact \.contact-hero-content\s*\{[^\}]*\}/', $css_files['assets/css/contact.css'], $contact);
file_put_contents('assets/css/contact.css', $contact);

// Experiences
$experiences = file_get_contents('assets/css/experiences.css');
$experiences = preg_replace('/\.page-experiences \.experience-hero-content\s*\{[^\}]*\}/', $css_files['assets/css/experiences.css'], $experiences);
file_put_contents('assets/css/experiences.css', $experiences);

echo "Success";
