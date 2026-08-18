<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HealthClick</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/landing-page.css') }}">
</head>


<body>
    <div class="page">



        <section id="nav">
            <nav>
                <a class="logo" href="{{ route('home') }}">
                    HEALTHCLICK
                </a>


                <div>
                    <a href="{{ route('home') }}">
                        Home
                    </a>


                    <a href="{{ route('home.doctors') }}">
                        Doctors
                    </a>


                    <a href="{{ route('home.services') }}">
                        Services
                    </a>


                    <a href="{{ route('home.about') }}">
                        About
                    </a>


                    <a href="{{ route('home.faq') }}">
                        FAQ
                    </a>


                    <a href="{{ route('home.announcements') }}">
                        Announcements
                    </a>


                    <a href="{{ route('home.contact') }}">
                        Contact
                    </a>


                    <a href="{{ route('register') }}" class="secondary-button">Register</a>
                    <a href="{{ route('login') }}" class="button">Login</a>
                </div>
            </nav>
        </section>


        @if (!$section || $section === 'home')

            <section id="home">
                <div class="hero">
                    <h3>
                        Welcome to HealthClick Health Care Center Online Appointment System
                    </h3>


                    <h1>
                        Your Health, Is Our Priority
                    </h1>


                    <a href="{{ route('register') }}">
                        <span class="book">Book Appointment</span>
                    </a>
                </div>
            </section>
        @endif


        @if (!$section || $section === 'doctors')

            <section class="section" id="doctor">
                <h1 class="title">
                    Meet Our Doctors
                </h1>


                <div class="doctors">
                    @forelse ($doctors as $doctor)
                        <div class="doctor">
                            @if ($doctor->image_url)
                                <img class="doctor-photo" src="{{ $doctor->image_url }}" alt="{{ $doctor->name }}">
                            @endif


                            <h3>
                                Dr. {{ $doctor->name }}
                            </h3>


                            <p>
                                {{ $doctor->specialization }}
                            </p>
                        </div>
                    @empty
                        <p>No doctors available yet.</p>
                    @endforelse
                </div>
            </section>


        @endif


        @if (!$section || $section === 'services')

            <section class="section" id="service">
                <h1 class="title">
                    Our Services
                </h1>


                <div class="services">
                    <div class="service">
                        <h3>
                            General Consultation
                        </h3>
                        <p>
                            Medical consultation and health assessment.
                        </p>
                    </div>


                    <div class="service">
                        <h3>
                            Health Check-up
                        </h3>


                        <p>
                            Regular health examination.
                        </p>
                    </div>


                    <div class="service">
                        <h3>
                            Appointment Scheduling
                        </h3>


                        <p>
                            Easy online appointment management.
                        </p>
                    </div>
                </div>
            </section>
        @endif


        @if (!$section || $section === 'about')

            <section class="section" id="about">
                <h1 class="title">
                    About Us
                </h1>


                <div class="about">
                    <div class="about-img">
                        <img
                            src="https://as2.ftcdn.net/v2/jpg/05/96/04/13/1000_F_596041349_wQONYBt2lGkvIv8vD1zwriT5HR4GWaCX.jpg">
                    </div>


                    <div class="about-text">
                        <h2>
                            <u> HealthClick</u>
                        </h2>


                        <p>
                            HealthClick is a secure and user-friendly Healthcare Center Appointment Management System
                            that
                            streamlines online appointment booking and schedule management. By connecting patients,
                            doctors,
                            receptionists, and administrators through one centralized platform, HealthClick improves
                            accessibility, reduces waiting times, and enhances the overall efficiency of healthcare
                            services.
                        </p>
                    </div>
                </div>


                <div class="vm">
                    <div>
                        <h2>
                            Vision
                        </h2>


                        <p>
                            To become a trusted digital healthcare solution that promotes convenient, organized, and
                            patient-centered healthcare services for the community.
                        </p>
                    </div>


                    <div>
                        <h2>
                            Mission
                        </h2>


                        <p>
                            To provide a reliable, accessible, and efficient digital appointment management system that
                            enhances healthcare services by connecting patients and healthcare professionals through
                            modern
                            technology.
                        </p>
                    </div>
                </div>
            </section>
        @endif


        @if (!$section || $section === 'faq')

            <section class="section" id="faq">
                <h1 class="title">
                    Frequently Asked Questions
                </h1>


                <div class="faq-container">
                    <div class="faq">
                        <h3>
                            How can I book an appointment?
                        </h3>


                        <p>
                            You can book your appointment using the HealthClick system.
                        </p>
                    </div>


                    <div class="faq">
                        <h3>
                            Do I need an account?
                        </h3>


                        <p>
                            Yes, account registration is required.
                        </p>
                    </div>


                    <div class="faq">
                        <h3>
                            Can I cancel my appointment?
                        </h3>


                        <p>
                            Yes, you can manage your appointment anytime.
                        </p>
                    </div>
                </div>
            </section>
        @endif


        @if (!$section || $section === 'announcements')

            <section class="section" id="announcement">
                <h1 class="title">
                    Announcement
                </h1>


                <div class="announcement">
                    <div class="news">
                        <div class="notice">
                            <h3>
                                Holiday Advisory
                            </h3>


                            <p>
                                Date: July 6, 2026
                            </p>


                            <p>
                                The healthcare center will be closed in observance of the holiday.
                            </p>
                        </div>


                        <div class="notice">
                            <h3>
                                Anti-Rabies Vaccination Program
                            </h3>


                            <p>
                                Date: July 20, 2026
                            </p>


                            <p>
                                The healthcare center is offering anti-rabies vaccinations. Register online to reserve
                                your
                                schedule.
                            </p>
                        </div>


                        <div class="notice">
                            <h3>
                                Health Awareness Program
                            </h3>


                            <p>
                                Date: July 30, 2026
                            </p>


                            <p>
                                Join our free health awareness seminar and wellness activities at the healthcare center.
                            </p>
                        </div>
                    </div>


                    <div class="right">
                        <div class="box">
                            <h3>
                                Health Center Hours
                            </h3>


                            <br>


                            <p>
                                Monday - Friday
                            </p>


                            <p>
                                8:00 AM - 5:00 PM
                            </p>


                            <br>


                            <p>
                                Saturday
                            </p>


                            <p>
                                8:00 AM - 11:30 PM
                            </p>


                            <br>


                            <p>
                                Sunday & Holiday
                            </p>


                            <p>
                                Closed
                            </p>


                        </div>


                        <div class="box">
                            <h3>
                                Emergency Hotline
                            </h3>


                            <br>


                            <p>
                                <a href="tel:+639123456789">(+63)9123-456-789</a>
                            </p>
                        </div>
                    </div>
                </div>
            </section>
        @endif


        @if (!$section || $section === 'contact')

            <footer id="contact">
                <div class="footer">
                    <div>
                        <h2>
                            HealthClick
                        </h2>


                        <p>
                            HealthClick is a secure and user-friendly Healthcare Center Appointment Management System
                            that
                            streamlines online appointment booking and schedule management. By connecting patients,
                            doctors,
                            receptionists, and administrators through one centralized platform, HealthClick improves
                            accessibility, reduces waiting times, and enhances the overall efficiency of healthcare
                            services.
                        </p>
                    </div>


                    <div>
                        <h3>
                            Links
                        </h3>


                        <ul>


                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li><a href="{{ route('home.doctors') }}">Doctor</a></li>
                            <li><a href="{{ route('home.services') }}">Services</a></li>
                            <li><a href="{{ route('home.about') }}">About Us</a></li>
                            <li><a href="{{ route('home.faq') }}">FAQ</a></li>
                            <li><a href="{{ route('home.announcements') }}">Announcement</a></li>
                            <li><a href="{{ route('home.contact') }}">Contact Us</a></li>
                        </ul>
                    </div>


                    <div>
                        <h3>
                            Account
                        </h3>


                        <ul>


                            <li><a href="/login">Login</a></li>
                            <li><a href="/register">Register</a></li>


                        </ul>
                    </div>


                    <div>
                        <h3>
                            Contact
                        </h3>


                        <p>
                            <a href="tel:+639123456789">(+63)9123-456-789</a>
                        </p>


                        <p>
                            <a href="mailto:healthclick@email.com">healthclick@gmail.com</a>
                        </p>
                    </div>
                </div>


                <div class="copy">
                    © 2026 HealthClick All Rights Reserved
                </div>
            </footer>
        @endif
    </div>
</body>


</html>
