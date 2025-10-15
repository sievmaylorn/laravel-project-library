<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Book Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root {
            --primary-color: #7c3aed;
            --secondary-color: #a855f7;
            --accent-color: #c084fc;
            --light-bg: #faf5ff;
            --dark-text: #2d2d2d;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--dark-text);
            background-color: #ffffff;
        }

        .navbar {
            background-color: var(--primary-color);
            padding: 1rem 0;
            box-shadow: 0 2px 10px rgba(124, 58, 237, 0.2);
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: #ffffff !important;
        }

        .nav-link {
            color: rgba(255,255,255,0.9) !important;
            margin: 0 0.5rem;
            transition: color 0.3s ease;
        }

        .nav-link:hover {
            color: var(--accent-color) !important;
        }

        .hero-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, #6d28d9 100%);
            color: white;
            padding: 100px 0 80px;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: url('/placeholder.svg?height=600&width=1200');
            opacity: 0.1;
            background-size: cover;
            background-position: center;
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            line-height: 1.2;
        }

        .hero-subtitle {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            opacity: 0.95;
        }

        .search-box {
            background: white;
            border-radius: 50px;
            padding: 0.5rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            max-width: 600px;
            margin: 2rem auto;
        }

        .search-box input {
            border: none;
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
        }

        .search-box input:focus {
            outline: none;
            box-shadow: none;
        }

        .search-box button {
            background-color: var(--secondary-color);
            border: none;
            border-radius: 50px;
            padding: 0.75rem 2rem;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .search-box button:hover {
            background-color: #9333ea;
            transform: translateY(-2px);
        }

        .stats-section {
            background-color: var(--light-bg);
            padding: 60px 0;
        }

        .stat-card {
            text-align: center;
            padding: 2rem;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-size: 1.1rem;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .features-section {
            padding: 80px 0;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 1rem;
            color: var(--dark-text);
        }

        .section-subtitle {
            text-align: center;
            font-size: 1.1rem;
            color: #666;
            margin-bottom: 4rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .feature-card {
            background: white;
            border-radius: 15px;
            padding: 2.5rem;
            height: 100%;
            transition: all 0.3s ease;
            border: 2px solid #f0f0f0;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
            border-color: var(--accent-color);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
        }

        .feature-icon i {
            font-size: 2rem;
            color: white;
        }

        .feature-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--dark-text);
        }

        .feature-description {
            color: #666;
            line-height: 1.7;
        }

        .catalog-section {
            background-color: var(--light-bg);
            padding: 80px 0;
        }

        .book-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            transition: all 0.3s ease;
            height: 100%;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

        .book-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        .book-image {
            width: 100%;
            height: 300px;
            object-fit: cover;
        }

        .book-content {
            padding: 1.5rem;
        }

        .book-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--dark-text);
        }

        .book-author {
            color: #666;
            margin-bottom: 1rem;
        }

        .book-status {
            display: inline-block;
            padding: 0.4rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .status-available {
            background-color: #d4edda;
            color: #155724;
        }

        .status-borrowed {
            background-color: #fff3cd;
            color: #856404;
        }

        .cta-section {
            background: linear-gradient(135deg, var(--secondary-color) 0%, var(--primary-color) 100%);
            color: white;
            padding: 80px 0;
            text-align: center;
        }

        .cta-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
        }

        .cta-description {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.95;
        }

        .btn-cta {
            background-color: white;
            color: var(--primary-color);
            padding: 1rem 3rem;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 50px;
            border: none;
            transition: all 0.3s ease;
        }

        .btn-cta:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(124, 58, 237, 0.3);
            background-color: var(--accent-color);
            color: white;
        }

        footer {
            background-color: #2d2d2d;
            color: white;
            padding: 40px 0 20px;
        }

        .footer-links {
            list-style: none;
            padding: 0;
        }

        .footer-links li {
            margin-bottom: 0.5rem;
        }

        .footer-links a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: var(--accent-color);
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-subtitle {
                font-size: 1.1rem;
            }
            
            .stat-number {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand" href="#">
            <i class="bi bi-book-fill me-2"></i>
                LibraryMS
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="#">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('books.index') }}">Books List</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('dashboard.index')}}">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#catalog">Catalog List</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#features">Features</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('about') }}">About</a>
                </li>

             
                <!-- Check if user is logged in -->
                @if(Auth::check())
                    <li class="nav-item dropdown ms-5">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i>
                            {{ Auth::user()->name }}
                        </a>

                        <div class="dropdown-menu dropdown-menu-end p-3 shadow" style="min-width: 220px;" aria-labelledby="userDropdown">
                            <!-- Profile section -->
                            <div class="text-center mb-3">
                                <i class="bi bi-person-circle fs-1"></i>
                                <h6 class="mt-2 mb-0">{{ Auth::user()->name }}</h6>
                                <small class="text-muted">{{ Auth::user()->email }}</small>
                            </div>
                            <hr class="dropdown-divider">

                            <!-- Dashboard link -->
                            <a class="dropdown-item" href="{{ route('dashboard.index')}}">
                                <i class="bi bi-speedometer2 me-2"></i>
                                 Dashboard
                            </a>

                            <!-- Buy Book link -->
                            {{-- <a class="dropdown-item" href="{{ route('bookborrow.index')}}">
                                <i class="bi bi-cart me-2"></i> 
                                    Buy Book
                            </a> --}}

                            <!-- Borrow Book link -->
                            <a class="dropdown-item" href="">
                                <i class="bi bi-book me-2"></i> 
                                    Borrow Book
                            </a>

                            <hr class="dropdown-divider">

                            <!-- Logout form -->
                            <form action="{{ route('logout') }}" method="POST" class="mt-2">
                                @csrf
                                <button type="submit" class="btn btn-danger w-100 d-flex align-items-center justify-content-center">
                                    <i class="bi bi-box-arrow-right me-1"></i> 
                                    Logout
                                </button>
                            </form>
                        </div>
                    </li>
                @endif
                <!-- Check if user is logged in -->

            </ul>
        </div>
    </div>
</nav>


    <!-- Hero Section -->
    <section class="hero-section " >
        <div class="container hero-content" >
            <div class="row justify-content-center" style="align-items: center; justify-content: center;">
                <div class="text-center" style="height: 65vh">
                    <h1 class="hero-title mt-5">Library Management Books</h1>
                    <p class="hero-subtitle">Streamline your library operations with our comprehensive book management system. 
                        <br> Search, track, and manage your entire collection effortlessly.</p>
                    
                         <br> <br>
                    <div class="search-box">
                        <div class="row g-0">
                            <div class="col-9">
                                <input type="text" class="form-control" placeholder="Search books, authors, ISBN...">
                            </div>
                            <div class="col-3">
                                <button class="btn w-100">
                                    <i class="bi bi-search me-2"></i>Search
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-md-3 col-sm-6 mb-4 mb-md-0">
                    <div class="stat-card">
                        <div class="stat-number">50K+</div>
                        <div class="stat-label">Books</div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 mb-4 mb-md-0">
                    <div class="stat-card">
                        <div class="stat-number">12K+</div>
                        <div class="stat-label">Members</div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 mb-4 mb-md-0">
                    <div class="stat-card">
                        <div class="stat-number">98%</div>
                        <div class="stat-label">Satisfaction</div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="stat-card">
                        <div class="stat-number">24/7</div>
                        <div class="stat-label">Access</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section" id="features">
        <div class="container">
            <h2 class="section-title">Powerful Features</h2>
            <p class="section-subtitle">Everything you need to manage your library efficiently and effectively</p>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-search"></i>
                        </div>
                        <h3 class="feature-title">Advanced Search</h3>
                        <p class="feature-description">Find any book instantly with our powerful search engine. Filter by title, author, genre, ISBN, or publication date.</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-upc-scan"></i>
                        </div>
                        <h3 class="feature-title">Barcode Scanning</h3>
                        <p class="feature-description">Quick check-in and check-out with integrated barcode scanning technology for seamless operations.</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-people"></i>
                        </div>
                        <h3 class="feature-title">Member Management</h3>
                        <p class="feature-description">Manage member profiles, track borrowing history, and handle membership renewals with ease.</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-bell"></i>
                        </div>
                        <h3 class="feature-title">Automated Reminders</h3>
                        <p class="feature-description">Send automatic email and SMS reminders for due dates, overdue books, and reservation notifications.</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-graph-up"></i>
                        </div>
                        <h3 class="feature-title">Analytics & Reports</h3>
                        <p class="feature-description">Generate detailed reports on circulation, popular books, member activity, and inventory status.</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-phone"></i>
                        </div>
                        <h3 class="feature-title">Mobile Access</h3>
                        <p class="feature-description">Access the system from anywhere with our responsive design and mobile-friendly interface.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Catalog Preview Section -->
    <section class="catalog-section" id="catalog">
        <div class="container">
            <h2 class="section-title">Featured Books</h2>
            <p class="section-subtitle">Explore our latest additions and popular titles</p>
            
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="book-card">
                        <img src="/placeholder.svg?height=300&width=250" alt="Book Cover" class="book-image">
                        <div class="book-content">
                            <h4 class="book-title">The Great Gatsby</h4>
                            <p class="book-author">by F. Scott Fitzgerald</p>
                            <span class="book-status status-available">Available</span>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="book-card">
                        <img src="/placeholder.svg?height=300&width=250" alt="Book Cover" class="book-image">
                        <div class="book-content">
                            <h4 class="book-title">Dune</h4>
                            <p class="book-author">by Frank Herbert</p>
                            <span class="book-status status-borrowed">Borrowed</span>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="book-card">
                        <img src="/placeholder.svg?height=300&width=250" alt="Book Cover" class="book-image">
                        <div class="book-content">
                            <h4 class="book-title">Gone Girl</h4>
                            <p class="book-author">by Gillian Flynn</p>
                            <span class="book-status status-available">Available</span>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="book-card">
                        <img src="/placeholder.svg?height=300&width=250" alt="Book Cover" class="book-image">
                        <div class="book-content">
                            <h4 class="book-title">The Hobbit</h4>
                            <p class="book-author">by J.R.R. Tolkien</p>
                            <span class="book-status status-available">Available</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-5">
                <button class="btn btn-cta">View Full Catalog</button>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <h2 class="cta-title">Ready to Transform Your Library?</h2>
            <p class="cta-description">Join thousands of libraries worldwide using our management system</p>
            <button class="btn btn-cta">Get Started Today</button>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h5 class="mb-3">
                        <i class="bi bi-book-fill me-2"></i>LibraryMS
                    </h5>
                    <p class="text-white-50">Modern library management system designed to streamline operations and enhance user experience.</p>
                </div>
                
                <div class="col-lg-2 col-md-4 mb-4 mb-lg-0">
                    <h6 class="mb-3">Quick Links</h6>
                    <ul class="footer-links">
                        <li><a href="#">Home</a></li>
                        <li><a href="#catalog">Catalog</a></li>
                        <li><a href="#features">Features</a></li>
                        <li><a href="#about">About</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-2 col-md-4 mb-4 mb-lg-0">
                    <h6 class="mb-3">Resources</h6>
                    <ul class="footer-links">
                        <li><a href="#">Documentation</a></li>
                        <li><a href="#">Support</a></li>
                        <li><a href="#">API</a></li>
                        <li><a href="#">Pricing</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-2 col-md-4 mb-4 mb-lg-0">
                    <h6 class="mb-3">Legal</h6>
                    <ul class="footer-links">
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms of Service</a></li>
                        <li><a href="#">Cookie Policy</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-2">
                    <h6 class="mb-3">Connect</h6>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-white-50"><i class="bi bi-facebook fs-5"></i></a>
                        <a href="#" class="text-white-50"><i class="bi bi-twitter fs-5"></i></a>
                        <a href="#" class="text-white-50"><i class="bi bi-linkedin fs-5"></i></a>
                        <a href="#" class="text-white-50"><i class="bi bi-instagram fs-5"></i></a>
                    </div>
                </div>
            </div>
            
            <hr class="my-4 bg-white opacity-25">
            
            <div class="text-center text-white-50">
                <p class="mb-0">&copy; 2025 LibraryMS. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
