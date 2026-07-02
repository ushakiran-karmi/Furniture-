<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Furniture Footer</title>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: "Poppins", sans-serif;
    }

    footer {
        width: 100%;
        background: url('') center/cover no-repeat;
        position: relative;
        padding: 80px 60px 40px;
        color: #fff;
    }

    footer::before {
        content: "";
        position: absolute;
        inset: 0;
        background: rgba(0,0,0,0.65);
        backdrop-filter: blur(2px);
    }

    .footer-content {
        position: relative;
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 50px;
        z-index: 10;
    }

    .footer-col {
        flex: 1;
        min-width: 260px;
    }

    .footer-logo img {
        height: 55px;
    }

    .footer-logo h2 {
        margin-top: 15px;
        font-size: 22px;
        text-transform: uppercase;
        font-weight: 600;
        letter-spacing: 1px;
    }

    .footer-col p {
        margin: 15px 0;
        color: #ccc;
        line-height: 1.7;
        max-width: 300px;
    }

    .footer-col h3 {
        margin-bottom: 20px;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 18px;
        font-weight: 600;
    }

    .footer-links a {
        display: block;
        color: #ddd;
        margin-bottom: 10px;
        text-decoration: none;
        transition: 0.3s;
    }

    .footer-links a:hover {
        color: #fff;
    }

    .footer-contact div {
        margin-bottom: 15px;
        color: #ddd;
        font-size: 14px;
        line-height: 1.6;
    }

    /* Social Icons */
    .social-icons {
        display: flex;
        gap: 15px;
        margin-top: 15px;
    }

    .social-icons a {
        width: 38px;
        height: 38px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 6px;
        border: 1px solid #fff;
        transition: 0.3s;
    }

    .social-icons a:hover {
        background: #fff;
    }

    .social-icons svg {
        width: 20px;
        height: 20px;
        stroke: white;
        transition: 0.3s;
    }

    .social-icons a:hover svg {
        stroke: black;
    }

    footer hr {
        border: none;
        border-top: 1px solid #777;
        margin: 50px 0 20px;
        opacity: 0.4;
        z-index: 10;
        position: relative;
    }

    .footer-bottom {
        text-align: center;
        color: #ccc;
        font-size: 14px;
        position: relative;
        z-index: 10;
    }

</style>
</head>

<body>

<footer>

    <div class="footer-content">

        <!-- LOGO + ABOUT -->
        <div class="footer-col footer-logo">
            <img src="images/logo.png" alt="Furniture Logo">
            <h2>FURNITURE</h2>
            <p>Premium handcrafted furniture designed for modern living.  
               Timeless quality, elegant design, and a touch of luxury.</p>

            <!-- REAL SOCIAL MEDIA ICONS -->
            <div class="social-icons">
                <!-- Facebook -->
                <a href="#">
                    <svg fill="none" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M18 2h-3c-1.7 0-3 1.3-3 3v3H9v4h3v10h4V12h3l1-4h-4V5c0-.3.2-1 1-1h3V2z"/>
                    </svg>
                </a>

                <!-- Twitter / X -->
                <a href="#">
                    <svg fill="none" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M4 4l16 16M20 4L4 20"/>
                    </svg>
                </a>

                <!-- Instagram -->
                <a href="#">
                    <svg fill="none" stroke-width="2" viewBox="0 0 24 24">
                        <rect x="3" y="3" width="18" height="18" rx="4"/>
                        <circle cx="12" cy="12" r="4"/>
                        <circle cx="17" cy="7" r="1"/>
                    </svg>
                </a>
            </div>
        </div>

        <!-- QUICK LINKS -->
        <div class="footer-col">
            <h3>Quick Links</h3>
            <div class="footer-links">
                <a href="#">Home</a>
                <a href="#">About Us</a>
                <a href="#">Products</a>
                <a href="#">Stores</a>
                <a href="#">Contact</a>
            </div>
        </div>

        <!-- WORKING HOURS -->
        <div class="footer-col">
            <h3>Working Hours</h3>
            <div class="footer-contact">
                <div><strong>Mon - Fri</strong><br>9am - 8pm</div>
                <div><strong>Weekend</strong><br>10am - 6pm</div>
            </div>
        </div>

        <!-- CONTACT INFO -->
        <div class="footer-col">
            <h3>Contact</h3>
            <div class="footer-contact">
                <div>123 Luxury Street, New York, USA</div>
                <div>(+91) 98765-43210</div>
                <div>(+91) 78945-67890</div>
                <div>support@furniture.com</div>
            </div>
        </div>

    </div>

    <hr>

    <div class="footer-bottom">© 2025 Furniture. All Rights Reserved.</div>

</footer>

</body>
</html>
