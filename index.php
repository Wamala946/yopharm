<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YoPHAM - Your Online Pharmacy & Medical Services</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #008068;
            --primary-light: #00a082;
            --primary-dark: #006d56;
            --text-dark: #333333;
            --text-light: #666666;
            --background: #f8f9fa;
            --white: #ffffff;
            --shadow: 0 4px 16px rgba(0,0,0,0.08);
            --shadow-hover: 0 8px 32px rgba(0,0,0,0.15);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: var(--white);
            font-family: 'Roboto', Arial, sans-serif;
            color: var(--text-dark);
            line-height: 1.6;
        }
        
        /* Header Styles */
        header {
            background: var(--white);
            box-shadow: var(--shadow);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .header-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--primary-color);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .logo i {
            font-size: 1.6rem;
        }
        
        .location {
            color: var(--primary-color);
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .user-profile {
            font-size: 0.95rem;
            color: var(--text-dark);
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .logout {
            color: #dc3545;
            text-decoration: none;
            font-weight: 500;
        }
        
        /* Hero Section */
        .hero {
            position: relative;
            height: 400px;
            background: linear-gradient(rgba(255,255,255,0.9), rgba(255,255,255,0.85)), 
                        url('https://images.unsplash.com/photo-1631549916768-4119b2e5f926?ixlib=rb-1.2.1') center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 0 20px;
        }
        
        .hero-content {
            max-width: 800px;
        }
        
        .hero h1 {
            color: var(--primary-color);
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .hero p {
            color: var(--text-light);
            font-size: 1.2rem;
            margin-bottom: 2rem;
        }
        
        /* Main Navigation */
        .main-nav {
            background: var(--white);
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            padding: 15px 0;
        }
        
        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: center;
            gap: 30px;
        }
        
        .nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-decoration: none;
            transition: transform 0.3s;
        }
        
        .nav-item:hover {
            transform: translateY(-5px);
        }
        
        .nav-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, var(--primary-light), var(--primary-color));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 1.8rem;
            margin-bottom: 8px;
            box-shadow: var(--shadow);
            transition: all 0.3s;
        }
        
        .nav-item:hover .nav-icon {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            box-shadow: var(--shadow-hover);
        }
        
        .nav-label {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--primary-color);
            text-align: center;
        }
        
        /* Search Section */
        .search-section {
            padding: 40px 20px;
            background: var(--background);
        }
        
        .search-container {
            max-width: 800px;
            margin: 0 auto;
            background: var(--white);
            padding: 25px;
            border-radius: 12px;
            box-shadow: var(--shadow);
        }
        
        .search-box {
            position: relative;
        }
        
        .search-icon {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-light);
            font-size: 1.2rem;
        }
        
        .search-input {
            width: 100%;
            padding: 18px 20px 18px 50px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s ease;
            font-family: 'Roboto', sans-serif;
        }
        
        .search-input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(0, 160, 130, 0.1);
            outline: none;
        }
        
        /* Category Grid */
        .categories-section {
            padding: 60px 20px;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .section-title {
            text-align: center;
            color: var(--primary-color);
            font-size: 1.8rem;
            font-weight: 600;
            margin-bottom: 40px;
        }
        
        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 30px;
            justify-items: center;
        }
        
        .category-item {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-decoration: none;
            transition: transform 0.3s;
        }
        
        .category-item:hover {
            transform: translateY(-5px);
        }
        
        .category-icon {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, var(--primary-light), var(--primary-color));
            border-radius: 50%;
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: var(--white);
            margin-bottom: 15px;
            transition: all 0.3s;
        }
        
        .category-item:hover .category-icon {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            box-shadow: var(--shadow-hover);
        }
        
        .category-name {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--primary-color);
            text-align: center;
        }
        
        /* Together Section */
        .together-section {
            padding: 60px 20px;
            background: var(--background);
            text-align: center;
        }
        
        .together-title {
            color: var(--primary-color);
            font-size: 1.8rem;
            font-weight: 600;
            margin-bottom: 40px;
        }
        
        .opportunities-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .opportunity-card {
            background: var(--white);
            padding: 30px;
            border-radius: 12px;
            box-shadow: var(--shadow);
            transition: transform 0.3s;
        }
        
        .opportunity-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
        }
        
        .opportunity-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-light), var(--primary-color));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: var(--white);
            margin: 0 auto 20px;
        }
        
        .opportunity-title {
            color: var(--primary-color);
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 15px;
        }
        
        .opportunity-description {
            color: var(--text-light);
            margin-bottom: 20px;
        }
        
        .register-btn {
            display: inline-block;
            background: var(--primary-color);
            color: var(--white);
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
            transition: background 0.3s;
        }
        
        .register-btn:hover {
            background: var(--primary-dark);
        }
        
        /* Footer */
        .footer {
            background: #2c3e50;
            color: var(--white);
            padding: 60px 20px 20px;
        }
        
        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }
        
        .footer-section h3 {
            font-size: 1.3rem;
            margin-bottom: 15px;
            color: var(--white);
        }
        
        .footer-section h4 {
            font-size: 1.1rem;
            margin-bottom: 15px;
            color: #bdc3c7;
        }
        
        .footer-section ul {
            list-style: none;
        }
        
        .footer-section li {
            margin-bottom: 10px;
        }
        
        .footer-section a {
            color: #bdc3c7;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .footer-section a:hover {
            color: var(--white);
        }
        
        .app-downloads {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        
        .app-store-btn {
            display: inline-block;
            background: #34495e;
            color: var(--white);
            padding: 10px 15px;
            border-radius: 6px;
            text-decoration: none;
            transition: background 0.3s;
            text-align: center;
        }
        
        .app-store-btn:hover {
            background: var(--primary-color);
        }
        
        .footer-bottom {
            max-width: 1200px;
            margin: 0 auto;
            padding-top: 20px;
            border-top: 1px solid #34495e;
            text-align: center;
            color: #bdc3c7;
        }
        
        /* Responsive Styles */
        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
                gap: 15px;
            }
            
            .hero {
                height: 300px;
            }
            
            .hero h1 {
                font-size: 2rem;
            }
            
            .hero p {
                font-size: 1rem;
            }
            
            .nav-container {
                gap: 15px;
            }
            
            .nav-icon {
                width: 60px;
                height: 60px;
                font-size: 1.5rem;
            }
            
            .category-icon {
                width: 100px;
                height: 100px;
                font-size: 2rem;
            }
            
            .category-name {
                font-size: 1rem;
            }
        }
        
        @media (max-width: 480px) {
            .nav-container {
                flex-wrap: wrap;
                gap: 10px;
            }
            
            .nav-item {
                width: 45%;
            }
            
            .category-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 20px;
            }
            
            .category-icon {
                width: 80px;
                height: 80px;
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="header-container">
            <a href="#" class="logo">
                <i class="fas fa-pills"></i> YoPHAM
            </a>
            <div class="location">
                <i class="fas fa-map-marker-alt"></i>
                <span>Serving Diplomatic Rise, 7A</span>
            </div>
            <div class="user-profile">
                <span>Welcome, User</span>
                <a href="logout.php" class="logout">Logout</a>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Welcome to YoPHAM</h1>
            <p>Your trusted online pharmacy and medical services platform. Fast delivery, expert advice, and the best prices in town.</p>
        </div>
    </section>

    <!-- Main Navigation -->
    <nav class="main-nav">
        <div class="nav-container">
            <a href="phamacy.php" class="nav-item">
                <div class="nav-icon">
                    <i class="fas fa-prescription-bottle"></i>
                </div>
                <div class="nav-label">Our Pharmacy</div>
            </a>
            <a href="consult.php" class="nav-item">
                <div class="nav-icon">
                    <i class="fas fa-user-md"></i>
                </div>
                <div class="nav-label">Consult a Doctor</div>
            </a>
            <a href="check.php" class="nav-item">
                <div class="nav-icon">
                    <i class="fas fa-stethoscope"></i>
                </div>
                <div class="nav-label">Symptom Checker</div>
            </a>
            <a href="disease_info.php" class="nav-item">
                <div class="nav-icon">
                    <i class="fas fa-file-medical"></i>
                </div>
                <div class="nav-label">Disease Info</div>
            </a>
            <a href="health_tips.php" class="nav-item">
                <div class="nav-icon">
                    <i class="fas fa-heartbeat"></i>
                </div>
                <div class="nav-label">Health Tips</div>
            </a>
            <a href="emergency.php" class="nav-item">
                <div class="nav-icon">
                    <i class="fas fa-ambulance"></i>
                </div>
                <div class="nav-label">Emergency</div>
            </a>
        </div>
    </nav>

    <!-- Search Section -->
    <section class="search-section">
        <div class="search-container">
            <div class="search-box">
                <i class="fas fa-search search-icon"></i>
                <input type="text" class="search-input" placeholder="Search medicines, symptoms, or health info..." id="searchInput">
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="categories-section">
        <h2 class="section-title">Our Services</h2>
        <div class="category-grid">
            <a href="pharmacy.php" class="category-item">
                <div class="category-icon">
                    <i class="fas fa-prescription-bottle"></i>
                </div>
                <div class="category-name">Our Pharmacy</div>
            </a>
            <a href="consult.php" class="category-item">
                <div class="category-icon">
                    <i class="fas fa-user-md"></i>
                </div>
                <div class="category-name">Consult a Doctor</div>
            </a>
            <a href="check.php" class="category-item">
                <div class="category-icon">
                    <i class="fas fa-stethoscope"></i>
                </div>
                <div class="category-name">Symptom Checker</div>
            </a>
            <a href="disease_info.php" class="category-item">
                <div class="category-icon">
                    <i class="fas fa-file-medical"></i>
                </div>
                <div class="category-name">Disease Info</div>
            </a>
            <a href="health_tips.php" class="category-item">
                <div class="category-icon">
                    <i class="fas fa-heartbeat"></i>
                </div>
                <div class="category-name">Health Tips</div>
            </a>
            <a href="emergency.php" class="category-item">
                <div class="category-icon">
                    <i class="fas fa-ambulance"></i>
                </div>
                <div class="category-name">Emergency</div>
            </a>
        </div>
    </section>

    <!-- Together Section -->
    <section class="together-section">
        <h2 class="together-title">Let's do it together</h2>
        <div class="opportunities-grid">
            <div class="opportunity-card">
                <div class="opportunity-icon">
                    <i class="fas fa-motorcycle"></i>
                </div>
                <h3 class="opportunity-title">Become a rider</h3>
                <p class="opportunity-description">Enjoy flexibility, freedom and competitive earnings by delivering through YoPHAM.</p>
                <a href="rider_registration.php" class="register-btn">Register here</a>
            </div>
            
            <div class="opportunity-card">
                <div class="opportunity-icon">
                    <i class="fas fa-handshake"></i>
                </div>
                <h3 class="opportunity-title">Become a partner</h3>
                <p class="opportunity-description">Grow with YoPHAM! Our technology and user base can help you boost sales and unlock new opportunities.</p>
                <a href="partner_registration.php" class="register-btn">Register here</a>
            </div>
            
            <div class="opportunity-card">
                <div class="opportunity-icon">
                    <i class="fas fa-briefcase"></i>
                </div>
                <h3 class="opportunity-title">Careers</h3>
                <p class="opportunity-description">Ready for an exciting new challenge? If you're ambitious, humble, and love working with others, then we want to hear from you!</p>
                <a href="careers.php" class="register-btn">Register here</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3>YoPHAM</h3>
                <h4>Let's do it together</h4>
                <ul>
                    <li><a href="careers.php">Careers</a></li>
                    <li><a href="partner_registration.php">YoPHAM for Partners</a></li>
                    <li><a href="rider_registration.php">Couriers</a></li>
                    <li><a href="#">YoPHAM Business</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h3>Links of interest</h3>
                <ul>
                    <li><a href="#">About us</a></li>
                    <li><a href="#">FAQ</a></li>
                    <li><a href="#">YoPHAM Prime</a></li>
                    <li><a href="#">Blog</a></li>
                    <li><a href="#">Contact us</a></li>
                    <li><a href="#">Security</a></li>
                    <li><a href="#">Profile</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h3>Follow us</h3>
                <ul>
                    <li><a href="#">Instagram</a></li>
                    <li><a href="#">TikTok</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h3>Download App</h3>
                <div class="app-downloads">
                    <a href="#" class="app-store-btn">App Store</a>
                    <a href="#" class="app-store-btn">Google Play</a>
                </div>
                <br>
                <ul>
                    <li><a href="#">Configure the cookies</a></li>
                    <li><a href="#">Terms & Conditions</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Cookies Policy</a></li>
                    <li><a href="#">Compliance</a></li>
                </ul>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; 2025 YoPHAM. All rights reserved.</p>
        </div>
    </footer>

    <script>
        // Search functionality
        document.getElementById('searchInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                const query = this.value;
                if (query.trim()) {
                    alert(`Searching for: ${query}`);
                    // In a real implementation, this would redirect to search results
                    // window.location.href = `search.php?q=${encodeURIComponent(query)}`;
                }
            }
        });

        // Simple entrance animations
        document.addEventListener('DOMContentLoaded', function() {
            const categoryItems = document.querySelectorAll('.category-item');
            categoryItems.forEach((item, index) => {
                item.style.opacity = '0';
                item.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    item.style.transition = 'all 0.5s ease';
                    item.style.opacity = '1';
                    item.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });
    </script>
</body>
</html>