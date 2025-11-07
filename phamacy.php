<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pharmacies & Beauty - YoPHAM</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        body {
            background: #fff;
            font-family: 'Roboto', Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        /* Hero Section */
        .hero {
            position: relative;
            height: 320px;
            background: linear-gradient(rgba(0,160,130,0.10), rgba(0,160,130,0.18)), 
                        url('img/5.jpg') center/cover;
            color: #008068;
            overflow: hidden;
        }
        .hero::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 150px;
            background: linear-gradient(transparent, #f8f9fa);
        }
        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 1100px;
            margin: 0 auto;
            padding: 60px 20px;
            text-align: center;
        }
        .hero-content h2 {
            color: #008068;
            font-size: 2.2rem;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 0.7rem;
        }
        .hero-content p {
            color: #333;
            font-size: 1.1rem;
            font-weight: 500;
            max-width: 600px;
            margin: 0 auto 1.2rem auto;
        }
        /* Menu Buttons */
        .nav-buttons {
            display: flex;
            gap: 18px;
            align-items: center;
            margin-bottom: 15px;
            justify-content: center;
        }
        .menu-item {
            width: 54px;
            height: 54px;
            background: linear-gradient(135deg, #00a082, #008068);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.7rem;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 4px 16px rgba(0,160,130,0.13);
            transition: background 0.3s, transform 0.3s, box-shadow 0.3s;
            border: 3px solid #fff;
            position: relative;
        }
        .menu-item:hover, .menu-item.active {
            background: linear-gradient(135deg, #008068, #006d56);
            transform: scale(1.12) translateY(-4px);
            box-shadow: 0 8px 32px rgba(0,160,130,0.22);
        }
        .menu-item span {
            font-size: 1.5rem;
        }
        /* Enhanced Search Bar */
        .search-section {
            margin-top: -100px;
            padding: 0 20px;
            position: relative;
            z-index: 3;
        }
        .search-container {
            background: white;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px 30px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .search-input-wrapper {
            position: relative;
            margin-top: 5px;
        }
        .search-icon {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
        }
        .search-input {
            width: 100%;
            padding: 20px 20px 20px 50px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        .search-input:focus {
            border-color: #00a082;
            box-shadow: 0 0 0 4px rgba(0, 160, 130, 0.1);
        }
        /* Category Pills */
        .categories-wrapper {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .categories-scroll {
            display: flex;
            gap: 15px;
            overflow-x: auto;
            padding: 10px 0;
            scrollbar-width: none;
        }
        .categories-scroll::-webkit-scrollbar {
            display: none;
        }
        .category-pill {
            padding: 8px 20px;
            background: white;
            border: 1px solid #e0e0e0;
            border-radius: 25px;
            white-space: nowrap;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .category-pill:hover,
        .category-pill.active {
            background: #00a082;
            color: white;
            border-color: transparent;
        }
        /* Store Cards */
        .stores-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 24px;
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .store-card {
            text-decoration: none;
            display: block;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            transition: transform 0.2s cubic-bezier(0.4, 0, 0.2, 1), 
                        box-shadow 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            border: 1px solid #eee;
        }
        .store-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.12);
        }
        .store-image-wrapper {
            position: relative;
            overflow: hidden;
            height: 200px;
        }
        .store-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(255,255,255,0.95);
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            color: #00a082;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transform: translateY(0);
            transition: transform 0.3s ease;
        }
        .store-badge.premium {
            background: linear-gradient(135deg, #FFD700, #FFA500);
            color: white;
        }
        .store-card:hover .store-badge {
            transform: translateY(-3px);
        }
        .store-info {
            padding: 16px;
            background: white;
            border-top: 1px solid #eee;
        }
        .store-name {
            color: #333;
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 8px;
            text-decoration: none;
        }
        .store-description {
            color: #666;
            font-size: 14px;
            line-height: 1.4;
            margin-bottom: 12px;
        }
        .store-address {
            color: #666;
            font-size: 13px;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .store-meta {
            display: flex;
            gap: 16px;
            color: #666;
            font-size: 13px;
        }
        .meta-item {
            display: flex;
            align-items: center;
            gap: 4px;
        }
        @media (max-width: 768px) {
            .hero {
                height: 220px;
            }
            .hero-content h2 {
                font-size: 1.3rem;
            }
            .stores-grid {
                grid-template-columns: 1fr;
            }
            .search-container {
                margin: 0 15px;
            }
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <section class="hero">
        <div style="position:absolute;top:0;left:0;right:0;bottom:0;z-index:1; background: linear-gradient(135deg,rgba(255,255,255,0.85) 60%,rgba(0,160,130,0.08) 100%);"></div>
        <div class="hero-content">
            <h2>Pharmacy & Beauty</h2>
            <p>
                Find trusted pharmacies, premium partners, and health products near you. Fast delivery, expert advice, and the best prices in town.
            </p>
            <div style="margin-top:1.2rem;">
                <!-- Optionally, add a call-to-action button here -->
            </div>
        </div>
    </section>

    <!-- Search Section -->
    <section class="search-section">
        <div class="search-container">
            <div class="nav-buttons">
                <div style="display: flex; flex-direction: column; align-items: center;">
                    <a href="index.php" class="menu-item" title="Home">
                        <span>🏠</span>
                    </a>
                    <div class="menu-label" style="font-size:0.85rem; font-weight:600; color:#008068; margin-top:4px;">Home</div>
                </div>
                <div style="display: flex; flex-direction: column; align-items: center;">
                    <a href="consult.php" class="menu-item" title="Consult a Doctor">
                        <span>👨‍⚕️</span>
                    </a>
                    <div class="menu-label" style="font-size:0.85rem; font-weight:600; color:#008068; margin-top:4px;">Consult a Doctor</div>
                </div>
            </div>
            <div class="search-input-wrapper">
                <svg class="search-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <input type="text" class="search-input" placeholder="Search for pharmacies near you..." id="searchInput">
            </div>
        </div>
    </section>

    <!-- Categories -->
    <div class="categories-wrapper">
        <div class="categories-scroll">
            <button class="category-pill active">All Pharmacies</button>
            <button class="category-pill">24/7 Open</button>
            <button class="category-pill">Top Rated</button>
            <button class="category-pill">Nearest</button>
            <button class="category-pill">Premium Partners</button>
        </div>
    </div>

    <!-- Store Grid -->
    <div class="stores-grid" id="storesGrid"></div>

    <script>
const pharmacies = [
    {
        id: 1,
        name: "Guardian Pharmacy Diplomatic",
        image: "img/2.jpg",
        rating: 4.8,
        reviews: 500,
        deliveryTime: "15-25",
        distance: 2.5,
        categories: ["24/7", "Premium Partners"],
        description: "Your trusted healthcare partner",
        address: "Diplomatic Rise, Plot 7A"
    },
    {
        id: 2,
        name: "Vine Pharmacy Kololo",
        image: "img/1.jpg",
        rating: 4.6,
        reviews: 320,
        deliveryTime: "20-30",
        distance: 3.1,
        categories: ["Top Rated"],
        description: "Quality healthcare solutions",
        address: "Kololo Hill Drive"
    },
    {
        id: 3,
        name: "Metroplex Pharmacy",
        image: "img/3.jpg",
        rating: 4.7,
        reviews: 450,
        deliveryTime: "25-35",
        distance: 1.8,
        categories: ["24/7", "Top Rated"],
        description: "Complete healthcare center",
        address: "Metroplex Shopping Mall"
    },
    {
        id: 4,
        name: "MedPoint Pharmacy Nakasero",
        image: "img/4.jpg",
        rating: 4.9,
        reviews: 680,
        deliveryTime: "10-20",
        distance: 1.2,
        categories: ["Premium Partners", "Top Rated"],
        description: "Premium healthcare services in the heart of Kampala",
        address: "Plot 14, Nakasero Road"
    },
    {
        id: 5,
        name: "First Choice Pharmacy Ntinda",
        image: "img/5.jpg",
        rating: 4.7,
        reviews: 420,
        deliveryTime: "20-35",
        distance: 4.5,
        categories: ["24/7"],
        description: "Your neighborhood pharmacy with personalized care",
        address: "Ntinda Trading Center"
    },
    {
        id: 6,
        name: "Wellness Pharmacy Bugolobi",
        image: "img/6.jpg",
        rating: 4.8,
        reviews: 550,
        deliveryTime: "15-30",
        distance: 3.8,
        categories: ["Premium Partners"],
        description: "Modern pharmacy with holistic healthcare approach",
        address: "Bugolobi Village Mall"
    },
    {
        id: 7,
        name: "LifeCare Pharmacy Acacia",
        image: "img/7.jpg",
        rating: 4.6,
        reviews: 280,
        deliveryTime: "25-40",
        distance: 5.2,
        categories: ["Top Rated"],
        description: "Specialized in prescription medications",
        address: "Acacia Mall, Kisementi"
    },
    {
        id: 8,
        name: "Royal Pharmacy Muyenga",
        image: "img/8.jpg",
        rating: 4.9,
        reviews: 720,
        deliveryTime: "15-25",
        distance: 2.9,
        categories: ["Premium Partners", "24/7"],
        description: "Elite healthcare provider with premium services",
        address: "Tank Hill Road, Muyenga"
    },
    {
        id: 9,
        name: "Care Plus Pharmacy Wandegeya",
        image: "img/9.jpg",
        rating: 4.5,
        reviews: 380,
        deliveryTime: "20-35",
        distance: 3.4,
        categories: ["24/7"],
        description: "Student-friendly pharmacy with affordable prices",
        address: "Wandegeya Market Area"
    },
    {
        id: 10,
        name: "MediCare Pharmacy Bukoto",
        image: "img/10.jpg",
        rating: 4.7,
        reviews: 480,
        deliveryTime: "15-30",
        distance: 4.1,
        categories: ["Top Rated"],
        description: "Comprehensive healthcare solutions",
        address: "Bukoto Street"
    },
    {
        id: 11,
        name: "Green Cross Pharmacy Nakawa",
        image: "img/8.jpg",
        rating: 4.6,
        reviews: 290,
        deliveryTime: "25-40",
        distance: 6.3,
        categories: ["24/7"],
        description: "Your trusted pharmaceutical partner",
        address: "Nakawa Business Park"
    },
    {
        id: 12,
        name: "Mayfair Pharmacy Garden City",
        image: "img/3.jpg",
        rating: 4.8,
        reviews: 610,
        deliveryTime: "10-25",
        distance: 1.5,
        categories: ["Premium Partners", "Top Rated"],
        description: "Premium pharmacy in the heart of the city",
        address: "Garden City Mall"
    },
    {
        id: 13,
        name: "Unity Pharmacy Mengo",
        image: "img/5.jpg",
        rating: 4.5,
        reviews: 340,
        deliveryTime: "20-35",
        distance: 3.7,
        categories: ["24/7"],
        description: "Community-focused healthcare provider",
        address: "Mengo Hospital Road"
    }
];

// Enhanced rendering function with filtering
function renderPharmacies(stores, category = 'All Pharmacies') {
    const container = document.getElementById('storesGrid');
    const filteredStores = category === 'All Pharmacies' 
        ? stores 
        : stores.filter(store => store.categories.includes(category));

    container.innerHTML = filteredStores.map(store => `
        <a href="${store.name === 'Guardian Pharmacy Diplomatic' ? 'guardian.php' : '#'}" 
           class="store-card animate__animated animate__fadeIn">
            <div class="store-image-wrapper">
                <img src="${store.image}" alt="${store.name}" class="store-image">
                ${store.categories.includes('24/7') 
                    ? '<span class="store-badge">🕒 Open 24/7</span>' 
                    : ''}
                ${store.categories.includes('Premium Partners') 
                    ? '<span class="store-badge premium">⭐ Premium Partner</span>' 
                    : ''}
            </div>
            <div class="store-info">
                <h2 class="store-name">${store.name}</h2>
                <p class="store-description">${store.description}</p>
                <div class="store-address">📍 ${store.address}</div>
                <div class="store-meta">
                    <div class="meta-item">
                        <span class="rating">⭐ ${store.rating}</span>
                        <span class="rating-count">(${store.reviews}+)</span>
                    </div>
                    <div class="meta-item">
                        <span>🕒 ${store.deliveryTime} min</span>
                    </div>
                    <div class="meta-item">
                        <span>📍 ${store.distance} km</span>
                    </div>
                </div>
            </div>
        </a>
    `).join('');
}

// Enhanced search functionality
document.getElementById('searchInput').addEventListener('input', (e) => {
    const searchTerm = e.target.value.toLowerCase();
    const filteredPharmacies = pharmacies.filter(pharmacy => 
        pharmacy.name.toLowerCase().includes(searchTerm) ||
        pharmacy.description.toLowerCase().includes(searchTerm) ||
        pharmacy.address.toLowerCase().includes(searchTerm)
    );
    renderPharmacies(filteredPharmacies);
});

// Enhanced category filtering
document.querySelectorAll('.category-pill').forEach(pill => {
    pill.addEventListener('click', () => {
        document.querySelector('.category-pill.active').classList.remove('active');
        pill.classList.add('active');
        renderPharmacies(pharmacies, pill.textContent.trim());
    });
});

// Initial render
document.addEventListener('DOMContentLoaded', () => {
    renderPharmacies(pharmacies);
});
</script>
</body>
</html>