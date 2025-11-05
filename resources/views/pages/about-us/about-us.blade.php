@extends('layouts.career')
@section('title','About Us')
@push('styles')
    <style>
        /* Hero Section dengan Parallax Effect */
        .hero-about {
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.95) 0%, rgba(30, 41, 59, 0.9) 100%),
                url('/img/bglagi1.jpg') center/cover no-repeat fixed;
            color: white;
            text-align: center;
            padding: 10rem 1rem 8rem;
            position: relative;
            overflow: hidden;
            opacity: 0;
            animation: fadeInBackground 1.2s ease-out forwards;
        }

        .hero-about::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 30% 50%, rgba(190, 122, 20, 0.15) 0%, transparent 50%);
            pointer-events: none;
        }

        .hero-about::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            right: 0;
            height: 100px;
            background: linear-gradient(180deg, transparent 0%, var(--gray-950) 100%);
        }

        @keyframes fadeInBackground {
            0% {
                opacity: 0;
                transform: scale(1.03);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        .hero-about .container {
            position: relative;
            z-index: 1;
        }

        .hero-about h1 {
            font-size: clamp(2.5rem, 6vw, 4rem);
            font-weight: 800;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, #ffffff 0%, var(--primary-500) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: fadeInDown 0.8s ease-out;
        }

        .hero-about .subtitle {
            font-size: clamp(1rem, 2vw, 1.25rem);
            max-width: 800px;
            margin: 0 auto;
            color: var(--gray-200);
            line-height: 1.8;
            animation: fadeInUp 1s ease-out;
            font-weight: 400;
        }

        .hero-about .breadcrumb {
            justify-content: center;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 50px;
            padding: 0.75rem 1.5rem;
            display: inline-flex;
            margin-top: 2rem;
            animation: fadeInUp 1.2s ease-out;
        }

        .breadcrumb-item a {
            color: var(--gray-300);
            text-decoration: none;
            transition: color 0.3s;
        }

        .breadcrumb-item a:hover {
            color: var(--primary-500);
        }

        .breadcrumb-item.active {
            color: var(--primary-500);
        }

        /* About Section */
        .about-section {
            padding: 6rem 0;
            background: linear-gradient(180deg, var(--gray-950) 0%, var(--gray-900) 100%);
            position: relative;
        }

        .about-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--primary-500), transparent);
        }

        .section-label {
            display: inline-block;
            background: rgba(190, 122, 20, 0.1);
            color: var(--primary-500);
            padding: 0.5rem 1.5rem;
            border-radius: 50px;
            font-size: 0.875rem;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 1rem;
        }

        .section-title {
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 800;
            color: var(--gray-50);
            margin-bottom: 1.5rem;
            line-height: 1.2;
        }

        .section-title .highlight {
            color: var(--primary-500);
            position: relative;
        }

        .about-content p {
            color: var(--gray-300);
            font-size: 1.125rem;
            line-height: 1.9;
            margin-bottom: 1.5rem;
        }

        .about-image {
            position: relative;
        }

        .about-image::before {
            content: '';
            position: absolute;
            top: -20px;
            left: -20px;
            right: 20px;
            bottom: 20px;
            background: linear-gradient(135deg, var(--primary-500), var(--primary-700));
            border-radius: 20px;
            z-index: 0;
            opacity: 0.2;
        }

        .about-image img {
            position: relative;
            z-index: 1;
            width: 100%;
            border-radius: 16px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.4);
            transition: transform 0.5s ease;
        }

        .about-image img:hover {
            transform: translateY(-10px) scale(1.02);
        }

        /* Stats Counters */
        .stats-section {
            background: linear-gradient(135deg, var(--primary-600) 0%, var(--primary-500) 100%);
            padding: 5rem 0;
            position: relative;
            overflow: hidden;
        }

        .stats-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.08) 0%, transparent 50%);
            pointer-events: none;
        }

        .stats-section .container {
            position: relative;
            z-index: 1;
        }

        .stats-section h2 {
            color: white;
            font-weight: 800;
            margin-bottom: 3rem;
            font-size: clamp(2rem, 4vw, 2.5rem);
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            padding: 2.5rem 1.5rem;
            text-align: center;
            transition: all 0.3s ease;
            height: 100%;
        }

        .stat-card:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        .stat-card .stat-icon {
            font-size: 3rem;
            color: white;
            margin-bottom: 1rem;
            display: inline-block;
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .stat-card .stat-number {
            font-size: 3.5rem;
            font-weight: 800;
            color: white;
            line-height: 1;
            margin-bottom: 0.5rem;
            display: block;
        }

        .stat-card .stat-label {
            font-size: 1.125rem;
            color: rgba(255, 255, 255, 0.9);
            font-weight: 600;
        }

        /* Vision Mission Cards */
        .vision-mission-section {
            background: var(--gray-900);
            padding: 6rem 0;
            position: relative;
        }

        .vm-card {
            background: linear-gradient(135deg, var(--gray-800) 0%, var(--gray-850) 100%);
            border: 1px solid rgba(190, 122, 20, 0.2);
            border-radius: 24px;
            padding: 3rem 2.5rem;
            height: 100%;
            position: relative;
            overflow: hidden;
            transition: all 0.4s ease;
        }

        .vm-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-500), var(--primary-700));
            transform: scaleX(0);
            transition: transform 0.4s ease;
        }

        .vm-card:hover::before {
            transform: scaleX(1);
        }

        .vm-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(190, 122, 20, 0.2);
            border-color: var(--primary-500);
        }

        .vm-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-500), var(--primary-700));
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: white;
            margin-bottom: 1.5rem;
            box-shadow: 0 10px 30px rgba(190, 122, 20, 0.3);
        }

        .vm-card h3 {
            color: var(--gray-50);
            font-weight: 700;
            font-size: 1.75rem;
            margin-bottom: 1.25rem;
        }

        .vm-card p {
            color: var(--gray-300);
            font-size: 1.05rem;
            line-height: 1.8;
            margin-bottom: 1rem;
        }

        .vm-card ul {
            list-style: none;
            padding: 0;
            margin: 1.5rem 0 0 0;
        }

        .vm-card ul li {
            color: var(--gray-300);
            padding-left: 2rem;
            position: relative;
            margin-bottom: 1rem;
            font-size: 1.05rem;
        }

        .vm-card ul li::before {
            content: '✓';
            position: absolute;
            left: 0;
            color: var(--primary-500);
            font-weight: 700;
            font-size: 1.25rem;
        }

        /* Core Values Section */
        .values-section {
            /* background: linear-gradient(180deg, var(--gray-900) 0%, var(--gray-950) 100%); */
            background: #575757;

            padding: 6rem 0;
        }

        .value-item {
            text-align: center;
            padding: 2rem 1.5rem;
            background: rgba(190, 122, 20, 0.05);
            border-radius: 16px;
            transition: all 0.3s ease;
            border: 1px solid transparent;
        }

        .value-item:hover {
            background: rgba(190, 122, 20, 0.1);
            border-color: var(--primary-500);
            transform: translateY(-5px);
        }

        .value-item .value-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, var(--primary-500), var(--primary-700));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
            color: white;
        }

        .value-item h4 {
            color: var(--gray-50);
            font-weight: 700;
            margin-bottom: 1rem;
            font-size: 1.25rem;
        }

        .value-item p {
            color: var(--gray-400);
            font-size: 0.95rem;
            line-height: 1.7;
        }

        /* Team Section */
        .team-section {
            padding: 6rem 0;
            background: var(--gray-900);
        }

        .team-card {
            background: linear-gradient(135deg, var(--gray-800) 0%, var(--gray-850) 100%);
            border: 1px solid rgba(190, 122, 20, 0.15);
            border-radius: 24px;
            padding: 2.5rem;
            text-align: center;
            transition: all 0.4s ease;
            height: 100%;
            position: relative;
            overflow: hidden;
        }

        .team-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, var(--primary-500), var(--primary-700));
            transform: scaleX(0);
            transition: transform 0.4s ease;
        }

        .team-card:hover::before {
            transform: scaleX(1);
        }

        .team-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
            border-color: var(--primary-500);
        }

        .team-avatar {
            width: 140px;
            height: 140px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 1.5rem;
            border: 5px solid var(--primary-500);
            box-shadow: 0 10px 30px rgba(190, 122, 20, 0.3);
            transition: all 0.3s ease;
        }

        .team-card:hover .team-avatar {
            transform: scale(1.1);
            box-shadow: 0 15px 40px rgba(190, 122, 20, 0.5);
        }

        .team-card h5 {
            color: var(--gray-50);
            font-weight: 700;
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }

        .team-card .team-role {
            color: var(--primary-500);
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 1rem;
            display: block;
        }

        .team-card p {
            color: var(--gray-400);
            font-size: 0.95rem;
            line-height: 1.7;
        }

        .team-social {
            display: flex;
            justify-content: center;
            gap: 0.75rem;
            margin-top: 1.5rem;
        }

        .team-social a {
            width: 40px;
            height: 40px;
            background: rgba(190, 122, 20, 0.1);
            border: 1px solid rgba(190, 122, 20, 0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-500);
            transition: all 0.3s ease;
        }

        .team-social a:hover {
            background: var(--primary-500);
            color: white;
            transform: translateY(-3px);
        }

        /* Animations */
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-about {
                padding: 8rem 1rem 6rem;
            }

            .about-section,
            .vision-mission-section,
            .values-section,
            .team-section {
                padding: 4rem 0;
            }

            .stats-section {
                padding: 3rem 0;
            }

            .stat-card {
                margin-bottom: 1.5rem;
            }

            .about-image::before {
                display: none;
            }

            .vm-card {
                padding: 2rem 1.5rem;
                margin-bottom: 1.5rem;
            }

            .team-card {
                margin-bottom: 1.5rem;
            }
        }

        /* Scroll Animations */
        .scroll-animate {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s ease;
        }

        .scroll-animate.active {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
@endpush

@section('content')
    <!-- Hero Section -->
    <section class="hero-about">
        <div class="container">
            <h1>About Us</h1>
            <p class="subtitle">Discover the story behind our commitment to excellence in retail. We're more than just a supermarket – we're your trusted partner for quality products and exceptional service.</p>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">About Us</li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- About Company -->
    <section class="about-section">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 scroll-animate">
                    <div class="about-image">
                        <img src="{{ asset('/img/abd.jpg') }}" alt="Asian Bay Development Company Building" loading="lazy">
                    </div>
                </div>
                <div class="col-lg-6 scroll-animate">
                    <span class="section-label">Our Story</span>
                    <h2 class="section-title">Who <span class="highlight">We Are</span></h2>
                    <div class="about-content">
                        <p>
                            <strong>PT. Asian Bay Development</strong> was established on November 23, 2012, with a vision to revolutionize the retail landscape in Bali. Since our inception, we've been committed to becoming one of the leading retail pioneers in the region.
                        </p>
                        <p>
                            With an unwavering focus on the retail industry, we have successfully developed two renowned supermarket brands: <strong>SE Supermarket (Super Ekonomi Supermarket)</strong> and <strong>Uncle Jo Supermarket</strong>. Our stores have become household names, trusted by thousands of families across Bali.
                        </p>
                        <p>
                            Today, we continue to expand our reach while maintaining our core values of quality, affordability, and exceptional customer service. We're not just selling products – we're building lasting relationships with our communities.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container text-center">
            <h2>Our Achievements</h2>
            <div class="row g-4">
                <div class="col-lg-3 col-md-6 scroll-animate">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-store"></i></div>
                        <span class="stat-number" data-count="11">0</span>
                        <div class="stat-label">Store Branches</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 scroll-animate">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-box"></i></div>
                        <span class="stat-number" data-count="500">0</span>
                        <div class="stat-label">Premium Products</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 scroll-animate">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-users"></i></div>
                        <span class="stat-number" data-count="250">0</span>
                        <div class="stat-label">Dedicated Employees</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 scroll-animate">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-calendar-alt"></i></div>
                        <span class="stat-number" data-count="15">0</span>
                        <div class="stat-label">Years of Excellence</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Vision & Mission -->
    <section class="vision-mission-section">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col">
                    <span class="section-label">Our Direction</span>
                    <h2 class="section-title">Vision & <span class="highlight">Mission</span></h2>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-lg-6 scroll-animate">
                    <div class="vm-card">
                        <div class="vm-icon">
                            <i class="fas fa-bullseye"></i>
                        </div>
                        <h3>Our Vision</h3>
                        <p>To become more than just a retailer. We aspire to be a trusted partner for each of our customers, providing world-class service and creating unforgettable shopping experiences that enhance lives and strengthen communities across Bali and beyond.</p>
                    </div>
                </div>
                <div class="col-lg-6 scroll-animate">
                    <div class="vm-card">
                        <div class="vm-icon">
                            <i class="fas fa-rocket"></i>
                        </div>
                        <h3>Our Mission</h3>
                        <ul>
                            <li>To be the first choice in the supermarket industry in every location we serve</li>
                            <li>Serve customers with unwavering dedication and genuine friendliness</li>
                            <li>Provide a pleasant and satisfying shopping experience for every customer</li>
                            <li>Continuously innovate to meet evolving customer needs</li>
                            <li>Support local communities and contribute to regional economic growth</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Values -->
    <section class="values-section">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col">
                    <span class="section-label">What We Stand For</span>
                    <h2 class="section-title">Our Core <span class="highlight">Values</span></h2>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-lg-3 col-md-6 scroll-animate">
                    <div class="value-item">
                        <div class="value-icon">
                            <i class="fas fa-heart"></i>
                        </div>
                        <h4>Customer First</h4>
                        <p>Every decision we make puts our customers at the center, ensuring their satisfaction and trust.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 scroll-animate">
                    <div class="value-item">
                        <div class="value-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4>Integrity</h4>
                        <p>We operate with honesty and transparency in all our business practices and relationships.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 scroll-animate">
                    <div class="value-item">
                        <div class="value-icon">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <h4>Innovation</h4>
                        <p>We continuously seek new ways to improve and enhance the shopping experience.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 scroll-animate">
                    <div class="value-item">
                        <div class="value-icon">
                            <i class="fas fa-hands-helping"></i>
                        </div>
                        <h4>Community</h4>
                        <p>We're committed to supporting and giving back to the communities we serve.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
        <br>
        <br>
        <div class="container text-center">
            <span class="section-label">Meet the Team</span>
            <h2 class="section-title"style="color: var(--gray-400);">Leadership <span class="highlight">Team</span></h2>
            <p class="mb-5" style="color: var(--gray-400); max-width: 700px; margin: 0 auto 3rem;">Together, we innovate to deliver the best retail experience and drive our company's vision forward.</p>
            <div class="row justify-content-center g-4">
                <div class="col-lg-4 col-md-6 scroll-animate">
                    <div class="team-card">
                        {{-- <img src="/img/team1.jpg" alt="CEO Portrait" class="team-avatar" loading="lazy"> --}}
                    <img src="{{ asset('/img/avatar-1.png') }}" alt="CEO Portrait" class="team-avatar" loading="lazy">

                        <h5>Edwin Sirait</h5>
                        <span class="team-role">CEO & Founder</span>
                        <p>Leading with vision and commitment to make Indonesian retail more modern, inclusive, and customer-focused.</p>
                        <div class="team-social">
                            <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                            <a href="#" aria-label="Email"><i class="fas fa-envelope"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 scroll-animate">
                    <div class="team-card">
                        <img src="{{ asset('/img/avatar-1.png') }}" alt="Marketing Director Portrait" class="team-avatar" loading="lazy">
                        <h5>Edwin Sirait</h5>
                        <span class="team-role">Marketing Director</span>
                        <p>Developing creative marketing strategies to expand brand awareness and customer engagement across Indonesia.</p>
                        <div class="team-social">
                            <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                            <a href="#" aria-label="Email"><i class="fas fa-envelope"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 scroll-animate">
                    <div class="team-card">
                        <img src="{{ asset('/img/avatar-1.png') }}" alt="Operations Manager Portrait" class="team-avatar" loading="lazy">
                        <h5>Edwin Sirait</h5>
                        <span class="team-role">Operations Manager</span>
                        <p>Managing store operations to ensure efficiency and maintain our focus on exceptional customer satisfaction.</p>
                        <div class="team-social">
                            <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                            <a href="#" aria-label="Email"><i class="fas fa-envelope"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    // Counter Animation for Stats
    function animateCounters() {
        const counters = document.querySelectorAll('.stat-number');
        
        counters.forEach(counter => {
            const target = parseInt(counter.getAttribute('data-count'));
            const duration = 2000;
            const increment = target / (duration / 16);
            let current = 0;
            
            const updateCounter = () => {
                current += increment;
                if (current < target) {
                    counter.textContent = Math.ceil(current) + '+';
                    requestAnimationFrame(updateCounter);
                } else {
                    counter.textContent = target + '+';
                }
            };
            
            updateCounter();
        });
    }

    // Scroll Animation Observer
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
                
                // Trigger counter animation when stats section is visible
                if (entry.target.closest('.stats-section')) {
                    animateCounters();
                    observer.unobserve(entry.target);
                }
            }
        });
    }, observerOptions);

    // Observe all scroll-animate elements
    document.addEventListener('DOMContentLoaded', () => {
        const animateElements = document.querySelectorAll('.scroll-animate');
        animateElements.forEach(el => observer.observe(el));
    });

    // Parallax Effect for Hero
    window.addEventListener('scroll', () => {
        const hero = document.querySelector('.hero-about');
        const scrolled = window.pageYOffset;
        if (hero) {
            hero.style.backgroundPositionY = scrolled * 0.5 + 'px';
        }
    });

    // Enhanced Breadcrumb Animation
    document.addEventListener('DOMContentLoaded', () => {
        const breadcrumb = document.querySelector('.breadcrumb');
        if (breadcrumb) {
            setTimeout(() => {
                breadcrumb.style.opacity = '1';
                breadcrumb.style.transform = 'translateY(0)';
            }, 500);
        }
    });
</script>
@endpush