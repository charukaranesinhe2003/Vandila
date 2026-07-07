<?php
$body_class = 'page-about';
$page_title = 'About Us - Vandila Tours';
$extra_css = ['assets/css/about.css'];
include_once __DIR__ . '/partials/header.php';
?>

<section class="about-hero" style="background-image: url('assets/images/sigiriya hill.webp');">
    <div class="about-hero-overlay"></div>
    <div class="container about-hero-content">
        <h1>About Us</h1>
        <div class="about-gold-line"></div>
        <p>Vandila Tours is a Sri Lanka based travel company passionate about sharing the beauty, culture and genuine hospitality of our island with the world.</p>
    </div>
</section>

<main>
    <section class="about-story">
        <div class="container about-story-grid">
        <div class="about-story-copy">
            <span class="about-eyebrow">Our Story</span>
            <h2>Sharing Sri Lanka With the World</h2>
            <div class="about-small-line"></div>
            <p>Founded with a deep love for our island, Vandila Tours was born from the belief that travel is more than just visiting places. It is about creating meaningful connections.</p>
            <p>We design authentic travel experiences that go beyond the ordinary, helping our guests discover Sri Lanka through local stories, traditions and warm smiles.</p>
            <a href="tours.php" class="about-gold-btn">Discover Our Tours <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="about-story-image">
        <img src="assets/images/srilanka.jpg" alt="Sri Lanka heritage">
        </div>
        </div>
    </section>

    <section class="about-mission">
        <div class="container">
        <div class="about-centered-heading">
            <h2>Our Mission</h2>
            <div class="about-small-line"></div>
            <p>To deliver unforgettable travel experiences while supporting local communities and preserving Sri Lanka's natural and cultural heritage.</p>
        </div>
        <div class="about-mission-grid">
            <article><span class="mission-icon"><i class="far fa-heart"></i></span><h3>Authentic Experiences</h3><p>Real journeys that connect you with local culture.</p></article>
            <article><span class="mission-icon"><i class="fas fa-users"></i></span><h3>Guest Satisfaction</h3><p>We go the extra mile to make every journey special.</p></article>
            <article><span class="mission-icon"><i class="fas fa-leaf"></i></span><h3>Responsible Travel</h3><p>We care for the environment and sustainable tourism.</p></article>
            <article><span class="mission-icon"><i class="far fa-handshake"></i></span><h3>Local Partnership</h3><p>We work closely with communities to create positive impact.</p></article>
        </div>
        </div>
    </section>

    <section class="about-why">
        <div class="container about-why-grid">
        <div class="about-collage">
            <img class="collage-large" src="assets/images/1about.jpg" alt="Local guide">
            <img class="collage-small top" src="assets/images/dashboard-hero-new.png" alt="Wild Sri Lanka">
            <img class="collage-small bottom" src="assets/images/summary-train.jpg" alt="Scenic train">
        </div>
        <div class="about-why-copy">
            <span class="about-eyebrow">Why Travel With Us</span>
            <h2>More Than a Trip, It's a Memory for Life</h2>
            <div class="about-small-line"></div>
            <ul>
                <li><i class="fas fa-check"></i>Expert local team with in-depth destination knowledge</li>
                <li><i class="fas fa-check"></i>Handpicked tours crafted with care and passion</li>
                <li><i class="fas fa-check"></i>Comfortable transport and quality accommodation</li>
                <li><i class="fas fa-check"></i>24/7 support throughout your journey</li>
                <li><i class="fas fa-check"></i>Flexible itineraries tailored to your interests</li>
            </ul>
        </div>
        </div>
    </section>
</main>

<section class="about-cta">
    <div class="container">
        <h2>Let's Create Your Sri Lanka Story</h2>
    </div>
</section>

<?php include_once __DIR__ . '/partials/footer.php'; ?>
