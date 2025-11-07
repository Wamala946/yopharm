<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guardian Pharmacy - YoPHAM</title>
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
                        url('images/guardian-banner.jpg') center/cover;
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
        .nav-buttons {
            display: flex;
            gap: 18px;
            align-items: center;
            margin-bottom: 15px;
            justify-content: center;
        }
        .menu-group {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .menu-item {
            width: 62px;
            height: 62px;
            background: linear-gradient(135deg, #00a082, #008068);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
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
        .menu-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #008068;
            text-align: center;
            margin-top: 0.5rem;
            letter-spacing: 0.5px;
        }
        /* Search Bar */
        .search-section {
            margin-top: 30px;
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
        /* Products Grid */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 24px;
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .product-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            transition: transform 0.2s cubic-bezier(0.4, 0, 0.2, 1), 
                        box-shadow 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid #eee;
        }
        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.12);
        }
        .product-image {
            width: 100%;
            height: 160px;
            object-fit: cover;
            background-color: #f5f5f5;
        }
        .product-info {
            padding: 16px;
        }
        .product-name {
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 8px;
            color: #1a1a1a;
        }
        .product-price {
            font-size: 16px;
            font-weight: 600;
            color: #00a082;
            margin-bottom: 12px;
        }
        .add-to-cart {
            width: 100%;
            padding: 10px;
            background: #00a082;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .add-to-cart:hover {
            background: #008068;
        }
        /* Toast notification */
        .toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #00a082;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            display: flex;
            align-items: center;
            gap: 10px;
            transform: translateY(100px);
            opacity: 0;
            transition: all 0.3s ease;
            z-index: 1000;
        }
        .toast.show {
            transform: translateY(0);
            opacity: 1;
        }
        /* Responsive Design */
        @media (max-width: 768px) {
            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            }
            .hero {
                height: 180px;
            }
            .hero-content h2 {
                font-size: 1.1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <section class="hero">
        <div style="position:absolute;top:0;left:0;right:0;bottom:0;z-index:1; background: linear-gradient(135deg,rgba(255,255,255,0.85) 60%,rgba(0,160,130,0.08) 100%);"></div>
        <div class="hero-content">
            <h2>Guardian Pharmacy</h2>
            <p>
                Trusted medicines, personal care, and wellness products. Fast delivery, expert advice, and 24/7 service.
            </p>
            <div class="nav-buttons">
                <div class="menu-group">
                    <a href="index.php" class="menu-item" title="Home">
                        <span>🏠</span>
                    </a>
                    <div class="menu-label">Home</div>
                </div>
                <div class="menu-group">
                    <a href="phamacy.php" class="menu-item" title="Pharmacy">
                        <span>💊</span>
                    </a>
                    <div class="menu-label">Pharmacy</div>
                </div>
                <div class="menu-group">
                    <a href="consult.php" class="menu-item" title="Consult a Doctor">
                        <span>👨‍⚕️</span>
                    </a>
                    <div class="menu-label">Consult</div>
                </div>
                <div class="menu-group">
                    <a href="cart.php" class="menu-item" title="Cart">
                        <span>🛒</span>
                    </a>
                    <div class="menu-label">Cart (<span id="cartCount">0</span>)</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Search Section -->
    <section class="search-section">
        <div class="search-container">
            <div class="search-input-wrapper">
                <svg class="search-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <input type="text" class="search-input" placeholder="Search for medicines..." id="searchInput">
            </div>
        </div>
    </section>

    <!-- Categories Pills -->
    <div class="categories-wrapper">
        <div class="categories-scroll">
            <button class="category-pill active">All Medicines</button>
            <button class="category-pill">Prescription</button>
            <button class="category-pill">OTC</button>
            <button class="category-pill">Personal Care</button>
            <button class="category-pill">Wellness</button>
            <button class="category-pill">Devices</button>
        </div>
    </div>

    <!-- Products Grid -->
    <div class="products-grid" id="productsGrid"></div>

    <script>
        // Sample product data with realistic medicine names and images
        const products = [
            {
                id: 1,
                name: 'Paracetamol 500mg (Panadol)',
                price: 5.99,
                image: 'https://cdn.pixabay.com/photo/2014/02/03/11/31/medications-257336_1280.jpg',
                category: 'Prescription'
            },
            {
                id: 2,
                name: 'Amoxicillin 250mg Capsules',
                price: 12.99,
                image: 'https://images.unsplash.com/photo-1631549916768-4119b2e5f926?auto=format&fit=crop&w=400&q=80',
                category: 'Prescription'
            },
            {
                id: 3,
                name: 'Ibuprofen 200mg Tablets',
                price: 7.99,
                image: 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?auto=format&fit=crop&w=400&q=80',
                category: 'OTC'
            },
            {
                id: 4,
                name: 'Cetirizine 10mg Allergy Relief',
                price: 6.49,
                image: 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?auto=format&fit=crop&w=400&q=80',
                category: 'OTC'
            },
            {
                id: 5,
                name: 'Vitamin C 1000mg Effervescent',
                price: 9.99,
                image: 'https://images.unsplash.com/photo-1590301157890-4810ed352733?auto=format&fit=crop&w=400&q=80',
                category: 'Wellness'
            },
            {
                id: 6,
                name: 'Antiseptic Hand Sanitizer 250ml',
                price: 4.99,
                image: 'https://images.unsplash.com/photo-1615461066841-6116e61058f4?auto=format&fit=crop&w=400&q=80',
                category: 'Personal Care'
            },
            {
                id: 7,
                name: 'Digital Blood Pressure Monitor',
                price: 39.99,
                image: 'https://images.unsplash.com/photo-1559757175-0eb30cd8c063?auto=format&fit=crop&w=400&q=80',
                category: 'Devices'
            },
            {
                id: 8,
                name: 'Oral Rehydration Salts (ORS)',
                price: 3.99,
                image: 'https://images.unsplash.com/photo-1576671414121-aa0fb4c5df6d?auto=format&fit=crop&w=400&q=80',
                category: 'OTC'
            },
            {
                id: 9,
                name: 'Multivitamin & Mineral Tablets',
                price: 11.99,
                image: 'https://images.unsplash.com/photo-1590301157890-4810ed352733?auto=format&fit=crop&w=400&q=80',
                category: 'Wellness'
            },
            {
                id: 10,
                name: 'Digital Thermometer',
                price: 14.99,
                image: 'https://images.unsplash.com/photo-1631549916768-4119b2e5f926?auto=format&fit=crop&w=400&q=80',
                category: 'Devices'
            },
            {
                id: 11,
                name: 'Antiseptic Cream 30g',
                price: 5.49,
                image: 'https://images.unsplash.com/photo-1585435557343-3b092031d5ad?auto=format&fit=crop&w=400&q=80',
                category: 'Personal Care'
            },
            {
                id: 12,
                name: 'Cough Syrup 100ml',
                price: 8.99,
                image: 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?auto=format&fit=crop&w=400&q=80',
                category: 'OTC'
            },
            {
                id: 13,
                name: 'Glucose Test Strips (50 ct)',
                price: 19.99,
                image: 'https://images.unsplash.com/photo-1559757175-0eb30cd8c063?auto=format&fit=crop&w=400&q=80',
                category: 'Devices'
            },
            {
                id: 14,
                name: 'Aspirin 81mg Low Dose',
                price: 6.99,
                image: 'https://images.unsplash.com/photo-1576671414121-aa0fb4c5df6d?auto=format&fit=crop&w=400&q=80',
                category: 'OTC'
            },
            {
                id: 15,
                name: 'Vitamin D3 1000 IU',
                price: 8.49,
                image: 'https://images.unsplash.com/photo-1590301157890-4810ed352733?auto=format&fit=crop&w=400&q=80',
                category: 'Wellness'
            },
            {
                id: 16,
                name: 'First Aid Kit',
                price: 24.99,
                image: 'https://images.unsplash.com/photo-1559757175-0eb30cd8c063?auto=format&fit=crop&w=400&q=80',
                category: 'Personal Care'
            }
        ];

        // Cart functionality
        let cart = JSON.parse(localStorage.getItem('cart')) || [];

        function updateCartCount() {
            document.getElementById('cartCount').textContent = cart.length;
        }

        function addToCart(productId) {
            const product = products.find(p => p.id === productId);
            if (product) {
                // Check if product already exists in cart
                const existingItem = cart.find(item => item.id === product.id);
                
                if (existingItem) {
                    // If exists, increase quantity
                    existingItem.quantity = (existingItem.quantity || 1) + 1;
                } else {
                    // If new, add with quantity 1
                    product.quantity = 1;
                    cart.push(product);
                }
                
                localStorage.setItem('cart', JSON.stringify(cart));
                updateCartCount();
                showToast(`${product.name} added to cart!`);

                // Send to server (PHP) for database storage
                fetch('add_to_cart.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({
                        user_id: <?php echo json_encode($_SESSION['user_id']); ?>,
                        product_id: product.id,
                        name: product.name,
                        price: product.price,
                        image: product.image,
                        quantity: product.quantity || 1
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if(!data.success) {
                        console.error('Failed to add to cart on server');
                    }
                })
                .catch(error => {
                    console.error('Error adding to cart:', error);
                });
            }
        }

        function showToast(message) {
            // Remove existing toast if any
            const existingToast = document.querySelector('.toast');
            if (existingToast) {
                existingToast.remove();
            }
            
            const toast = document.createElement('div');
            toast.className = 'toast';
            toast.innerHTML = `
                <span>🛒</span>
                <span>${message}</span>
            `;
            document.body.appendChild(toast);
            
            // Trigger animation
            setTimeout(() => toast.classList.add('show'), 100);
            
            // Remove after 3 seconds
            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => {
                    if (toast.parentNode) {
                        toast.parentNode.removeChild(toast);
                    }
                }, 300);
            }, 3000);
        }

        // Category filtering
        document.querySelectorAll('.category-pill').forEach(pill => {
            pill.addEventListener('click', () => {
                document.querySelector('.category-pill.active').classList.remove('active');
                pill.classList.add('active');
                renderProducts(pill.textContent.trim());
            });
        });

        // Search functionality
        document.getElementById('searchInput').addEventListener('input', (e) => {
            const searchTerm = e.target.value.toLowerCase();
            const filteredProducts = products.filter(product => 
                product.name.toLowerCase().includes(searchTerm)
            );
            renderProducts('All Medicines', filteredProducts);
        });

        // Initial render
        document.addEventListener('DOMContentLoaded', () => {
            renderProducts('All Medicines');
            updateCartCount();
        });

        function renderProducts(category = 'All Medicines', customList = null) {
            const container = document.getElementById('productsGrid');
            let list = customList || products;
            
            if (category !== 'All Medicines') {
                list = list.filter(product => product.category === category);
            }
            
            container.innerHTML = list.map((product, index) => `
                <div class="product-card animate__animated animate__fadeIn" style="animation-delay:${index*100}ms">
                    <img src="${product.image}" alt="${product.name}" class="product-image">
                    <div class="product-info">
                        <h3 class="product-name">${product.name}</h3>
                        <p class="product-price">$${product.price.toFixed(2)}</p>
                        <button class="add-to-cart" onclick="addToCart(${product.id})">
                            Add to Cart
                        </button>
                    </div>
                </div>
            `).join('');
        }
    </script>
</body>
</html>