<?php include 'includes/header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Furniture Store - Complete Website</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }

        body {
            background: #f3efec;
            color: #333;
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        

        /* Hero Section */
        .hero {
            width: 100%;
            max-width: 1280px;
            margin: 40px auto;
            background: #e7ded7;
            border-radius: 20px;
            padding: 10px 10px;
            position: relative;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 40px;
        }

        /* LEFT TEXT SECTION */
        .left-section {
            width: 38%;
            padding-left: 20px;
        }

        .left-section h1 {
            font-size: 54px;
            font-weight: 600;
            margin-bottom: 20px;
            color: #2b2b2b;
            line-height: 1.2;
        }

        .left-section p {
            font-size: 18px;
            line-height: 1.7;
            color: #4a4a4a;
            margin-bottom: 28px;
        }

        .left-section p strong {
            font-weight: 800;
            color: #1f1f1f;
        }

        .shop-btn {
            background: #2b2c2f;
            color: white;
            padding: 12px 28px;
            border: none;
            font-size: 14px;
            border-radius: 4px;
            cursor: pointer;
            transition: 0.2s;
        }

        .shop-btn:hover {
            background: #000;
        }

        /* ==== IMAGE SECTIONS ==== */

        /* LEFT SIDE DECOR IMAGE */
        .side-img-left {
            width: 20%;
            height: 420px;
            border-radius: 20px;
            overflow: hidden;
        }

        /* RIGHT SIDE DECOR IMAGE */
        .side-img-right {
            width: 20%;
            height: 420px;
            border-radius: 20px;
            overflow: hidden;
        }

        .side-img-left img,
        .side-img-right img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* CENTER ARCH IMAGE */
        .arch-section {
            width: 35%;
            height: 500px;
            border-radius: 300px 300px 0 0;
            overflow: hidden;
            background: #e5d8cf;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .arch-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Grid Section */
        .grid-section {
            padding: 60px 40px;
        }

        .grid-wrapper {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 25px;
        }

        .card {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            height: 260px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .wide-card {
            grid-column: span 2;
            height: 330px;
        }

        .right-stack {
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        .small-card {
            height: 150px;
            border-radius: 12px;
            overflow: hidden;
            position: relative;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .small-card:hover {
            transform: translateY(-5px);
        }

        .card img, 
        .small-card img,
        .wide-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* TEXT INSIDE CARDS */
        .text-box {
            position: absolute;
            top: 22px;
            left: 22px;
            color: #000;
        }

        .text-box h3 {
            font-size: 20px;
            font-weight: 600;
        }

        .text-box p {
            font-size: 14px;
            opacity: 0.8;
            margin-top: 4px;
        }

        .wide-text {
            position: absolute;
            top: 70px;
            left: 35px;
            font-size: 15px;
            color: #000;
        }

        .plus-btn {
            position: absolute;
            left: 35px;
            bottom: 35px;
            width: 32px;
            height: 32px;
            background: #000;
            color: #fff;
            border-radius: 50%;
            font-size: 20px;
            text-align: center;
            line-height: 32px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .plus-btn:hover {
            background: #8B4513;
        }

        /* Masonry Section */
        .masonry-section {
            padding: 60px 40px;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 30px;
            font-weight: 600;
            color: #2c3e50;
        }

        /* ⭐ THE REAL MASONRY LAYOUT */
        .masonry {
            width: 100%;
            max-width: 1200px;
            margin: auto;
            columns: 4;            /* number of columns */
            column-gap: 25px;      /* spacing between columns */
        }

        /* each card behaves like a block inside columns */
        .masonry-item {
            break-inside: avoid;
            margin-bottom: 25px;
            background: #fff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            display: block;
            width: 100%;
            transition: transform 0.3s;
        }

        .masonry-item:hover {
            transform: translateY(-5px);
        }

        .masonry-item img {
            width: 100%;
            height: auto;
            display: block;
        }

        /* TEXT CARDS */
        .text-card {
            padding: 20px;
        }

        .text-card h3 {
            margin-bottom: 10px;
            font-size: 20px;
            font-weight: 700;
            color: #2c3e50;
        }

        .text-card p {
            font-size: 14px;
            line-height: 1.5;
            color: #555;
        }

        .highlight {
            background: #dceae3;
        }

     

     

        /* Responsive Design */
        @media (max-width: 1200px) {
            .hero {
                flex-direction: column;
                padding: 40px 20px;
                gap: 30px;
            }
            
            .left-section, .side-img-left, .side-img-right, .arch-section {
                width: 100%;
            }
            
            .arch-section {
                height: 400px;
                border-radius: 20px;
            }
            
            .side-img-left, .side-img-right {
                height: 300px;
            }
            
            .masonry {
                columns: 3;
            }
            
            .about-container {
                flex-direction: column;
            }
            
            .grid-wrapper {
                grid-template-columns: 1fr 1fr;
            }
            
            .wide-card {
                grid-column: span 1;
            }
        }

        @media (max-width: 992px) {
            nav ul {
                gap: 25px;
            }
            
            .search-box input {
                width: 150px;
            }
            
            .masonry {
                columns: 2;
            }
        }

        @media (max-width: 768px) {
            .mobile-menu {
                display: block;
            }
            
            nav ul {
                display: none;
                position: absolute;
                top: 70px;
                left: 0;
                width: 100%;
                background-color: white;
                flex-direction: column;
                box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
                padding: 20px 0;
                text-align: center;
            }
            
            nav ul.show {
                display: flex;
            }
            
            nav ul li {
                padding: 10px 0;
            }
            
            .search-box input {
                width: 120px;
            }
            
            .masonry {
                columns: 2;
            }
            
            .left-section h1 {
                font-size: 40px;
            }
            
            .about-stats {
                flex-direction: column;
                gap: 20px;
            }
            
            footer {
                padding: 60px 30px 30px;
            }
            
            .grid-wrapper {
                grid-template-columns: 1fr;
            }
            
            .wide-card {
                grid-column: span 1;
            }
        }

        @media (max-width: 576px) {
            .header-container {
                padding: 10px 0;
            }
            
            .logo-text {
                font-size: 20px;
            }
            
            .search-box {
                display: none;
            }
            
            .action-icons {
                gap: 15px;
            }
            
            .masonry {
                columns: 1;
            }
            
            .masonry-section, .grid-section {
                padding: 40px 20px;
            }
            
            .left-section h1 {
                font-size: 32px;
            }
            
            .left-section p {
                font-size: 16px;
            }
            
            .footer-content {
                flex-direction: column;
                gap: 30px;
            }
        }
    </style>
</head>
<body>
    

    <!-- Hero Section -->
    <div class="container">
        <div class="hero">
            <!-- LEFT TEXT -->
            <div class="left-section">
                <h1>Best mirrors, armchairs and sofas</h1>

                <p>
                    Browse our collections of <strong>mirrors</strong>, <strong>armchairs</strong> 
                    and <strong>sofas</strong>.
                </p>

                <button class="shop-btn">SHOP THE COLLECTION</button>
            </div>

            <!-- LEFT DECOR IMAGE -->
            <div class="side-img-left">
                <img src="https://i.pinimg.com/1200x/93/ff/f1/93fff18fc8a12d68173d17dbd380f615.jpg">
            </div>

            <!-- MAIN ARCH IMAGE -->
            <div class="arch-section">
                <img class="arch-img" 
                     src="https://i.pinimg.com/1200x/15/0f/9c/150f9cbedeae59238ec8f3c7fbe85776.jpg">
            </div>

            <!-- RIGHT DECOR IMAGE -->
            <div class="side-img-right">
                <img src="https://i.pinimg.com/736x/48/41/70/4841707bc7d1746f327796e47a4d0ab1.jpg">
            </div>
        </div>
    </div>

    <!-- Grid Section -->
    <div class="grid-section">
        <h2>Featured Collections</h2>
        <div class="grid-wrapper">

            <!-- Row 1 — Card 1 -->
            <div class="card">
                <img src="https://i.pinimg.com/736x/66/fe/49/66fe496bbf4d748b0b9e925bd7d5a9f3.jpg">
                <div class="text-box">
                    <h3>Bedroom Furniture</h3>
                    <p>High Quality</p>
                </div>
            </div>

            <!-- Row 1 — Card 2 -->
            <div class="card">
                <img src="https://i.pinimg.com/736x/5b/1c/a3/5b1ca349d41fa96513d5121abccd0be9.jpg">
                <div class="text-box" style="top: 150px;">
                    <h3>Bedroom</h3>
                    <p>Bookcase</p>
                </div>
            </div>

            <!-- Row 1 — Card 3 -->
            <div class="card">
                <img src="https://i.pinimg.com/736x/e5/53/a5/e553a558b266a75ac4f32d7d4c1a60a6.jpg">
                <div class="text-box" style="top: 30px;">
                    <h3>Comfort Beds</h3>
                </div>
            </div>

            <!-- Row 2 — Wide Left Card -->
            <div class="card wide-card">
                <img src="https://i.pinimg.com/1200x/e2/94/13/e29413ac488d7fd37ff260963606ae55.jpg">
                <div class="wide-text">Outdoor Pouf</div>
                <div class="plus-btn">+</div>
            </div>

            <!-- Row 2 — Right Side Two Cards -->
            <div class="right-stack">

                <!-- Small Card 1 -->
                <div class="small-card">
                    <img src="https://i.pinimg.com/1200x/e0/e8/b3/e0e8b314665fc60614ea5688947dbe25.jpg">
                    <div class="text-box">
                        <h3>Modern Wall Shelf</h3>
                        <p>Minimal Wood Design</p>
                    </div>
                </div>

                <!-- Small Card 2 -->
                <div class="small-card">
                    <img src="https://i.pinimg.com/1200x/5e/83/70/5e83703e2bd0a72e581f70a811b08440.jpg">
                    <div class="text-box">
                        <h3>Luxury Flower Vase</h3>
                        <p>Handcrafted Style</p>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <!-- Masonry Section -->
    <div class="masonry-section">
        <h2>Lighting Product Collections</h2>

        <div class="masonry">
            <!-- COLUMN ITEMS - EXACT LIKE YOUR SCREENSHOT -->

            <div class="masonry-item">
                <img src="https://i.pinimg.com/736x/62/7a/50/627a50f2398ec3064d0aa46adb2c9471.jpg">
            </div>

            <div class="masonry-item">
                <img src="https://i.pinimg.com/736x/f6/a3/7f/f6a37f441ce5d6f7d86cebb8182515d9.jpg">
            </div>

            <div class="masonry-item">
                <img src="https://i.pinimg.com/736x/d1/05/b8/d105b8206af59ed368ce2e08cc68ea56.jpg">
            </div>

            <!-- GLADÖM TEXT CARD -->
            <div class="masonry-item text-card">
                <h3>Soft Glow Bedside Lamp</h3>
                <p>A warm bedside lamp designed to add soft cozy lighting to modern homes.</p>
            </div>

            <div class="masonry-item">
                <img src="https://i.pinimg.com/736x/c3/7c/af/c37caff1e2840ad25d103b2af31afb8d.jpg">
            </div>

            <div class="masonry-item">
                <img src="https://i.pinimg.com/736x/df/2a/ed/df2aedefdc3eb298887a6812c7b4f702.jpg">
            </div>

            <!-- HÅLLAN LARGE TEXT CARD -->
            <div class="masonry-item text-card highlight">
                <h3>Warm Ambient Lighting</h3>
                <p>Premium pendant ceiling lights made to enhance your dining and living rooms.</p>
            </div>

            <div class="masonry-item">
                <img src="https://i.pinimg.com/1200x/de/3b/57/de3b57d6d5e78a99ecbf224e85854f56.jpg">
            </div>

            <div class="masonry-item">
                <img src="https://i.pinimg.com/736x/e7/d8/f7/e7d8f7aa8611e792b83925ce53f8b498.jpg">
            </div>

            <div class="masonry-item">
                <img src="https://i.pinimg.com/1200x/ec/8b/49/ec8b491590dcf76cc60f2b8e357e0832.jpg">
            </div>

        </div>
    </div>

    <!-- why choose us Section -->
     

    

    

    

    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu').addEventListener('click', function() {
            document.getElementById('nav-menu').classList.toggle('show');
        });
        
        // Sticky header effect on scroll
        window.addEventListener('scroll', function() {
            const header = document.querySelector('header');
            if (window.scrollY > 50) {
                header.style.padding = '5px 0';
                header.style.boxShadow = '0 2px 10px rgba(0, 0, 0, 0.1)';
            } else {
                header.style.padding = '0';
                header.style.boxShadow = '0 2px 15px rgba(0, 0, 0, 0.1)';
            }
        });
    </script>
            <?php include 'includes/footer.php'; ?>

</body>
</html>