<?php include 'includes/header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern Furniture Store | Premium Home Furnishings</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Reset and Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }
        
        :root {
            --primary: #1f1a1d;
            --secondary: #c79cb6;
            --accent: #F9A826;
            --light: #f5f5f5;
            --dark: #1f1a1d;
            --text: #333333;
            --background: #ada9a9ff;
        }
        
        body {
            color: var(--text);
            background-color: var(--background);
            line-height: 1.6;
            overflow-x: hidden;
        }
        
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 50px;
            font-size: 32px;
            color: var(--primary);
            position: relative;
        }
        
        .section-title:after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background-color: var(--secondary);
        }
        
     
        
        /* Auto Sliding Showcase Section - FIXED */
        .showcase-section {
            padding: 80px 0;
            background: linear-gradient(to bottom, #f0f0f0, #e0e0e0);
            overflow: hidden;
        }
        
        .showcase-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* LEFT TEXT BLOCK */
        .text-block {
            width: 30%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            z-index: 2;
            padding-right: 40px;
        }

        .text-block h2 {
            font-size: 32px;
            font-weight: 700;
            color: #111;
            line-height: 1.3;
            margin-bottom: 15px;
        }

        .text-block p {
            font-size: 15px;
            color: #555;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .text-block button {
            padding: 12px 28px;
            border: none;
            border-radius: 25px;
            background-color: #111;
            color: #fff;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            width: fit-content;
        }

        .text-block button:hover {
            background-color: #333;
        }

        /* SLIDER WRAPPER - FIXED */
        .slider-wrapper {
            position: relative;
            width: 70%;
            overflow: hidden;
        }

        .products-slider {
            display: flex;
            gap: 25px;
            animation: slide 30s linear infinite;
            width: max-content;
        }

        .product-card-slider {
            background: #fff;
            border-radius: 15px;
            padding: 20px 20px 30px;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            cursor: pointer;
            position: relative;
            width: 230px;
            height: auto;
            flex-shrink: 0;
        }

        .product-card-slider:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .product-card-slider img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .product-card-slider h3 {
            font-size: 16px;
            font-weight: 500;
            color: #222;
            margin-top: 5px;
        }

        .product-card-slider p {
            font-size: 15px;
            font-weight: 700;
            color: #000;
            margin-top: 5px;
        }

        /* Auto scroll animation - FIXED */
        @keyframes slide {
            0% { transform: translateX(0); }
            100% { transform: translateX(calc(-230px * 8 - 25px * 8)); }
        }

        /* Pause animation on hover */
        .products-slider:hover {
            animation-play-state: paused;
        }

        /* New Hero Section */
        .hero {
            background-color: #b8b3b6ff;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 70vh;
            padding: 5px 10px;
        }

        .main-container {
            width: 1200px;
            height: 600px;
            border-radius: 25px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: url('https://images.unsplash.com/photo-1586023492125-27b2c045efd7?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1558&q=80') center/cover no-repeat;
            position: relative;
            box-shadow: 0 20px 40px rgba(113, 107, 107, 0.6);
        }

        /* Dark overlay for clarity */
        .main-container::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(20, 17, 19, 0.7);
            z-index: 0;
        }

        /* Left collage section */
        .collage {
            position: relative;
            width: 55%;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 2;
        }

        .diamond {
            width: 210px;
            height: 210px;
            position: absolute;
            transform: rotate(45deg);
            overflow: hidden;
            border-radius: 15px;
            border: 6px solid #1f1a1d;
            box-shadow: 0 10px 25px rgba(0,0,0,0.4);
            transition: all 0.4s ease;
        }

        .diamond img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: rotate(-45deg) scale(1.2);
            transition: transform 0.5s ease;
        }

        .diamond:hover img {
            transform: rotate(-45deg) scale(1.35);
        }

        /* Diamond positions */
        .d1 { top: 120px; left: 220px; }
        .d2 { top: 20px; left: 420px; }
        .d3 { top: 200px; left: 500px; }
        .d4 { top: 300px; left: 320px; }
        .d5 { top: 250px; left: 120px; }

        /* Right text section */
        .text-section {
            width: 40%;
            color: #fff;
            z-index: 2;
            padding: 0 50px;
            text-align: left;
        }

        .text-section h2 {
            font-size: 30px;
            font-weight: 600;
            letter-spacing: 1px;
            color: #ffffff;
        }

        .text-section span {
            font-size: 16px;
            color: #c0baba;
            display: block;
            margin-top: 4px;
        }

        .text-section h1 {
            font-size: 36px;
            font-weight: 700;
            color: #F9A826;
            line-height: 1.4;
            margin: 30px 0;
        }

        .contact {
            font-size: 15px;
            line-height: 1.8;
            color: #ddd;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 30px;
            border-radius: 4px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            margin-top: 20px;
        }
        
        .btn-primary {
            background-color: var(--accent);
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #e59400;
            transform: translateY(-3px);
        }

        /* ===== HERO BANNER (STATIC) ===== */
        .main-banner {
            position: relative;
            width: 100%;
            height: 500px;
            background: url('https://i.pinimg.com/1200x/f2/1b/da/f21bdacd410dbd0087f0bd4ff63c21e3.jpg') center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            padding-left: 8%;
            overflow: hidden;
        }

        .main-banner::after {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(255, 255, 255, 0.1);
        }

        .banner-content {
            position: relative;
            z-index: 2;
            color: #111;
            max-width: 450px;
        }

        .banner-content h1 {
            font-size: 56px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .banner-content p {
            font-size: 18px;
            margin-bottom: 30px;
            color: #444;
        }

        .banner-content button {
            background: #111;
            color: #fff;
            border: none;
            padding: 12px 28px;
            border-radius: 30px;
            font-size: 15px;
            cursor: pointer;
            margin-right: 15px;
            transition: all 0.3s ease;
        }

        .banner-content button.secondary {
            background: #fff;
            color: #111;
            border: 2px solid #111;
        }

        .banner-content button:hover {
            background: #333;
            color: #fff;
        }

        /* ===== AUTO SLIDING SHOWCASE SECTION ===== */
        .showcase-section-2 {
            width: 100%;
            padding: 60px 60px;
            background: #f7f7f7;
            overflow: hidden;
        }

        .showcase-section-2 h2 {
            font-size: 26px;
            margin-bottom: 25px;
            font-weight: 600;
            color: #111;
        }

        .showcase-slider {
            display: flex;
            gap: 25px;
            animation: showcaseScroll 45s linear infinite;
            width: max-content;
        }

        .showcase-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            width: 260px;
            flex-shrink: 0;
            transition: transform 0.3s ease;
        }

        .showcase-card:hover {
            transform: translateY(-8px);
        }

        .showcase-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .showcase-card .details {
            padding: 20px;
        }

        .showcase-card h3 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .showcase-card p {
            font-size: 14px;
            color: #666;
            margin-bottom: 5px;
        }

        .showcase-card .price {
            font-weight: 700;
            color: #000;
            font-size: 15px;
        }

        /* Infinite auto-slide - FIXED */
        @keyframes showcaseScroll {
            0% {
                transform: translateX(0);
            }
            100% {
                transform: translateX(calc(-260px * 8 - 25px * 8));
            }
        }

        /* Pause animation on hover */
        .showcase-slider:hover {
            animation-play-state: paused;
        }

        /* Modern Chair Showcase Section */
        .collection-section {
            width: 100%;
            max-width: 1300px;
            background-color: #fff;
            padding: 60px 40px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            margin: 80px auto;
        }

        /* Breadcrumb nav */
        .breadcrumb {
            color: #888;
            font-size: 20px;
            margin-bottom: 40px;
        }

        .breadcrumb span {
            color: #000;
            font-weight: 600;
        }

        /* Chair row */
        .chairs {
            display: flex;
            justify-content: center;
            align-items: flex-end;
            gap: 25px;
            flex-wrap: nowrap;
            overflow: hidden;
        }

        .chair-card {
            position: relative;
            width: 230px;
            height: 380px;
            background: #fff;
            overflow: hidden;
            border-radius: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.4s ease;
            flex-shrink: 0;
            clip-path: polygon(0 10%, 100% 0, 100% 90%, 0 100%);
        }

        /* Different angled top edges for wavy look */
        .chair-card:nth-child(1) {
            clip-path: polygon(0 15%, 100% 0, 100% 90%, 0 100%);
        }

        .chair-card:nth-child(2) {
            clip-path: polygon(0 8%, 100% 0, 100% 90%, 0 100%);
        }

        .chair-card:nth-child(3) {
            clip-path: polygon(0 5%, 100% 0, 100% 90%, 0 100%);
        }

        .chair-card:nth-child(4) {
            clip-path: polygon(0 8%, 100% 0, 100% 90%, 0 100%);
        }

        .chair-card:nth-child(5) {
            clip-path: polygon(0 15%, 100% 0, 100% 90%, 0 100%);
        }

        .chair-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .chair-card:hover img {
            transform: scale(1.05);
        }

        /* Chair info bottom text */
        .chair-info {
            position: absolute;
            bottom: 15px;
            left: 20px;
            right: 20px;
            color: #fff;
            text-transform: uppercase;
            font-size: 13px;
            font-weight: 600;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.4);
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }

        .chair-info .name {
            max-width: 140px;
            line-height: 1.2;
        }

        .chair-info .price {
            font-size: 12px;
            opacity: 0.9;
        }

        /* Hover effect */
        .chair-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        /* Information Section */
        .info-section {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 100px 20px;
        }

        .info-block {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 120px;
            gap: 50px;
        }

        /* Alternate layout for even sections */
        .info-block:nth-child(even) {
            flex-direction: row-reverse;
        }

        /* IMAGE */
        .info-image {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .info-image img {
            width: 100%;
            max-width: 420px;
            height: auto;
            border-radius: 10px;
            object-fit: cover;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            transition: transform 0.4s ease;
        }

        .info-image img:hover {
            transform: scale(1.03);
        }

        /* TEXT */
        .info-text {
            flex: 1;
            max-width: 480px;
        }

        .info-text h3 {
            font-size: 22px;
            font-weight: 700;
            color: #111;
            margin-bottom: 15px;
        }

        .info-text p {
            font-size: 15px;
            color: #666;
            margin-bottom: 15px;
            line-height: 1.8;
        }

        .info-text a {
            color: #0078ff;
            font-weight: 500;
            font-size: 14px;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .info-text a:hover {
            color: #0058c1;
        }
        
        /* CTA Section */
        .cta {
            padding: 80px 0;
            background: linear-gradient(rgba(31, 26, 29, 0.8), rgba(31, 26, 29, 0.8)), url('https://images.unsplash.com/photo-1556228453-efd6c1ff04f6?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80') center/cover no-repeat;
            color: white;
            text-align: center;
        }
        
        .cta h2 {
            font-size: 36px;
            margin-bottom: 20px;
        }
        
        .cta p {
            font-size: 18px;
            max-width: 700px;
            margin: 0 auto 30px;
        }
        
        .btn-light {
            background-color: white;
            color: var(--primary);
            padding: 12px 30px;
            border-radius: 4px;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-light:hover {
            background-color: var(--light);
            transform: translateY(-3px);
        }
        
        
        
        /* Responsive Design */
        @media (max-width: 1200px) {
            .showcase-container {
                width: 95%;
            }
        }
        
        @media (max-width: 992px) {
            .showcase-container {
                flex-direction: column;
                height: auto;
                padding: 40px 20px;
            }

            .text-block {
                width: 100%;
                margin-bottom: 40px;
                text-align: center;
                padding-right: 0;
            }

            .slider-wrapper {
                width: 100%;
            }

            .products-slider {
                animation: slide 20s linear infinite;
            }
            
            .main-container {
                flex-direction: column;
                height: auto;
                padding: 40px 20px;
            }

            .collage {
                width: 100%;
                height: 400px;
            }

            .diamond {
                width: 150px;
                height: 150px;
            }

            .text-section {
                width: 100%;
                text-align: center;
                padding: 20px;
            }

            .text-section h1 {
                font-size: 28px;
            }
            
            .header-container {
                flex-direction: column;
                text-align: center;
            }
            
            nav ul {
                margin: 20px 0;
            }
            
            .main-banner {
                height: 400px;
                padding-left: 5%;
            }

            .banner-content h1 {
                font-size: 38px;
            }

            .banner-content p {
                font-size: 16px;
            }

            .showcase-section-2 {
                padding: 30px 20px;
            }

            .showcase-card {
                width: 220px;
            }
            
            .chairs {
                flex-wrap: wrap;
                justify-content: center;
            }

            .chair-card {
                width: 180px;
                height: 300px;
            }
            
            .info-block {
                flex-direction: column;
                text-align: center;
            }

            .info-block:nth-child(even) {
                flex-direction: column;
            }

            .info-image img {
                max-width: 350px;
            }

            .info-text {
                max-width: 100%;
            }
        }
        
        @media (max-width: 768px) {
            .hero {
                padding: 20px 0;
            }
            
            .main-container {
                width: 95%;
            }
            
            .diamond {
                width: 120px;
                height: 120px;
            }
            
            .d1 { top: 100px; left: 180px; }
            .d2 { top: 20px; left: 320px; }
            .d3 { top: 180px; left: 380px; }
            .d4 { top: 260px; left: 240px; }
            .d5 { top: 220px; left: 80px; }
            
            .section-title {
                font-size: 28px;
            }
            
            .product-card-slider {
                width: 200px;
            }
            
            @keyframes slide {
                0% { transform: translateX(0); }
                100% { transform: translateX(calc(-200px * 8 - 25px * 8)); }
            }
            
            .showcase-card {
                width: 200px;
            }
            
            @keyframes showcaseScroll {
                0% { transform: translateX(0); }
                100% { transform: translateX(calc(-200px * 8 - 25px * 8)); }
            }
        }
    </style>
</head>
<body>
    

    <!-- New Hero Section -->
    <section class="hero">
        <div class="main-container">
            <div class="collage">
                <div class="diamond d1"><img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1558&q=80" alt="Modern Chair"></div>
                <div class="diamond d2"><img src="https://images.unsplash.com/photo-1555041469-a586c61ea9bc?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80" alt="Elegant Sofa"></div>
                <div class="diamond d3"><img src="https://i.pinimg.com/736x/2f/ba/f6/2fbaf6df3839058f6e03cad7af74e12a.jpg" alt="Luxury Bed"></div>
                <div class="diamond d4"><img src="https://i.pinimg.com/736x/8e/2e/ae/8e2eaef099001e7eb23036826f7c364c.jpg" alt="Dining Set"></div>
                <div class="diamond d5"><img src="https://img.fantaskycdn.com/c7faeda3bf3dfe8a2f54b218a33df416_2056x.webp" alt="Home Office"></div>
            </div>

            <div class="text-section">
                <h2>Modern <span>Furniture</span></h2>
                <h1>ENCHANTING<br>EXUBERANT<br>EXOTIC</h1>
                <div class="contact">
                    <p>Explore our premium collection of modern furniture</p>
                    <p> 9100922524</p>
                    <p>https://www.homestudioz.com/</p>
                </div>
                <a href="#" class="btn btn-primary">Shop Collection</a>
            </div>
        </div>
    </section>

    <!-- Auto Sliding Showcase Section - FIXED -->
    <section class="showcase-section">
        <div class="showcase-container">
            <!-- LEFT SIDE TEXT -->
            <div class="text-block">
                <h2>Crafted with<br>excellent material.</h2>
                <p>
                    Donec vitae odio quis nisl dapibus malesuada. Nullam ac aliquet velit.
                    Aliquam vulputate velit imperdiet dolor tempor tristique.
                </p>
                <button>Explore</button>
            </div>

            <!-- AUTO SLIDING PRODUCTS - FIXED -->
            <div class="slider-wrapper">
                <div class="products-slider">
                    <!-- Original cards -->
                    <div class="product-card-slider">
                        <img src="https://i.pinimg.com/736x/78/6d/b8/786db82ae41ce0c3f08e488a6c05536c.jpg" alt="Nordic Chair">
                        <h3>Nordic Chair</h3>
                        <p>5,000.00</p>
                    </div>

                    <div class="product-card-slider">
                        <img src="https://i.pinimg.com/1200x/94/b2/f4/94b2f432714249be97912a90aff99cb1.jpg" alt="Kruzo Aero Chair">
                        <h3>Kruzo Aero Chair</h3>
                        <p>70,000.00</p>
                    </div>

                    <div class="product-card-slider">
                        <img src="https://i.pinimg.com/736x/26/92/db/2692dbcd2258aeb9f677bfb6d382f63c.jpg" alt="Ergonomic Chair">
                        <h3>Ergonomic Chair</h3>
                        <p>4,300.00</p>
                    </div>

                    <div class="product-card-slider">
                        <img src="https://i.pinimg.com/736x/db/51/95/db519529496b547c93d1ad8b230559b0.jpg" alt="Modern Lounge">
                        <h3>Modern Lounge</h3>
                        <p>12,500.00</p>
                    </div>

                    <div class="product-card-slider">
                        <img src="https://i.pinimg.com/736x/df/b9/e5/dfb9e5972c6cc1dae2e796c33a2b3c10.jpg" alt="Classic Recliner">
                        <h3>Classic Recliner</h3>
                        <p>15,000.00</p>
                    </div>

                    <div class="product-card-slider">
                        <img src="https://i.pinimg.com/736x/07/aa/e0/07aae090b3702acda5f6cb21cebd16ca.jpg" alt="Luxury Shelf">
                        <h3>Luxury Shelf</h3>
                        <p>9,800.00</p>
                    </div>

                    <div class="product-card-slider">
                        <img src="https://i.pinimg.com/1200x/ea/b8/6c/eab86cd56ed649bafe526fb2d77489e3.jpg" alt="Oak Table">
                        <h3>Oak Table</h3>
                        <p>10,200.00</p>
                    </div>

                    <div class="product-card-slider">
                        <img src="https://i.pinimg.com/1200x/f0/2c/36/f02c368539baaa7799babc92d9c2cbb6.jpg" alt="Wooden Stool">
                        <h3>Wooden Stool</h3>
                        <p>3,800.00</p>
                    </div>

                    <!-- Duplicate cards for infinite scroll effect -->
                    <div class="product-card-slider">
                        <img src="https://i.pinimg.com/736x/78/6d/b8/786db82ae41ce0c3f08e488a6c05536c.jpg" alt="Nordic Chair">
                        <h3>Nordic Chair</h3>
                        <p>5,000.00</p>
                    </div>

                    <div class="product-card-slider">
                        <img src="https://i.pinimg.com/1200x/94/b2/f4/94b2f432714249be97912a90aff99cb1.jpg" alt="Kruzo Aero Chair">
                        <h3>Kruzo Aero Chair</h3>
                        <p>70,000.00</p>
                    </div>

                    <div class="product-card-slider">
                        <img src="https://i.pinimg.com/736x/26/92/db/2692dbcd2258aeb9f677bfb6d382f63c.jpg" alt="Ergonomic Chair">
                        <h3>Ergonomic Chair</h3>
                        <p>4,300.00</p>
                    </div>

                    <div class="product-card-slider">
                        <img src="https://i.pinimg.com/736x/db/51/95/db519529496b547c93d1ad8b230559b0.jpg" alt="Modern Lounge">
                        <h3>Modern Lounge</h3>
                        <p>12,500.00</p>
                    </div>

                    <div class="product-card-slider">
                        <img src="https://i.pinimg.com/736x/df/b9/e5/dfb9e5972c6cc1dae2e796c33a2b3c10.jpg" alt="Classic Recliner">
                        <h3>Classic Recliner</h3>
                        <p>15,000.00</p>
                    </div>

                    <div class="product-card-slider">
                        <img src="https://i.pinimg.com/736x/f5/93/82/f59382dd69db165684ccff46291ea24a.jpg" alt="Luxury Shelf">
                        <h3>Luxury Shelf</h3>
                        <p>9,800.00</p>
                    </div>

                    <div class="product-card-slider">
                        <img src="https://i.pinimg.com/1200x/ea/b8/6c/eab86cd56ed649bafe526fb2d77489e3.jpg" alt="Oak Table">
                        <h3>Oak Table</h3>
                        <p>10,200.00</p>
                    </div>

                    <div class="product-card-slider">
                        <img src="https://i.pinimg.com/736x/5f/2e/65/5f2e65d5aaf4e1e30dbb3290c803706b.jpg" alt="Wooden Stool">
                        <h3>Wooden Stool</h3>
                        <p>3,800.00</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== HERO BANNER (STATIC IMAGE) ===== -->
    <section class="main-banner">
        <div class="banner-content">
            <h1>Elegance</h1>
            <p>Natural Fabrics for Modern Living</p>
            <button>SHOP NOW</button>
            <button class="secondary">VIEW ALL</button>
        </div>
    </section>

    <!-- ===== AUTO SLIDING SHOWCASE SECTION - FIXED ===== -->
    <section class="showcase-section-2">
        <h2>Our Popular Collections</h2>
        <div class="showcase-slider">
            <div class="showcase-card">
                <img src="https://i.pinimg.com/1200x/ac/4d/21/ac4d218e8285c332e1d00384f64f045d.jpg" alt="">
                <div class="details">
                    <h3>Asian Style Velvet Sofa</h3>
                    <p>Professional Furniture</p>
                    <p class="price">48,600.00</p>
                </div>
            </div>

            <div class="showcase-card">
                <img src="https://i.pinimg.com/1200x/7b/73/51/7b73513ae894bf6493e786cdc04cd183.jpg" alt="">
                <div class="details">
                    <h3>Cloud Sectional Sofa</h3>
                    <p>Five Stars China Factory</p>
                    <p class="price">7,642.00</p>
                </div>
            </div>

            <div class="showcase-card">
                <img src="https://i.pinimg.com/736x/ac/11/61/ac1161b1e6712b6e60a00e95c3d9ae0f.jpg" alt="">
                <div class="details">
                    <h3>Compact Wooden Bed</h3>
                    <p>Oikousolid Products</p>
                    <p class="price">40,800.00</p>
                </div>
            </div>

            <div class="showcase-card">
                <img src="https://i.pinimg.com/736x/6f/bf/53/6fbf53e976b078c162cccf87c67ece18.jpg" alt="">
                <div class="details">
                    <h3>Velvet Dining Chair</h3>
                    <p>Ching Yuan</p>
                    <p class="price">20,700.00</p>
                </div>
            </div>

            <div class="showcase-card">
                <img src="https://i.pinimg.com/736x/8d/a8/07/8da8072e3a6a87e749a2228b29d2cf02.jpg" alt="">
                <div class="details">
                    <h3>Chic Floor Chair</h3>
                    <p>Fu-Yao Design</p>
                    <p class="price">27,800.00</p>
                </div>
            </div>

            <div class="showcase-card">
                <img src="https://i.pinimg.com/1200x/e9/f8/2b/e9f82bc62c49d80db79dcf19c693ad0b.jpg" alt="">
                <div class="details">
                    <h3>Luxury Lounge Set</h3>
                    <p>Harmonic Designs</p>
                    <p class="price">60,700.00</p>
                </div>
            </div>

            <div class="showcase-card">
                <img src="https://i.pinimg.com/1200x/86/cf/dc/86cfdc0923adce131f414816be217f4b.jpg" alt="">
                <div class="details">
                    <h3>Asian Style Velvet Sofa</h3>
                    <p>Professional Furniture</p>
                    <p class="price">40,800.00</p>
                </div>
            </div>

            <div class="showcase-card">
                <img src="https://i.pinimg.com/1200x/7b/73/51/7b73513ae894bf6493e786cdc04cd183.jpg" alt="">
                <div class="details">
                    <h3>Cloud Sectional Sofa</h3>
                    <p>Five Stars China Factory</p>
                    <p class="price">70,400.00</p>
                </div>
            </div>

            <!-- Duplicate cards for infinite scroll -->
            <div class="showcase-card">
                <img src="https://i.pinimg.com/1200x/ac/4d/21/ac4d218e8285c332e1d00384f64f045d.jpg" alt="">
                <div class="details">
                    <h3>Asian Style Velvet Sofa</h3>
                    <p>Professional Furniture</p>
                    <p class="price">48,600.00</p>
                </div>
            </div>

            <div class="showcase-card">
                <img src="https://i.pinimg.com/1200x/7b/73/51/7b73513ae894bf6493e786cdc04cd183.jpg" alt="">
                <div class="details">
                    <h3>Cloud Sectional Sofa</h3>
                    <p>Five Stars China Factory</p>
                    <p class="price">7,642.00</p>
                </div>
            </div>

            <div class="showcase-card">
                <img src="https://i.pinimg.com/736x/ac/11/61/ac1161b1e6712b6e60a00e95c3d9ae0f.jpg" alt="">
                <div class="details">
                    <h3>Compact Wooden Bed</h3>
                    <p>Oikousolid Products</p>
                    <p class="price">40,800.00</p>
                </div>
            </div>

            <div class="showcase-card">
                <img src="https://i.pinimg.com/736x/6f/bf/53/6fbf53e976b078c162cccf87c67ece18.jpg" alt="">
                <div class="details">
                    <h3>Velvet Dining Chair</h3>
                    <p>Ching Yuan</p>
                    <p class="price">20,700.00</p>
                </div>
            </div>

            <div class="showcase-card">
                <img src="https://i.pinimg.com/736x/8d/a8/07/8da8072e3a6a87e749a2228b29d2cf02.jpg" alt="">
                <div class="details">
                    <h3>Chic Floor Chair</h3>
                    <p>Fu-Yao Design</p>
                    <p class="price">27,800.00</p>
                </div>
            </div>

            <div class="showcase-card">
                <img src="https://i.pinimg.com/1200x/e9/f8/2b/e9f82bc62c49d80db79dcf19c693ad0b.jpg" alt="">
                <div class="details">
                    <h3>Luxury Lounge Set</h3>
                    <p>Harmonic Designs</p>
                    <p class="price">60,700.00</p>
                </div>
            </div>

            <div class="showcase-card">
                <img src="https://i.pinimg.com/1200x/86/cf/dc/86cfdc0923adce131f414816be217f4b.jpg" alt="">
                <div class="details">
                    <h3>Asian Style Velvet Sofa</h3>
                    <p>Professional Furniture</p>
                    <p class="price">40,800.00</p>
                </div>
            </div>

            <div class="showcase-card">
                <img src="https://i.pinimg.com/1200x/7b/73/51/7b73513ae894bf6493e786cdc04cd183.jpg" alt="">
                <div class="details">
                    <h3>Cloud Sectional Sofa</h3>
                    <p>Five Stars China Factory</p>
                    <p class="price">70,400.00</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Modern Chair Showcase Section -->
    <section class="collection-section">
        <div class="breadcrumb">
           <span>Chairs</span>
        </div>

        <div class="chairs">
            <div class="chair-card">
                <img src="https://i.pinimg.com/736x/ec/a8/a1/eca8a127113470af80dd5c2a563d2b59.jpg" alt="Bureaucrat Chair">
                <div class="chair-info">
                    <span class="name">THE "BUREAUCRAT" CHAIR</span>
                    <span class="price">$1250</span>
                </div>
            </div>

            <div class="chair-card">
                <img src="https://i.pinimg.com/736x/01/17/55/011755358d3b603e4f87a3f081e6a124.jpg" alt="Classic Chair">
                <div class="chair-info">
                    <span class="name">THE "CLASSIC" CHAIR</span>
                    <span class="price">$1589</span>
                </div>
            </div>

            <div class="chair-card">
                <img src="https://i.pinimg.com/736x/2e/55/55/2e5555b23ac304a993c3e7adb61d7aaf.jpg" alt="Executive Chair">
                <div class="chair-info">
                    <span class="name">THE "EXECUTIVE" CHAIR</span>
                    <span class="price">$1425</span>
                </div>
            </div>

            <div class="chair-card">
                <img src="https://i.pinimg.com/1200x/33/31/0e/33310e7febaaff70f922b9f4082bcb51.jpg" alt="Diplomatic Chair">
                <div class="chair-info">
                    <span class="name">THE "DIPLOMATIC" CHAIR</span>
                    <span class="price">$1200</span>
                </div>
            </div>

            <div class="chair-card">
                <img src="https://i.pinimg.com/1200x/a7/58/ac/a758acb5d9a5c700938d47edc7ab0140.jpg" alt="Intelligent Chair">
                <div class="chair-info">
                    <span class="name">THE "INTELLIGENT" CHAIR</span>
                    <span class="price">$1399</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Information Section -->
    <section class="info-section">
        <!-- Block 1 -->
        <div class="info-block">
            <div class="info-image">
                <img src="https://i.pinimg.com/1200x/c4/cb/d0/c4cbd0e7a959852ef27983333f903365.jpg" alt="Chair Image">
            </div>
            <div class="info-text">
                <h2>Elegant Reflections for Modern Spaces</h2>
<p>
          Each mirror we design is a harmony of light and craftsmanship.  
          From contemporary frameless styles to ornate classics,  
          our collection transforms ordinary walls into timeless reflections of elegance.
        </p>                <a href="#">Read More</a>
            </div>
        </div>

        <!-- Block 2 -->
        <div class="info-block">
            <div class="info-image">
                <img src="https://i.pinimg.com/1200x/39/d2/82/39d282219d6d09e00e54337153aa77b5.jpg" alt="Chair Image">
            </div>
            <div class="info-text">
            <h2>Our Philosophy</h2>            
                <p>Every mirror is shaped with precision and purpose.  
          We use only the finest materials and finishes,  
          ensuring that each piece not only reflects your image,  
          but enhances the aesthetic of your home.</p>
                <a href="#">View Details</a>
            </div>
        </div>

        <!-- Block 3 -->
        <div class="info-block">
            <div class="info-image">
                <img src="https://i.pinimg.com/1200x/7e/4b/98/7e4b982c6c10c7d8305e65c2b0c22d19.jpg" alt="Chair Image">
            </div>
            <div class="info-text">
               <h2>Our Legacy</h2>
<p>
          With over 25 years of experience in interior design and craftsmanship,  
          we have curated a mirror collection that resonates with timeless beauty  
          and reflects a legacy of quality and detail.
        </p>                <a href="#">View Details</a>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta">
        <div class="container">
            <h2>Transform Your Space Today</h2>
            <p>Discover our exclusive collection of premium furniture designed to elevate your home's aesthetic and comfort.</p>
            <a href="#" class="btn btn-light">Shop Now</a>
        </div>
    </section>

        <?php include 'includes/footer.php'; ?>

</body>
</html>