<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GM Furnitures - Premium Furniture with AR Preview</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script type="module" src="https://cdn.jsdelivr.net/npm/@google/model-viewer@2.1.1/dist/model-viewer.min.js"></script>
    <style>
        :root {
            --primary: #8b4513;
            --secondary: #D2691E;
            --accent: #CD853F;
            --light: #F5F5DC;
            --dark: #3E2723;
            --text: #333333;
            --white: #FFFFFF;
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            --shadow-hover: 0 20px 40px rgba(0, 0, 0, 0.15);
            --transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            --border-radius: 12px;
            --border-radius-lg: 20px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background-color: var(--light);
            color: var(--text);
            line-height: 1.6;
            overflow-x: hidden;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header Styles */
        header {
            background: linear-gradient(135deg, var(--primary), var(--dark));
            color: var(--white);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: var(--shadow);
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo-text {
            font-size: 1.8rem;
            font-weight: 700;
        }

        .logo-text span {
            color: var(--accent);
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 1.5rem;
        }

        nav ul li a {
            color: var(--white);
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
            padding: 8px 12px;
            border-radius: 50px;
        }

        nav ul li a:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }

        .header-actions {
            display: flex;
            gap: 15px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--accent);
            color: var(--white);
            padding: 10px 20px;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            transition: var(--transition);
            box-shadow: 0 4px 12px rgba(139, 69, 19, 0.3);
        }

        .btn:hover {
            background: var(--secondary);
            transform: translateY(-3px);
            box-shadow: 0 8px 16px rgba(139, 69, 19, 0.4);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid var(--accent);
        }

        .btn-outline:hover {
            background: var(--accent);
        }

        .mobile-menu {
            display: none;
            font-size: 1.5rem;
            cursor: pointer;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1493663284031-b7e3aefcae8e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            color: var(--white);
            padding: 6rem 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23cd853f' fill-opacity='0.1' fill-rule='evenodd'/%3E%3C/svg%3E");
        }

        .hero-content {
            max-width: 800px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }

        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }

        .hero p {
            font-size: 1.3rem;
            margin-bottom: 2.5rem;
            opacity: 0.9;
        }

        .btn-hero {
            background: var(--accent);
            padding: 15px 35px;
            font-size: 1.1rem;
        }

        /* AR Section */
        .ar-section {
            padding: 5rem 0;
            background: var(--white);
        }

        .section-title {
            text-align: center;
            margin-bottom: 3rem;
        }

        .section-title h2 {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .section-title p {
            font-size: 1.2rem;
            color: var(--text);
            max-width: 600px;
            margin: 0 auto;
        }

        .ar-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-top: 2rem;
        }

        .ar-preview {
            background: var(--light);
            border-radius: var(--border-radius-lg);
            padding: 25px;
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .ar-preview:hover {
            box-shadow: var(--shadow-hover);
            transform: translateY(-5px);
        }

        /* Model Viewer Styles */
        model-viewer {
            width: 100%;
            height: 400px;
            border-radius: var(--border-radius);
            background: #e2e8f0;
            margin-bottom: 20px;
            --poster-color: transparent;
        }

        .ar-controls {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }

        .control-btn {
            background: var(--white);
            border: none;
            padding: 12px;
            border-radius: var(--border-radius);
            cursor: pointer;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            transition: var(--transition);
            font-weight: 600;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .control-btn:hover {
            background: var(--primary);
            color: var(--white);
            transform: translateY(-3px);
        }

        .control-btn i {
            font-size: 1.2rem;
        }

        .furniture-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 15px;
        }

        .furniture-item {
            background: var(--white);
            border-radius: var(--border-radius);
            padding: 15px 10px;
            text-align: center;
            cursor: pointer;
            transition: var(--transition);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.08);
        }

        .furniture-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.12);
        }

        .furniture-item.active {
            background: var(--primary);
            color: var(--white);
            box-shadow: 0 8px 16px rgba(139, 69, 19, 0.3);
        }

        .furniture-icon {
            font-size: 2rem;
            margin-bottom: 8px;
        }

        /* Products Section */
        .products-section {
            padding: 5rem 0;
            background: var(--light);
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
        }

        .product-card {
            background: var(--white);
            border-radius: var(--border-radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .product-card:hover {
            box-shadow: var(--shadow-hover);
            transform: translateY(-10px);
        }

        .product-image {
            height: 220px;
            width: 100%;
            background: #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: var(--primary);
        }

        .product-info {
            padding: 20px;
        }

        .product-info h3 {
            font-size: 1.3rem;
            margin-bottom: 10px;
            color: var(--dark);
        }

        .product-info p {
            color: #666;
            margin-bottom: 15px;
            font-size: 0.95rem;
        }

        .product-price {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 15px;
        }

        /* Categories Section */
        .categories-section {
            padding: 5rem 0;
            background: var(--white);
        }

        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 25px;
        }

        .category-card {
            background: var(--light);
            border-radius: var(--border-radius-lg);
            padding: 30px 20px;
            text-align: center;
            transition: var(--transition);
            box-shadow: var(--shadow);
        }

        .category-card:hover {
            background: var(--primary);
            color: var(--white);
            transform: translateY(-8px);
            box-shadow: var(--shadow-hover);
        }

        .category-icon {
            font-size: 3rem;
            margin-bottom: 15px;
        }

        .category-card h3 {
            font-size: 1.4rem;
        }

        /* Footer */
        footer {
            background: var(--dark);
            color: var(--white);
            padding: 4rem 0 2rem;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 3rem;
        }

        .footer-column h3 {
            font-size: 1.3rem;
            margin-bottom: 1.5rem;
            color: var(--accent);
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 10px;
        }

        .footer-links a {
            color: #ccc;
            text-decoration: none;
            transition: var(--transition);
        }

        .footer-links a:hover {
            color: var(--accent);
            padding-left: 5px;
        }

        .copyright {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #aaa;
        }

        /* Loading States */
        .loading {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 2rem;
            color: var(--primary);
        }

        .spinner {
            width: 40px;
            height: 40px;
            border: 4px solid #f3f3f3;
            border-top: 4px solid var(--primary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Responsive Design */
        @media (max-width: 968px) {
            .ar-container {
                grid-template-columns: 1fr;
            }

            .hero h1 {
                font-size: 2.8rem;
            }
        }

        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 1rem;
            }

            nav ul {
                gap: 1rem;
                flex-wrap: wrap;
                justify-content: center;
            }

            .hero {
                padding: 4rem 0;
            }

            .hero h1 {
                font-size: 2.2rem;
            }

            .hero p {
                font-size: 1.1rem;
            }

            .mobile-menu {
                display: block;
            }

            .ar-controls {
                grid-template-columns: 1fr;
            }

            .section-title h2 {
                font-size: 2rem;
            }

            model-viewer {
                height: 300px;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 0 15px;
            }

            .hero h1 {
                font-size: 1.8rem;
            }

            .btn {
                padding: 8px 16px;
                font-size: 0.9rem;
            }

            .furniture-grid {
                grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
            }
        }
    </style>
</head>

<body>
    <!-- Header -->
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <div class="logo-text">GM <span>Furnitures</span></div>
                </div>
                <nav>
                    <ul>
                        <li><a href="#">Home</a></li>
                        <li><a href="#products">Products</a></li>
                        <li><a href="#categories">Categories</a></li>
                        <li><a href="#ar-preview">AR Preview</a></li>
                        <li><a href="admin/">Admin</a></li>
                        <li><a href="#">Contact</a></li>
                    </ul>
                </nav>
                <div class="header-actions">
                    <a href="#" class="btn">
                        <i class="fas fa-shopping-cart"></i>
                        Cart
                    </a>
                    <a href="#ar-preview" class="btn btn-outline">
                        <i class="fas fa-cube"></i>
                        Try AR
                    </a>
                </div>
                <div class="mobile-menu">
                    <i class="fas fa-bars"></i>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>Transform Your Space With Premium Furniture</h1>
                <p>Discover our exclusive collection of handcrafted furniture. Visualize how they look in your home with
                    our AR technology before you buy.</p>
                <a href="#products" class="btn btn-hero">
                    <i class="fas fa-gem"></i>
                    Explore Collection
                </a>
            </div>
        </div>
    </section>

    <!-- AR Preview Section -->
    <section class="ar-section" id="ar-preview">
        <div class="container">
            <div class="section-title">
                <h2>AR Furniture Preview</h2>
                <p>See how our furniture looks in your space using augmented reality</p>
            </div>

            <div class="ar-container">
                <!-- AR Viewer -->
                <div class="ar-preview">
                    <div style="position:relative;">
                        <div id="ar-model-spinner" aria-live="polite" style="position:absolute;left:0;top:0;width:100%;height:100%;display:flex;align-items:center;justify-content:center;z-index:2;background:rgba(255,255,255,0.7);">
                            <span class="spinner" style="width:48px;height:48px;border:6px solid #eee;border-top:6px solid #8B4513;border-radius:50%;display:inline-block;animation:spin 1s linear infinite;"></span>
                            <span style="margin-left:12px;">Loading 3D model…</span>
                        </div>
                        <model-viewer 
                            id="ar-model" 
                            alt="3D Furniture Model. Use arrow keys to rotate. Press AR button to view in your space."
                            ar="true"
                            ar-modes="webxr scene-viewer quick-look" 
                            camera-controls 
                            auto-rotate 
                            interaction-prompt="auto"
                            shadow-intensity="1"
                            environment-image="neutral"
                            style="width: 100%; height: 400px; outline: none;"
                            tabindex="0"
                            aria-label="3D furniture preview. Use keyboard to interact."
                        ></model-viewer>
                    </div>

                    <div class="ar-controls">
                        <button class="control-btn" id="start-ar">
                            <i class="fas fa-cube"></i>
                            Start AR
                        </button>
                        <button class="control-btn" id="place-furniture">
                            <i class="fas fa-magic"></i>
                            Place Item
                        </button>
                        <button class="control-btn" id="reset-scene">
                            <i class="fas fa-sync-alt"></i>
                            Reset
                        </button>
                    </div>

                    <h3 style="margin-bottom: 15px;">Select Furniture</h3>
                    <div class="furniture-grid" id="furniture-grid">
                        <div class="loading">
                            <div class="spinner"></div>
                            <span>Loading furniture...</span>
                        </div>
                    </div>
                </div>

                <div class="ar-preview">
                    <h3>How to Use AR Preview</h3>
                    <ol style="padding-left: 20px; margin: 20px 0;">
                        <li style="margin-bottom: 15px;">Select a furniture item from the grid</li>
                        <li style="margin-bottom: 15px;">Tap "Start AR" to launch augmented reality</li>
                        <li style="margin-bottom: 15px;">Point your camera at a flat surface</li>
                        <li style="margin-bottom: 15px;">Tap "Place Item" to see furniture in your space</li>
                        <li style="margin-bottom: 15px;">Move around to view from different angles</li>
                    </ol>

                    <div style="background: #e8f4fd; padding: 20px; border-radius: var(--border-radius); margin-top: 20px;">
                        <h4 style="color: var(--primary); margin-bottom: 10px;">
                            <i class="fas fa-lightbulb"></i> Pro Tip
                        </h4>
                        <p>For best results, use in a well-lit room with clear floor space. The AR works best on flat surfaces like floors or tables.</p>
                    </div>

                    <div style="margin-top: 25px; display: flex; gap: 15px; flex-wrap: wrap;">
                        <div style="flex: 1; min-width: 120px; text-align: center; padding: 15px; background: var(--light); border-radius: var(--border-radius);">
                            <div style="font-size: 1.8rem; margin-bottom: 8px;">📱</div>
                            <div>Mobile Optimized</div>
                        </div>
                        <div style="flex: 1; min-width: 120px; text-align: center; padding: 15px; background: var(--light); border-radius: var(--border-radius);">
                            <div style="font-size: 1.8rem; margin-bottom: 8px;">⚡</div>
                            <div>Real-time Preview</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section class="products-section" id="products">
        <div class="container">
            <div class="section-title">
                <h2>Featured Products</h2>
                <p>Handpicked selection of our premium furniture collection</p>
            </div>
            <div class="products-grid" id="products-grid">
                <div class="loading">
                    <div class="spinner"></div>
                    <span>Loading products...</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="categories-section" id="categories">
        <div class="container">
            <div class="section-title">
                <h2>Shop By Category</h2>
                <p>Find the perfect furniture for every room in your home</p>
            </div>
            <div class="categories-grid" id="categories-grid">
                <div class="loading">
                    <div class="spinner"></div>
                    <span>Loading categories...</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>GM Furnitures</h3>
                    <p>Premium quality furniture for modern living. Experience the future of furniture shopping with our
                        AR technology.</p>
                </div>
                <div class="footer-column">
                    <h3>Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="#">Home</a></li>
                        <li><a href="#products">Products</a></li>
                        <li><a href="#categories">Categories</a></li>
                        <li><a href="#ar-preview">AR Preview</a></li>
                        <li><a href="admin/">Admin Panel</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Customer Service</h3>
                    <ul class="footer-links">
                        <li><a href="#">Contact Us</a></li>
                        <li><a href="#">Shipping Info</a></li>
                        <li><a href="#">Returns & Exchanges</a></li>
                        <li><a href="#">FAQ</a></li>
                        <li><a href="#">Warranty</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Connect With Us</h3>
                    <ul class="footer-links">
                        <li><a href="#"><i class="fab fa-facebook"></i> Facebook</a></li>
                        <li><a href="#"><i class="fab fa-instagram"></i> Instagram</a></li>
                        <li><a href="#"><i class="fab fa-pinterest"></i> Pinterest</a></li>
                        <li><a href="#"><i class="fab fa-tiktok"></i> TikTok</a></li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2023 GM Furnitures. All rights reserved. | Premium Furniture with AR Experience</p>
            </div>
        </div>
    </footer>

    <script>
        // API Base URL
        const API_BASE = 'api';

        document.addEventListener('DOMContentLoaded', function () {
            const startARBtn = document.getElementById('start-ar');
            const placeFurnitureBtn = document.getElementById('place-furniture');
            const resetBtn = document.getElementById('reset-scene');
            const furnitureGrid = document.getElementById('furniture-grid');
            const modelViewer = document.getElementById('ar-model');
            const productsGrid = document.getElementById('products-grid');
            const categoriesGrid = document.getElementById('categories-grid');

            let selectedModel = '';
            let currentModelUrl = '';

            // Load all data
            loadFurniture();
            loadProducts();
            loadCategories();

            // Load furniture from database
            async function loadFurniture() {
                try {
                    const response = await fetch(`${API_BASE}/models.php`);
                    const data = await response.json();

                    if (data.success) {
                        displayFurniture(data.data);
                    } else {
                        throw new Error(data.message || 'Failed to load furniture');
                    }

                } catch(err) {
                    console.error('Error loading furniture:', err);
                    furnitureGrid.innerHTML = '<div class="loading">Error loading furniture. Please try again later.</div>';
                }
            }

            // Load products
            async function loadProducts() {
                try {
                    const response = await fetch(`${API_BASE}/models.php`);
                    const data = await response.json();

                    if (data.success) {
                        displayProducts(data.data);
                    }

                } catch(err) {
                    console.error('Error loading products:', err);
                    productsGrid.innerHTML = '<div class="loading">Error loading products.</div>';
                }
            }

            // Load categories
            async function loadCategories() {
                try {
                    const response = await fetch(`${API_BASE}/categories.php`);
                    const data = await response.json();

                    if (data.success) {
                        displayCategories(data.data);
                    }

                } catch(err) {
                    console.error('Error loading categories:', err);
                    categoriesGrid.innerHTML = '<div class="loading">Error loading categories.</div>';
                }
            }

            // Display furniture in grid
            function displayFurniture(items) {
                if (items.length === 0) {
                    furnitureGrid.innerHTML = '<div class="loading">No furniture models available</div>';
                    return;
                }

                furnitureGrid.innerHTML = items.map(item => `
                    <div class="furniture-item" data-model="${item.id}" data-model-url="${item.model_url}" data-model-usdz="${item.usdz_url || ''}">
                        <div class="furniture-icon">${item.category?.icon || '🪑'}</div>
                        <div>${item.name}</div>
                    </div>
                `).join('');

                // Add click event listeners
                document.querySelectorAll('.furniture-item').forEach(item => {
                    item.addEventListener('click', function() {
                        document.querySelectorAll('.furniture-item').forEach(i => i.classList.remove('active'));
                        this.classList.add('active');
                        
                        selectedModel = this.getAttribute('data-model');
                        currentModelUrl = this.getAttribute('data-model-url');
                        const currentModelUsdz = this.getAttribute('data-model-usdz');

                        // Load the 3D model lazily: set data-src and data-usdz and scroll into view so observer will load when visible
                        modelViewer.removeAttribute('src');
                        modelViewer.setAttribute('data-src', currentModelUrl);
                        if (currentModelUsdz) modelViewer.setAttribute('data-usdz', currentModelUsdz); else modelViewer.removeAttribute('data-usdz');
                        // ensure observer processes this new source
                        if (window.observeModelViewers) window.observeModelViewers();
                        // scroll to AR preview so the model actually loads (observer watches with rootMargin)
                        document.getElementById('ar-preview').scrollIntoView({ behavior: 'smooth' });
                        
                        // Add animation
                        this.style.transform = 'scale(0.95)';
                        setTimeout(() => {
                            this.style.transform = '';
                        }, 150);
                    });
                });

                // Auto-select first item
                if (items.length > 0) {
                    const firstItem = furnitureGrid.firstElementChild;
                    firstItem.classList.add('active');
                    selectedModel = firstItem.getAttribute('data-model');
                    currentModelUrl = firstItem.getAttribute('data-model-url');
                    const firstUsdz = firstItem.getAttribute('data-model-usdz');
                    modelViewer.removeAttribute('src');
                    modelViewer.setAttribute('data-src', currentModelUrl);
                    if (firstUsdz) modelViewer.setAttribute('data-usdz', firstUsdz);
                    if (window.observeModelViewers) window.observeModelViewers();
                }
            }

            // Display products
            function displayProducts(items) {
                if (items.length === 0) {
                    productsGrid.innerHTML = '<div class="loading">No products available</div>';
                    return;
                }

                productsGrid.innerHTML = items.map(item => `
                    <div class="product-card">
                        <div class="product-image">
                            ${item.category?.icon || '📦'}
                        </div>
                        <div class="product-info">
                            <h3>${item.name}</h3>
                            <p>${item.description}</p>
                            <div class="product-price">$${item.price}</div>
                            <button class="btn" style="width: 100%; justify-content: center;"
                                   onclick="selectProduct('${item.id}')">
                                <i class="fas fa-cube"></i>
                                View in AR
                            </button>
                        </div>
                    </div>
                `).join('');
            }

            // Display categories
            function displayCategories(categories) {
                if (categories.length === 0) {
                    categoriesGrid.innerHTML = '<div class="loading">No categories available</div>';
                    return;
                }

                categoriesGrid.innerHTML = categories.map(category => `
                    <div class="category-card">
                        <div class="category-icon">${category.icon}</div>
                        <h3>${category.name}</h3>
                    </div>
                `).join('');
            }

            // AR controls
            startARBtn.addEventListener('click', function () {
                if (!currentModelUrl) {
                    alert('Please select a furniture item first.');
                    return;
                }

                // Activate AR mode
                modelViewer.activateAR();
                
                startARBtn.innerHTML = '<i class="fas fa-check-circle"></i> AR Active';
                setTimeout(() => {
                    startARBtn.innerHTML = '<i class="fas fa-cube"></i> Start AR';
                }, 3000);
            });

            placeFurnitureBtn.addEventListener('click', () => {
                if(!currentModelUrl) {
                    alert('Please select a furniture item first.');
                    return;
                }

                // In a real implementation, this would trigger placement in AR
                placeFurnitureBtn.innerHTML = '<i class="fas fa-check-circle"></i> Placed!';
                setTimeout(() => placeFurnitureBtn.innerHTML = '<i class="fas fa-magic"></i> Place Item', 2000);
            });

            resetBtn.addEventListener('click', () => {
                // Reset the model viewer
                if (currentModelUrl) {
                    modelViewer.removeAttribute('src');
                    modelViewer.setAttribute('data-src', currentModelUrl);
                    if (window.observeModelViewers) window.observeModelViewers();
                }

                // Add animation
                resetBtn.innerHTML = '<i class="fas fa-check-circle"></i> Reset!';
                setTimeout(() => resetBtn.innerHTML = '<i class="fas fa-sync-alt"></i> Reset', 2000);
            });

            // Add scroll animations
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);

            // Observe elements for animation
            document.querySelectorAll('.product-card, .category-card, .ar-preview').forEach(el => {
                el.style.opacity = '0';
                el.style.transform = 'translateY(20px)';
                el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                observer.observe(el);
            });

            // Lazy-load model-viewer elements when they enter the viewport (for AR previews)
            const MODEL_VIEWER_OBSERVER = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (!entry.isIntersecting) return;
                    const mv = entry.target;
                    const src = mv.getAttribute('data-src');
                    if (src && !mv.getAttribute('src')) {
                        mv.setAttribute('src', src);
                        // If a USDZ URL was provided alongside data-src, ensure ios-src/ar-ios-src are set too
                        const usdz = mv.getAttribute('data-usdz');
                        if (usdz) {
                            mv.setAttribute('ios-src', usdz);
                            mv.setAttribute('ar-ios-src', usdz);
                        }
                        // Show spinner if present
                        const spinner = mv.parentElement && mv.parentElement.querySelector('.spinner') ? mv.parentElement.querySelector('#ar-model-spinner') : null;
                        if (spinner) spinner.style.display = 'flex';
                    }
                    MODEL_VIEWER_OBSERVER.unobserve(mv);
                });
            }, { root: null, rootMargin: '200px 0px', threshold: 0.01 });

            function observeModelViewers(root = document) {
                root.querySelectorAll('model-viewer[data-src]').forEach(mv => {
                    if (!mv.getAttribute('src')) MODEL_VIEWER_OBSERVER.observe(mv);
                });
            }

            // Hide spinner when model-viewer finishes loading
            const arModel = document.getElementById('ar-model');
            if (arModel) {
                arModel.addEventListener('load', function() {
                    const spinner = document.getElementById('ar-model-spinner');
                    if (spinner) spinner.style.display = 'none';
                });
                arModel.addEventListener('error', function() {
                    const spinner = document.getElementById('ar-model-spinner');
                    if (spinner) spinner.style.display = 'none';
                });
            }

            // start observing any model-viewers already in the DOM
            observeModelViewers();
            // expose for global callers (selectProduct is global)
            window.observeModelViewers = observeModelViewers;
        });

            // Global function to select product from products grid
        function selectProduct(modelId) {
            const modelItem = document.querySelector(`[data-model="${modelId}"]`);
            if (modelItem) {
                document.querySelectorAll('.furniture-item').forEach(i => i.classList.remove('active'));
                modelItem.classList.add('active');
                
                const modelViewer = document.getElementById('ar-model');
                const modelUrl = modelItem.getAttribute('data-model-url');
                const modelUsdz = modelItem.getAttribute('data-model-usdz');
                // set lazy source and ensure observer will load it when visible
                modelViewer.removeAttribute('src');
                modelViewer.setAttribute('data-src', modelUrl);
                if (modelUsdz) modelViewer.setAttribute('data-usdz', modelUsdz); else modelViewer.removeAttribute('data-usdz');
                if (window.observeModelViewers) window.observeModelViewers();
                
                // Scroll to AR section (observer will then load the model)
                document.getElementById('ar-preview').scrollIntoView({ behavior: 'smooth' });
            }
        }
    </script>
</body>
</html>