<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Health Tips - Yopham</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2c7fb8;
            --secondary-color: #7fcdbb;
            --accent-color: #edf8b1;
            --nutrition-color: #41b6c4;
            --exercise-color: #2c7fb8;
            --mental-color: #253494;
            --prevention-color: #7fcdbb;
            --firstaid-color: #c7e9b4;
            --dark-color: #253237;
            --light-color: #f8f9fa;
        }
        
        body {
            background-color: #f5f7fa;
            color: #333;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.8rem;
        }
        
        .page-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 2.5rem 0;
            border-radius: 0 0 20px 20px;
            margin-bottom: 2rem;
        }
        
        .tip-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-radius: 12px;
            overflow: hidden;
            border-left: 5px solid var(--primary-color);
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            height: 100%;
        }
        
        .tip-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        
        .category-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            font-size: 0.75rem;
            padding: 5px 10px;
        }
        
        .category-nutrition {
            border-left-color: var(--nutrition-color);
        }
        
        .category-nutrition .category-badge {
            background-color: var(--nutrition-color);
        }
        
        .category-exercise {
            border-left-color: var(--exercise-color);
        }
        
        .category-exercise .category-badge {
            background-color: var(--exercise-color);
        }
        
        .category-mental {
            border-left-color: var(--mental-color);
        }
        
        .category-mental .category-badge {
            background-color: var(--mental-color);
        }
        
        .category-prevention {
            border-left-color: var(--prevention-color);
        }
        
        .category-prevention .category-badge {
            background-color: var(--prevention-color);
        }
        
        .category-firstaid {
            border-left-color: var(--firstaid-color);
        }
        
        .category-firstaid .category-badge {
            background-color: var(--firstaid-color);
            color: #333;
        }
        
        .category-general {
            border-left-color: var(--primary-color);
        }
        
        .category-general .category-badge {
            background-color: var(--primary-color);
        }
        
        .btn-category {
            border-radius: 30px;
            padding: 8px 20px;
            margin: 5px;
            transition: all 0.3s ease;
        }
        
        .btn-category.active {
            transform: scale(1.05);
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
        
        .search-box {
            position: relative;
        }
        
        .search-box i {
            position: absolute;
            left: 15px;
            top: 12px;
            color: #6c757d;
        }
        
        .search-box input {
            padding-left: 40px;
            border-radius: 30px;
        }
        
        .tip-image {
            height: 180px;
            object-fit: cover;
            width: 100%;
            border-radius: 8px;
            margin-bottom: 15px;
        }
        
        .no-results {
            text-align: center;
            padding: 3rem;
            color: #6c757d;
        }
        
        .no-results i {
            font-size: 4rem;
            margin-bottom: 1rem;
            color: #dee2e6;
        }
        
        footer {
            background-color: var(--dark-color);
            color: white;
            padding: 2rem 0;
            margin-top: 3rem;
        }
        
        .card-title {
            color: var(--dark-color);
            font-weight: 600;
            margin-bottom: 15px;
        }
        
        .card-text {
            color: #555;
            line-height: 1.6;
        }
        
        .tip-item {
            animation: fadeIn 0.5s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="fas fa-heartbeat me-2"></i>Yopham</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#">Diseases</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="#">Health Tips</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Medicines</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Symptom Checker</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">About</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="display-4">Health Tips & Advice</h1>
                    <p class="lead">Expert advice for maintaining good health and preventing diseases</p>
                </div>
                <div class="col-md-4 text-center">
                    <i class="fas fa-hand-holding-medical display-1 opacity-75"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-4">
        <!-- Category Filter -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex flex-wrap justify-content-center">
                    <button class="btn btn-primary btn-category active" data-category="all">
                        <i class="fas fa-th-large me-1"></i> All Tips
                    </button>
                    <button class="btn btn-outline-primary btn-category" data-category="nutrition">
                        <i class="fas fa-apple-alt me-1"></i> Nutrition
                    </button>
                    <button class="btn btn-outline-primary btn-category" data-category="exercise">
                        <i class="fas fa-running me-1"></i> Exercise
                    </button>
                    <button class="btn btn-outline-primary btn-category" data-category="mental">
                        <i class="fas fa-brain me-1"></i> Mental Health
                    </button>
                    <button class="btn btn-outline-primary btn-category" data-category="prevention">
                        <i class="fas fa-shield-virus me-1"></i> Prevention
                    </button>
                    <button class="btn btn-outline-primary btn-category" data-category="firstaid">
                        <i class="fas fa-first-aid me-1"></i> First Aid
                    </button>
                </div>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="row mb-5">
            <div class="col-md-8 mx-auto">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchTips" class="form-control form-control-lg" placeholder="Search health tips by title or content...">
                </div>
            </div>
        </div>

        <!-- Health Tips Grid -->
        <div class="row" id="tipsContainer">
            <!-- Health tips will be dynamically generated here -->
        </div>

        <!-- No Results Message -->
        <div id="noResults" class="no-results" style="display: none;">
            <i class="fas fa-search"></i>
            <h3>No health tips found</h3>
            <p>Try adjusting your search terms or select a different category</p>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5><i class="fas fa-heartbeat me-2"></i>Yopham</h5>
                    <p>Your trusted source for medical information and healthcare resources.</p>
                </div>
                <div class="col-md-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-light">Diseases Database</a></li>
                        <li><a href="#" class="text-light">Health Tips</a></li>
                        <li><a href="#" class="text-light">Medicine Finder</a></li>
                        <li><a href="#" class="text-light">Symptom Checker</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Contact Us</h5>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-envelope me-2"></i> info@yopham.com</li>
                        <li><i class="fas fa-phone me-2"></i> +1 (555) 123-4567</li>
                        <li><i class="fas fa-map-marker-alt me-2"></i> 123 Health St, Medical City</li>
                    </ul>
                </div>
            </div>
            <hr class="my-4 bg-light">
            <div class="text-center">
                <p>&copy; 2023 Yopham. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sample health tips data
        const healthTips = [
            {
                id: 1,
                title: "Stay Hydrated",
                content: "Drink at least 8 glasses of water daily. Proper hydration helps maintain body functions, improves skin health, and aids digestion. Carry a water bottle with you to remind yourself to drink regularly.",
                category: "nutrition",
                image: "water.jpg",
                created_at: "2023-10-15"
            },
            {
                id: 2,
                title: "Regular Exercise",
                content: "Aim for 30 minutes of moderate exercise daily. This can include walking, swimming, or cycling to improve cardiovascular health. Mix cardio, strength training, and flexibility exercises for best results.",
                category: "exercise",
                image: "exercise.jpg",
                created_at: "2023-10-12"
            },
            {
                id: 3,
                title: "Practice Mindfulness",
                content: "Take 10 minutes daily for meditation or deep breathing exercises to reduce stress and improve mental clarity. Mindfulness can help lower blood pressure and improve sleep quality.",
                category: "mental",
                image: "mindfulness.jpg",
                created_at: "2023-10-10"
            },
            {
                id: 4,
                title: "Wash Hands Regularly",
                content: "Proper hand washing with soap for 20 seconds helps prevent the spread of germs and infections. Wash before eating, after using the restroom, and when returning home.",
                category: "prevention",
                image: "handwash.jpg",
                created_at: "2023-10-08"
            },
            {
                id: 5,
                title: "Eat Balanced Meals",
                content: "Include fruits, vegetables, whole grains, and lean proteins in your diet for optimal nutrition and energy. Try to eat a rainbow of colorful fruits and vegetables each day.",
                category: "nutrition",
                image: "balanced-diet.jpg",
                created_at: "2023-10-05"
            },
            {
                id: 6,
                title: "Basic First Aid Knowledge",
                content: "Learn basic first aid procedures like CPR and how to treat minor wounds. This knowledge can save lives in emergencies. Consider taking a certified first aid course.",
                category: "firstaid",
                image: "firstaid.jpg",
                created_at: "2023-10-01"
            },
            {
                id: 7,
                title: "Get Enough Sleep",
                content: "Aim for 7-9 hours of quality sleep each night. Good sleep improves memory, mood, and immune function. Establish a regular sleep schedule and create a relaxing bedtime routine.",
                category: "mental",
                image: "sleep.jpg",
                created_at: "2023-09-28"
            },
            {
                id: 8,
                title: "Limit Processed Foods",
                content: "Reduce consumption of processed foods high in sugar, salt, and unhealthy fats. Opt for whole foods instead to improve overall health and reduce disease risk.",
                category: "nutrition",
                image: "processed-food.jpg",
                created_at: "2023-09-25"
            },
            {
                id: 9,
                title: "Wear Sunscreen Daily",
                content: "Protect your skin from harmful UV rays by applying sunscreen with at least SPF 30, even on cloudy days. This helps prevent skin cancer and premature aging.",
                category: "prevention",
                image: "sunscreen.jpg",
                created_at: "2023-09-22"
            },
            {
                id: 10,
                title: "Strength Training Benefits",
                content: "Incorporate strength training 2-3 times per week to build muscle, strengthen bones, and boost metabolism. You can use weights, resistance bands, or bodyweight exercises.",
                category: "exercise",
                image: "strength-training.jpg",
                created_at: "2023-09-18"
            },
            {
                id: 11,
                title: "Manage Stress Effectively",
                content: "Find healthy ways to manage stress such as exercise, hobbies, or talking to friends. Chronic stress can negatively impact both physical and mental health.",
                category: "mental",
                image: "stress-management.jpg",
                created_at: "2023-09-15"
            },
            {
                id: 12,
                title: "Know Emergency Numbers",
                content: "Keep important emergency numbers handy and know when to call for help. This includes poison control, your doctor, and local emergency services.",
                category: "firstaid",
                image: "emergency.jpg",
                created_at: "2023-09-12"
            }
        ];

        // Function to render health tips
        function renderHealthTips(tipsList) {
            const container = document.getElementById('tipsContainer');
            const noResults = document.getElementById('noResults');
            
            if (tipsList.length === 0) {
                container.innerHTML = '';
                noResults.style.display = 'block';
                return;
            }
            
            noResults.style.display = 'none';
            
            container.innerHTML = tipsList.map(tip => {
                const date = new Date(tip.created_at);
                const formattedDate = date.toLocaleDateString('en-US', { 
                    year: 'numeric', 
                    month: 'short', 
                    day: 'numeric' 
                });
                
                // For demonstration, we'll use placeholder images based on category
                const placeholderImages = {
                    nutrition: 'https://images.unsplash.com/photo-1490818387583-1baba5e638af?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                    exercise: 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                    mental: 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                    prevention: 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                    firstaid: 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'
                };
                
                const imageSrc = placeholderImages[tip.category] || 'https://images.unsplash.com/photo-1505751172876-fa1923c5c528?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80';
                
                return `
                    <div class="col-md-6 col-lg-4 mb-4 tip-item" data-category="${tip.category}">
                        <div class="card tip-card h-100 category-${tip.category}">
                            <div class="card-body position-relative">
                                <span class="badge category-badge text-white">${tip.category.charAt(0).toUpperCase() + tip.category.slice(1)}</span>
                                <img src="${imageSrc}" class="tip-image" alt="${tip.title}">
                                <h5 class="card-title">${tip.title}</h5>
                                <p class="card-text">${tip.content}</p>
                            </div>
                            <div class="card-footer text-muted">
                                <small><i class="far fa-calendar me-1"></i> Posted on: ${formattedDate}</small>
                            </div>
                        </div>
                    </div>
                `;
            }).join('');
        }

        // Category filter functionality
        document.querySelectorAll('.btn-category').forEach(button => {
            button.addEventListener('click', function() {
                // Update active button
                document.querySelectorAll('.btn-category').forEach(btn => {
                    btn.classList.remove('active', 'btn-primary');
                    btn.classList.add('btn-outline-primary');
                });
                
                this.classList.remove('btn-outline-primary');
                this.classList.add('active', 'btn-primary');
                
                const category = this.getAttribute('data-category');
                filterTips(category);
            });
        });

        // Search functionality
        document.getElementById('searchTips').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            filterTipsBySearch(searchTerm);
        });

        function filterTips(category) {
            const tips = document.querySelectorAll('.tip-item');
            const searchTerm = document.getElementById('searchTips').value.toLowerCase();
            
            tips.forEach(tip => {
                const tipCategory = tip.getAttribute('data-category');
                const title = tip.querySelector('.card-title').textContent.toLowerCase();
                const content = tip.querySelector('.card-text').textContent.toLowerCase();
                
                const categoryMatch = category === 'all' || tipCategory === category;
                const searchMatch = searchTerm === '' || title.includes(searchTerm) || content.includes(searchTerm);
                
                if (categoryMatch && searchMatch) {
                    tip.style.display = 'block';
                } else {
                    tip.style.display = 'none';
                }
            });
            
            // Show no results message if needed
            const visibleTips = document.querySelectorAll('.tip-item[style="display: block"]');
            const noResults = document.getElementById('noResults');
            
            if (visibleTips.length === 0) {
                noResults.style.display = 'block';
            } else {
                noResults.style.display = 'none';
            }
        }

        function filterTipsBySearch(searchTerm) {
            const activeCategory = document.querySelector('.btn-category.active').getAttribute('data-category');
            filterTips(activeCategory);
        }

        // Initialize the page with all tips
        document.addEventListener('DOMContentLoaded', function() {
            renderHealthTips(healthTips);
        });
    </script>
</body>
</html>