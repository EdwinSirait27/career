@extends('layouts.career')

@section('title', 'Not Found - Asian Bay Development')

@section('content')
    <section class="error-page d-flex align-items-center justify-content-center min-vh-100 px-4 py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 col-xl-7">
                    <!-- 404 Animation Container -->
                    <div class="error-illustration mb-4 mb-md-5 position-relative">
                        <div class="floating-elements">
                            <span class="float-element" style="--delay: 0s; --x: -20px; --y: -30px;">🏢</span>
                            <span class="float-element" style="--delay: 0.5s; --x: 20px; --y: -20px;">🔍</span>
                            <span class="float-element" style="--delay: 1s; --x: -30px; --y: 20px;">📍</span>
                        </div>
                        <div class="error-code">
                            <span class="digit">4</span>
                            <span class="digit middle">0</span>
                            <span class="digit">4</span>
                        </div>
                    </div>
                    <!-- Error Content -->
                    <div class="error-content text-center">
                        <h1 class="error-heading fw-bold text-light mb-3 mb-md-4">
                            Oops! Page Not Found
                        </h1>

                        <p class="error-description text-secondary mb-4 mb-md-5 mx-auto" style="max-width: 520px;">
                            It looks like the page you're looking for doesn't exist or has moved.
                            Let us help you find your way back!
                        </p>

                        <!-- Quick Links -->
                        <div class="quick-links mb-4 mb-md-5">
                            <p class="text-light-emphasis mb-3 small">Maybe you are looking for:</p>
                            <div class="d-flex flex-wrap justify-content-center gap-2">
                                <a href="{{ url('/') }}" class="quick-link">Home Page</a>
                                {{-- <a href="{{ url('/career') }}" class="quick-link">Vacancy</a> --}}
                            </div>
                        </div>

                        <!-- Primary Actions -->
                        <div class="action-buttons d-flex flex-column flex-sm-row justify-content-center gap-3">
                            <a href="{{ url('/') }}"
                                class="btn btn-primary-custom btn-lg px-4 py-3 d-inline-flex align-items-center justify-content-center">
                                <i class="fas fa-home me-2"></i>
                                <span>Back to Home Page</span>
                            </a>
                            <button onclick="history.back()"
                                class="btn btn-outline-custom btn-lg px-4 py-3 d-inline-flex align-items-center justify-content-center">
                                <i class="fas fa-arrow-left me-2"></i>
                                <span>Previous Page</span>
                            </button>
                        </div>
                        <!-- Help Text -->
                        <div class="help-text mt-5 pt-4 border-top border-secondary border-opacity-25">
                            <p class="text-secondary mb-2 small">
                                <i class="fas fa-lightbulb me-2 text-warning"></i>
                                Still need help?
                                <a href="https://wa.me/6281138310552"
                                    class="text-primary-custom text-decoration-none fw-medium">Contact our team</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @push('styles')
        <style>
            :root {
                --primary-color: #be7a14;
                --primary-hover: #a66910;
                --bg-dark: #0a0a0a;
            }

            .error-page {
                background:
                    radial-gradient(circle at 20% 30%, rgba(190, 122, 20, 0.12), transparent 50%),
                    radial-gradient(circle at 80% 70%, rgba(190, 122, 20, 0.08), transparent 50%),
                    linear-gradient(180deg, var(--bg-dark) 0%, #121212 100%);
                position: relative;
                overflow: hidden;
            }

            .error-page::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background-image:
                    linear-gradient(rgba(190, 122, 20, 0.03) 1px, transparent 1px),
                    linear-gradient(90deg, rgba(190, 122, 20, 0.03) 1px, transparent 1px);
                background-size: 50px 50px;
                opacity: 0.3;
                pointer-events: none;
            }

            /* 404 Code Styling */
            .error-illustration {
                perspective: 1000px;
            }

            .error-code {
                display: flex;
                justify-content: center;
                align-items: center;
                gap: 1rem;
                margin: 0 auto;
            }

            .digit {
                font-size: clamp(4rem, 15vw, 8rem);
                font-weight: 900;
                background: linear-gradient(135deg, var(--primary-color), #d4941f);
                -webkit-background-clip: text;
                background-clip: text;
                -webkit-text-fill-color: transparent;
                text-shadow: 0 0 40px rgba(190, 122, 20, 0.3);
                animation: glitch 3s infinite alternate;
                display: inline-block;
                line-height: 1;
            }

            .digit.middle {
                transform: scale(1.1);
                animation: pulse 2s ease-in-out infinite;
            }

            /* Floating Elements */
            .floating-elements {
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                width: 100%;
                height: 100%;
                pointer-events: none;
            }

            .float-element {
                position: absolute;
                font-size: 2rem;
                opacity: 0.6;
                animation: float 3s ease-in-out infinite;
                animation-delay: var(--delay);
                left: 50%;
                top: 50%;
                transform: translate(var(--x), var(--y));
            }

            /* Typography */
            .error-heading {
                font-size: clamp(1.75rem, 4vw, 2.5rem);
                letter-spacing: -0.02em;
                line-height: 1.2;
            }

            .error-description {
                font-size: clamp(1rem, 2vw, 1.125rem);
                line-height: 1.7;
                color: #a0a0a0 !important;
            }

            /* Quick Links */
            .quick-link {
                display: inline-block;
                padding: 0.5rem 1rem;
                background: rgba(255, 255, 255, 0.05);
                border: 1px solid rgba(255, 255, 255, 0.1);
                border-radius: 50px;
                color: #e0e0e0;
                text-decoration: none;
                font-size: 0.875rem;
                transition: all 0.3s ease;
            }

            .quick-link:hover {
                background: rgba(190, 122, 20, 0.15);
                border-color: var(--primary-color);
                color: var(--primary-color);
                transform: translateY(-2px);
            }

            /* Buttons */
            .btn-primary-custom {
                background: linear-gradient(135deg, var(--primary-color), #d4941f);
                border: none;
                color: white;
                font-weight: 600;
                transition: all 0.3s ease;
                box-shadow: 0 4px 15px rgba(190, 122, 20, 0.3);
            }

            .btn-primary-custom:hover {
                transform: translateY(-3px);
                box-shadow: 0 6px 25px rgba(190, 122, 20, 0.4);
                background: linear-gradient(135deg, var(--primary-hover), var(--primary-color));
            }

            .btn-outline-custom {
                background: transparent;
                border: 2px solid rgba(255, 255, 255, 0.2);
                color: #e0e0e0;
                font-weight: 600;
                transition: all 0.3s ease;
            }

            .btn-outline-custom:hover {
                background: rgba(255, 255, 255, 0.05);
                border-color: rgba(255, 255, 255, 0.4);
                color: white;
                transform: translateY(-3px);
            }

            /* Help Text */
            .help-text {
                opacity: 0.8;
            }

            .text-primary-custom {
                color: var(--primary-color) !important;
                transition: all 0.3s ease;
            }

            .text-primary-custom:hover {
                color: #d4941f !important;
                text-decoration: underline !important;
            }

            /* Animations */
            @keyframes glitch {

                0%,
                100% {
                    transform: translateX(0);
                }

                20% {
                    transform: translateX(-2px) skew(-1deg);
                }

                40% {
                    transform: translateX(2px) skew(1deg);
                }

                60% {
                    transform: translateX(-1px) skew(0.5deg);
                }

                80% {
                    transform: translateX(1px) skew(-0.5deg);
                }
            }

            @keyframes pulse {

                0%,
                100% {
                    transform: scale(1.1);
                    opacity: 1;
                }

                50% {
                    transform: scale(1.15);
                    opacity: 0.8;
                }
            }

            @keyframes float {

                0%,
                100% {
                    transform: translate(var(--x), var(--y)) rotate(0deg);
                }

                33% {
                    transform: translate(calc(var(--x) + 10px), calc(var(--y) - 10px)) rotate(5deg);
                }

                66% {
                    transform: translate(calc(var(--x) - 10px), calc(var(--y) + 10px)) rotate(-5deg);
                }
            }

            /* Responsive */
            @media (max-width: 576px) {
                .error-code {
                    gap: 0.5rem;
                }

                .action-buttons .btn {
                    width: 100%;
                }

                .quick-links {
                    margin-bottom: 2rem !important;
                }

                .help-text {
                    margin-top: 2rem !important;
                    padding-top: 2rem !important;
                }
            }

            @media (max-width: 768px) {
                .floating-elements {
                    display: none;
                }
            }
        </style>
    @endpush
@endsection
