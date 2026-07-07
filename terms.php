<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms & Conditions - J Tours</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Outfit', sans-serif;
        }
        
        /* Hero Section */
        .terms-hero {
            position: relative;
            background: url('assets/images/hero-bg.jpg') center/cover no-repeat;
            padding: 120px 0;
            text-align: center;
            color: white;
            overflow: hidden;
        }
        .terms-hero::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: linear-gradient(135deg, rgba(11, 37, 89, 0.85) 0%, rgba(29, 78, 216, 0.7) 100%);
            pointer-events: none;
        }
        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 800px;
            margin: 0 auto;
        }
        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 20px;
            letter-spacing: -1px;
            text-shadow: 0 4px 20px rgba(0,0,0,0.3);
            color: white !important;
        }
        .hero-subtitle {
            font-size: 1.2rem;
            color: #e2e8f0;
            font-weight: 300;
            line-height: 1.6;
        }

        /* Layout Structure */
        .terms-layout {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 40px;
            padding: 60px 0;
            max-width: 1200px;
            margin: 0 auto;
            align-items: start;
        }

        /* Sticky Sidebar TOC */
        .toc-sidebar {
            background: white;
            border-radius: 16px;
            padding: 30px 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.03);
            position: sticky;
            top: 100px;
            border: 1px solid rgba(0,0,0,0.05);
        }
        .toc-sidebar h3 {
            font-size: 1.1rem;
            color: #0b2559;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #f1f5f9;
        }
        .toc-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .toc-list li {
            margin-bottom: 10px;
        }
        .toc-list a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #64748b;
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 500;
            padding: 10px 15px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .toc-list a:hover {
            background: #f8fafc;
            color: #1d4ed8;
            transform: translateX(5px);
        }
        .toc-list a.active {
            background: #eff6ff;
            color: #1d4ed8;
            font-weight: 600;
        }

        /* Content Area */
        .terms-main {
            background: white;
            border-radius: 16px;
            padding: 50px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.03);
            border: 1px solid rgba(0,0,0,0.05);
        }
        
        .terms-section {
            margin-bottom: 50px;
            scroll-margin-top: 120px;
        }
        .terms-section:last-child {
            margin-bottom: 0;
        }
        
        .section-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid #f1f5f9;
        }
        .section-icon {
            width: 45px;
            height: 45px;
            background: #eff6ff;
            color: #1d4ed8;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }
        .terms-section h2 {
            font-size: 1.6rem;
            color: #0b2559;
            margin: 0;
            font-weight: 700;
        }
        
        .terms-section p {
            font-size: 1.05rem;
            color: #475569;
            line-height: 1.8;
            margin-bottom: 20px;
        }
        
        .terms-section ul {
            list-style: none;
            padding: 0;
            margin: 0 0 20px 0;
        }
        .terms-section ul li {
            position: relative;
            padding-left: 30px;
            margin-bottom: 15px;
            color: #475569;
            font-size: 1.05rem;
            line-height: 1.6;
        }
        .terms-section ul li::before {
            content: '\f00c';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            left: 0;
            top: 2px;
            color: #10b981;
            font-size: 0.9rem;
        }

        .update-notice {
            background: #f8fafc;
            border-radius: 12px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            margin-top: 50px;
            border-left: 4px solid #1d4ed8;
        }
        .update-notice i {
            color: #1d4ed8;
            font-size: 1.5rem;
        }
        .update-notice p {
            margin: 0;
            color: #64748b;
            font-size: 0.95rem;
            font-weight: 500;
        }

        @media (max-width: 992px) {
            .terms-layout {
                grid-template-columns: 1fr;
                padding: 40px 20px;
            }
            .toc-sidebar {
                position: static;
                margin-bottom: 30px;
            }
            .terms-main {
                padding: 30px;
            }
            .hero-title {
                font-size: 2.5rem;
            }
        }
    </style>
</head>
<body>

    <?php include __DIR__ . '/views/partials/header.php'; ?>

    <!-- Hero Section -->
    <section class="terms-hero">
        <div class="hero-content container">
            <h1 class="hero-title">Terms & Conditions</h1>
            <p class="hero-subtitle">Please read these terms carefully before booking your dream adventure with J Tours. Transparency and trust are at the heart of what we do.</p>
        </div>
    </section>

    <!-- Main Content -->
    <div class="terms-layout">
        
        <!-- Sidebar Navigation -->
        <aside class="toc-sidebar">
            <h3>Table of Contents</h3>
            <ul class="toc-list">
                <li><a href="#intro" class="active"><i class="fas fa-handshake"></i> Introduction</a></li>
                <li><a href="#booking"><i class="fas fa-calendar-check"></i> Booking & Payment</a></li>
                <li><a href="#cancellations"><i class="fas fa-undo-alt"></i> Cancellations</a></li>
                <li><a href="#itinerary"><i class="fas fa-map-marked-alt"></i> Itinerary Changes</a></li>
                <li><a href="#liability"><i class="fas fa-shield-alt"></i> Liability</a></li>
                <li><a href="#contact"><i class="fas fa-headset"></i> Contact Us</a></li>
            </ul>
        </aside>

        <!-- Terms Details -->
        <main class="terms-main">
            
            <section id="intro" class="terms-section">
                <div class="section-header">
                    <div class="section-icon"><i class="fas fa-handshake"></i></div>
                    <h2>1. Introduction</h2>
                </div>
                <p>Welcome to J Tours! We are thrilled to be your travel partner. These Terms and Conditions govern your use of our website, services, and all bookings made through J Tours (Pvt) Ltd. By confirming a booking with us, you acknowledge that you have read, understood, and agreed to be bound by these terms.</p>
                <p>If you are booking on behalf of a group, it is your responsibility to ensure all members of your party are aware of and agree to these Terms and Conditions.</p>
            </section>

            <section id="booking" class="terms-section">
                <div class="section-header">
                    <div class="section-icon"><i class="fas fa-calendar-check"></i></div>
                    <h2>2. Booking & Payment</h2>
                </div>
                <p>To secure your adventure with us, a confirmed booking requires an initial deposit. The remaining balance must be settled before your journey begins.</p>
                <ul>
                    <li>A non-refundable deposit of 30% is required at the time of booking to secure accommodations and transport.</li>
                    <li>The full remaining balance must be paid no later than 30 days prior to your scheduled departure date.</li>
                    <li>Bookings made within 30 days of departure require full payment at the time of booking.</li>
                    <li>We proudly accept Visa, Mastercard, American Express, and direct bank transfers.</li>
                </ul>
            </section>

            <section id="cancellations" class="terms-section">
                <div class="section-header">
                    <div class="section-icon"><i class="fas fa-undo-alt"></i></div>
                    <h2>3. Cancellations & Refunds</h2>
                </div>
                <p>We understand that plans can change. If you must cancel your booking, please notify us in writing as soon as possible. Our refund policy is structured as follows:</p>
                <ul>
                    <li><strong>More than 60 days before departure:</strong> Full refund minus a $50 administration fee and any non-refundable third-party costs (e.g., flight tickets, specific hotel deposits).</li>
                    <li><strong>30 to 60 days before departure:</strong> 50% refund of the total tour cost.</li>
                    <li><strong>Less than 30 days before departure:</strong> No refund will be issued, as we are unable to recover costs from our partners on such short notice.</li>
                </ul>
                <p>We highly recommend purchasing comprehensive travel insurance that covers trip cancellations to protect your investment.</p>
            </section>

            <section id="itinerary" class="terms-section">
                <div class="section-header">
                    <div class="section-icon"><i class="fas fa-map-marked-alt"></i></div>
                    <h2>4. Itinerary Changes</h2>
                </div>
                <p>Travel is an adventure, and sometimes unexpected factors like extreme weather, political unrest, or safety concerns arise. J Tours reserves the right to make necessary modifications to published itineraries.</p>
                <p>If a significant change must be made before your departure, we will notify you immediately. If changes occur during the tour, our expert guides will ensure you are provided with alternative arrangements of an equal or superior standard, guaranteeing your experience remains exceptional.</p>
            </section>

            <section id="liability" class="terms-section">
                <div class="section-header">
                    <div class="section-icon"><i class="fas fa-shield-alt"></i></div>
                    <h2>5. Liability & Responsibility</h2>
                </div>
                <p>J Tours acts as a booking agent for various third-party providers including hotels, transport companies, and activity operators. While we meticulously vet our partners for quality and safety, we cannot be held directly liable for:</p>
                <ul>
                    <li>Any personal injury, illness, or death occurring during the tour.</li>
                    <li>Loss, damage, or theft of personal belongings or luggage.</li>
                    <li>Delays, missed connections, or expenses incurred due to acts of God, strikes, or transportation failures.</li>
                </ul>
                <p>By traveling with us, you accept the inherent risks associated with travel and agree to hold J Tours harmless against claims arising from events outside our direct control.</p>
            </section>

            <section id="contact" class="terms-section">
                <div class="section-header">
                    <div class="section-icon"><i class="fas fa-headset"></i></div>
                    <h2>6. Contact Us</h2>
                </div>
                <p>Our support team is always here to help clarify any part of these terms. Please don't hesitate to reach out if you need assistance!</p>
                <ul>
                    <li><strong>Email:</strong> <a href="mailto:info@jtours.lk" style="color: #1d4ed8; text-decoration: none; font-weight: 500;">info@jtours.lk</a></li>
                    <li><strong>Phone:</strong> +94 75 351 9398</li>
                    <li><strong>Office:</strong> J Tours Headquarters, Colombo, Sri Lanka</li>
                </ul>
            </section>

            <div class="update-notice">
                <i class="fas fa-info-circle"></i>
                <p>These terms were last updated in <strong>July 2024</strong>. We reserve the right to modify these terms at any time, and the updated version will be effective immediately upon posting to this website.</p>
            </div>

        </main>
    </div>

    <?php include __DIR__ . '/views/partials/footer.php'; ?>

    <script>
        // Simple script to highlight the active TOC link based on scroll position
        document.addEventListener('DOMContentLoaded', () => {
            const sections = document.querySelectorAll('.terms-section');
            const navLinks = document.querySelectorAll('.toc-list a');

            window.addEventListener('scroll', () => {
                let current = '';
                sections.forEach(section => {
                    const sectionTop = section.offsetTop;
                    const sectionHeight = section.clientHeight;
                    if (scrollY >= (sectionTop - 150)) {
                        current = section.getAttribute('id');
                    }
                });

                navLinks.forEach(link => {
                    link.classList.remove('active');
                    if (link.getAttribute('href').includes(current)) {
                        link.classList.add('active');
                    }
                });
            });
            
            // Smooth scroll for TOC links
            navLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('href').substring(1);
                    const targetSection = document.getElementById(targetId);
                    window.scrollTo({
                        top: targetSection.offsetTop - 100,
                        behavior: 'smooth'
                    });
                });
            });
        });
    </script>
</body>
</html>
