<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>AC Services Hyderabad</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:Inter, sans-serif;
}
body{
  background:#fff;
  color:#222;
  overflow-x:hidden;
}

/* ================= HERO ================= */
.hero{
  position:relative;
  min-height:600px;
  height:80vh;
  max-height:800px;
  overflow:visible; /* Changed to visible */
  display:flex;
  align-items:center;
}

.hero-video-container {
  position:absolute;
  top:0;
  left:0;
  width:100%;
  height:100%;
  z-index:1;
  overflow:hidden;
}

.hero-video {
  position:absolute;
  top:50%;
  left:50%;
  transform:translate(-50%, -50%);
  min-width:100%;
  min-height:100%;
  width:auto;
  height:auto;
}

.hero-overlay {
  position:absolute;
  top:0;
  left:0;
  width:100%;
  height:100%;
  z-index:2;
  background: rgba(0, 0, 0, 0.3); /* Slightly darker for better text contrast */
}

.hero-inner{
  position:relative;
  max-width:1250px;
  margin:auto;
  padding:0 20px;
  width:100%;
  display:grid;
  grid-template-columns:1.2fr .8fr;
  gap:50px;
  align-items:center;
  z-index:3;
}
.hero h1{
  font-size:40px;
  color: #fff;
  margin-bottom:15px;
  text-shadow:2px 2px 8px rgba(0,0,0,0.7);
}

.hero-tags{
  display:flex;
  gap:15px;
  margin-bottom:28px;
  flex-wrap:wrap;
}
.hero-tags span{
  background:rgba(255, 255, 255, 0.9);
  padding:8px 14px;
  border-radius:6px;
  font-size:13px;
  color:#333;
  border:1px solid rgba(255,255,255,0.9);
  font-weight:500;
}
.hero-btns a{
  text-decoration:none;
  padding:12px 22px;
  border-radius:25px;
  font-size:14px;
  font-weight:600;
  margin-right:10px;
  display:inline-block;
}
.btn-call{
  background:#0b2f6a;
  color:#fff;
}
.btn-whatsapp{
  background:#25d366;
  color:#fff;
}

/* Enquiry form */
.enquiry{
  background: #fff;
  padding:25px;
  border-radius:12px;
  box-shadow:0 20px 40px rgba(0,0,0,.25);
  z-index: 4;
}
.enquiry h3{
  margin-bottom:15px;
  font-size:18px;
  color: #960a36ff;
}
.enquiry input,
.enquiry select,
.enquiry textarea{
  width:100%;
  padding:10px;
  margin-bottom:10px;
  border:1px solid #ddd;
  border-radius:6px;
  font-size:14px;
}
.enquiry button{
  width:100%;
  background: #960a36ff;
  border:none;
  padding:11px;
  color: #fff;
  font-weight:600;
  border-radius:6px;
  cursor:pointer;
  transition: all 0.3s ease;
}
.enquiry button:hover {
  background: #b80e43;
  transform: translateY(-2px);
}

/* Desktop form positioning - half on hero, half outside */
.desktop-form {
  position: absolute;
  right: 20px;
  bottom: -100px; /* Adjust this value to control how much extends below hero */
  width: 380px;
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 20px 40px rgba(0,0,0,0.25);
  z-index: 10;
  padding: 25px;
}

/* Mobile form positioning */
.mobile-form {
  display: none; /* Hidden by default on desktop */
}

/* ================= ABOUT ================= */
.about-section{
  padding:90px 0;
  position: relative;
  z-index: 2;
}

.about-container{
  max-width:1200px;
  margin:auto;
  padding:0 20px;
  display:grid;
  grid-template-columns:1.1fr 0.9fr;
  gap:70px;
}

/* ================= LEFT CONTENT ================= */
.about-left small{
  color: #a5a5a5;
  font-weight:600;
  letter-spacing:1px;
  display:block;
  margin-bottom:12px;
}

.about-left h2{
  font-size:38px;
  font-weight:800;
  color: #960a36ff;
  margin-bottom:22px;
}

.about-left p{
  font-size:15.5px;
  line-height:1.85;
  color: #141313ff;
  margin-bottom:18px;
}

.about-call-btn{
  margin-top:24px;
  display:inline-flex;
  align-items:center;
  gap:10px;
  padding:14px 32px;
  background: #960a36ff;
  color:#fff;
  border-radius:30px;
  font-size:15px;
  font-weight:600;
  text-decoration:none;
  transition: all 0.3s ease;
}
.about-call-btn:hover {
  background: #b80e43;
  transform: translateY(-2px);
}

/* ================= RIGHT IMAGE AREA ================= */
.about-right{
  position:relative;
}

/* DOT PATTERNS – MATCH IMAGE */
.dots{
  position:absolute;
  width:130px;
  height:70px;
  background-image: radial-gradient(#141313ff 1.5px, transparent 1.0px);
  background-size:10px 10px;
  opacity:.45;
}

.dots.top{
  top:2px;
  right:-30px;
}

.dots.bottom{
  bottom:2px;
  left:-30px;
}

/* IMAGE GRID (CROSS STYLE) */
.image-grid{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:18px;
}

/* COMMON IMAGE STYLE */
.image-grid img{
  width:100%;
  object-fit:cover;
  transition:transform .4s ease;
  border-radius:10px;
}

.image-grid img:hover{
  transform:scale(1.05);
}

/* BIG + SMALL SIZES */
.big{
  height:250px;
}

.small{
  height:170px;
}

/* CROSS POSITIONS - ALL 4 IMAGES VISIBLE */
.cross-1{ 
  grid-column:1; 
  grid-row:1; 
  display:block;
}
.cross-2{ 
  grid-column:2; 
  grid-row:1; 
  margin-top:80px;
  display:block;
}
.cross-3{ 
  grid-column:1; 
  grid-row:2; 
  display:block;
}
.cross-4{ 
  grid-column:2; 
  grid-row:2; 
  display:block;
}

/* ================= SERVICES ================= */
.services-section{
  max-width:1200px;
  margin:80px auto;
  padding:0 20px;
}

.services-title{
  text-align:center;
  margin-bottom:50px;
}

.services-title h2{
  font-size:32px;
  font-weight:700;
  color: #960a36ff;
}



/* ===== DESKTOP GRID ===== */
.services-grid{
  display:grid;
  grid-template-columns:repeat(3,1fr);
  gap:25px; /* Reduced gap */
}

/* ===== MOBILE SCROLL ===== */
.services-scroll-container {
  display:none;
  overflow-x:auto;
  overflow-y:hidden;
  padding:10px 0 30px;
  margin:0 -20px;
  scrollbar-width:thin;
  scrollbar-color: #960a36ff #f0f0f0;
  -webkit-overflow-scrolling:touch;
}

.services-scroll-container::-webkit-scrollbar {
  height:6px;
}

.services-scroll-container::-webkit-scrollbar-track {
  background:#f0f0f0;
  border-radius:3px;
}

.services-scroll-container::-webkit-scrollbar-thumb {
  background:#0b2d8f;
  border-radius:3px;
}

.services-scroll-wrapper {
  display:flex;
  gap:15px; /* Reduced gap */
  padding:0 20px;
  width:max-content;
}

/* ===== CARD ===== */
.service-card{
  background: #f4f3ef;
  border-radius:6px;
  overflow:hidden;
  box-shadow:0 10px 25px rgba(0,0,0,0.08);
  display:flex;
  flex-direction:column;
  width:100%; /* Full width in desktop grid */
}

/* Desktop card width */
.services-grid .service-card {
  width:100%;
}

/* Mobile scroll card width */
.services-scroll-wrapper .service-card {
  min-width:280px; /* Reduced from 300px */
  width:280px; /* Fixed width for mobile */
}

.service-card img{
  width:100%;
  height:180px; /* Reduced height */
  object-fit:cover;
}

.service-content{
  padding:18px; /* Reduced padding */
  display:flex;
  flex-direction:column;
  flex:1;
}

.service-content h3{
  font-size:16px; /* Reduced font size */
  font-weight:700;
  color: #141313ff;
  margin-bottom:8px;
  line-height:1.3;
}

.service-content p{
  font-size:13px; /* Reduced font size */
  color: #666;
  line-height:1.5;
  margin-bottom:15px;
}

/* ===== BUTTON ===== */
.book-btn{
  margin-top:auto;
  align-self:flex-start;
  padding:8px 18px; /* Reduced padding */
  font-size:12px; /* Reduced font size */
  font-weight:600;
  color: #fff;
  border:none;
  border-radius:25px;
  background: #960a36ff;
  cursor:pointer;
  transition:0.3s;
}

.book-btn:hover{
  opacity:0.9;
  transform:translateY(-1px);
}

/* ================= WHAT TO EXPECT ================= */
.expect-section{
  position:relative;
  padding:60px 0 80px;
  overflow:hidden;
}

/* LEFT GREY CURVE (INCREASED) */
.expect-section::before{
  content:"";
  position:absolute;
  width:750px;
  height:650px;
  background:#d9dce8;
  border-radius:50%;
  left:-320px;
  top:-300px;
  z-index:1;
}

/* RIGHT AQUA CURVE (INCREASED) */
.expect-section::after{
  content:"";
  position:absolute;
  width:1200px;
  height:700px;
  background: #c9f2ef;
  border-radius:50%;
  right:-520px;
  bottom:-320px;
  z-index:1;
}

/* ================= CONTAINER ================= */
.expect-container{
  position:relative;
  max-width:1180px;
  margin:auto;
  padding:0 20px;
  z-index:2;
}

/* ================= TITLE ================= */
.expect-title{
  text-align:center;
  margin-bottom:45px;
}

.expect-title h2{
  font-size:34px;
  font-weight:700;
  color: #960a36ff;
}

/* ================= CONTENT ================= */
.expect-content{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:60px;
  align-items:center;
}

/* LEFT IMAGE */
.expect-image img{
  width:100%;
  max-width:550px;
  display:block;
  transition:transform .45s ease;
}

.expect-image img:hover{
  transform:scale(1.06);
}

/* RIGHT TEXT */
.expect-text{
  position:relative;
  z-index:10;
}

.expect-text h3{
  font-size:24px;
  font-weight:700;
  margin-bottom:26px;
  color: #111;
}

/* ITEM */
.expect-item{
  display:flex;
  gap:16px;
  margin-bottom:22px;
  align-items:flex-start;
}

/* ICON IMAGE ONLY */
.icon-img{
  width:56px;
  height:56px;
  flex-shrink:0;
}

.icon-img img{
  width:100%;
  height:100%;
  object-fit:contain;
}

/* TEXT */
.expect-item strong{
  display:block;
  font-size:16px;
  font-weight:600;
  margin-bottom:4px;
  color: #2c2c2c;
}

.expect-item p{
  font-size:14.5px;
  line-height:1.6;
  color:#444;
}

/* CALL BUTTON */
.expect-call-btn{
  margin-top:18px;
  display:inline-flex;
  align-items:center;
  gap:10px;
  padding:13px 28px;
  background: #960a36ff;
  color: #fff;
  border-radius:30px;
  font-size:14px;
  font-weight:600;
  text-decoration:none;
  transition: all 0.3s ease;
}
.expect-call-btn:hover {
  background: #b80e43;
  transform: translateY(-2px);
}

/* ================= TYPES OF AC ================= */
.ac-section{
  max-width:1300px;
  margin:60px auto;
  padding:0 20px;
  text-align:center;
}

.ac-section h2{
  font-size:26px;
  font-weight:600;
  margin-bottom:40px;
  color: #960a36ff;
}

/* DESKTOP GRID */
.ac-grid{
  display:grid;
  grid-template-columns:repeat(4,1fr);
  gap:25px; /* Reduced gap */
}

/* MOBILE SCROLL */
.ac-scroll-container {
  display:none;
  overflow-x:auto;
  overflow-y:hidden;
  padding:10px 0 30px;
  margin:0 -20px;
  scrollbar-width:thin;
  scrollbar-color: #960a36ff #960a36ff; ;
  -webkit-overflow-scrolling:touch;
}

.ac-scroll-container::-webkit-scrollbar {
  height:6px;
}

.ac-scroll-container::-webkit-scrollbar-track {
  background: #960a36ff;
  border-radius:3px;
}

.ac-scroll-container::-webkit-scrollbar-thumb {
  background: #960a36ff;
  border-radius:3px;
}

.ac-scroll-wrapper {
  display:flex;
  gap:15px; /* Reduced gap */
  padding:0 20px;
  width:max-content;
}

/* CARD */
.ac-card{
  background:#fff;
  border:1px solid #e6e6e6;
  border-radius:12px;
  padding:18px; /* Reduced padding */
  display:flex;
  flex-direction:column;
  align-items:center;
  justify-content:center;
  height:200px; /* Reduced height */
  min-width:200px; /* Reduced width */
  transition:transform 0.3s, box-shadow 0.3s;
}

.ac-card:hover{
  transform:translateY(-5px);
  box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

/* IMAGE */
.ac-card img{
  max-height:100px; /* Reduced height */
  object-fit:contain;
  margin-bottom:12px; /* Reduced margin */
}

/* NAME */
.ac-card h4{
  font-size:13px; /* Reduced font size */
  font-weight:600;
  text-transform:uppercase;
  color: #333;
  text-align:center;
  line-height:1.3;
}

/* ================= BOOKING POPUP ================= */
.popup-overlay {
  display:none;
  position:fixed;
  top:0;
  left:0;
  width:100%;
  height:100%;
  background:rgba(0,0,0,0.7);
  z-index:1000;
  justify-content:center;
  align-items:center;
}

.popup-content {
  background:#fff;
  width:90%;
  max-width:500px;
  border-radius:12px;
  padding:30px;
  box-shadow:0 20px 50px rgba(0,0,0,0.3);
  position:relative;
}

.popup-close {
  position:absolute;
  top:15px;
  right:15px;
  background:none;
  border:none;
  font-size:24px;
  cursor:pointer;
  color:#666;
  padding:0;
  width:30px;
  height:30px;
  display:flex;
  align-items:center;
  justify-content:center;
}

.popup-close:hover {
  color:#000;
}

.popup-title {
  font-size:24px;
  color: #960a36ff;
  margin-bottom:20px;
  text-align:center;
}

.popup-service-name {
  background: #f0f8ff;
  padding:15px;
  border-radius:8px;
  margin-bottom:25px;
  text-align:center;
  border-left:4px solid ;
}

.popup-service-name h4 {
  margin:0;
  color: #141313ff;
  font-size:18px;
}

.popup-form input,
.popup-form select,
.popup-form textarea {
  width:100%;
  padding:12px;
  margin-bottom:15px;
  border:1px solid #ddd;
  border-radius:6px;
  font-size:15px;
}

.popup-form textarea {
  min-height:100px;
  resize:vertical;
}

.popup-submit {
  width:100%;
  background: #960a36ff;
  color:#fff;
  border:none;
  padding:14px;
  border-radius:8px;
  font-size:16px;
  font-weight:600;
  cursor:pointer;
  transition:0.3s;
}

.popup-submit:hover {
  opacity:0.9;
  transform:translateY(-2px);
}

/* ================= RESPONSIVE ================= */
@media(max-width:900px){
 .hero{
  position:relative;
  min-height:800px;
  height:110vh;
  max-height:800px;
  display:flex;
  align-items:center;
  padding-bottom: 800px; /* Add padding to accommodate the extending form */
  overflow: visible; /* Ensure content can extend beyond */
}
  .hero-video {
    width:100%;
    height:100%;
    object-fit:cover;
  }
  
  .hero-inner{
    grid-template-columns:1fr;
    gap:30px;
    position: relative;
  }
  
  /* HERO CONTENT CENTERING */
  .hero h1 {
    text-align: center;
    font-size: 32px;
    color: #fff;
  }
  
  .hero-tags {
    justify-content: center;
    margin-bottom: 30px;
  }
  
  .hero-btns {
    display: flex;
    flex-direction: column;
    gap: 12px;
    align-items: center;
    margin-bottom: 40px;
  }
  
  .hero-btns a {
    width: 100%;
    max-width: 300px;
    text-align: center;
    margin-right: 0;
    padding: 14px 24px;
    font-size: 15px;
    font-weight: 600;
  }
  
  /* Hide desktop form on mobile */
  .desktop-form {
    display: none !important;
  }
  
  /* Mobile form positioning - half on hero, half below */
  .mobile-form {
    display: block !important;
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
    bottom: -500px; /* This positions half the form below hero */
    width: 90%;
    max-width: 500px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.2);
    z-index: 10;
    padding: 25px;
    margin-top: 0;
  }
  
  .mobile-form h3 {
    text-align: center;
    color: #960a36ff;
    font-size: 20px;
    margin-bottom: 0px;
    padding-bottom: 5px;
    border-bottom: 2px solid #960a36ff;
  }
  
  .mobile-form input,
  .mobile-form select,
  .mobile-form textarea {
    background: #fff;
    border: 1px solid #e0e0e0;
    padding: 12px 15px;
    font-size: 14px;
    margin-bottom: 15px;
    border-radius: 8px;
    transition: all 0.3s ease;
  }
  
  .mobile-form input:focus,
  .mobile-form select:focus,
  .mobile-form textarea:focus {
    border-color: #960a36ff;
    outline: none;
    box-shadow: 0 0 0 3px rgba(150, 10, 54, 0.1);
  }
  
  .mobile-form button {
    background: #960a36ff;
    color: white;
    padding: 14px;
    font-size: 16px;
    font-weight: 600;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-top: 10px;
  }
  
  .mobile-form button:hover {
    background: #b80e43;
    transform: translateY(-2px);
  }
  
  .about-container{
    grid-template-columns:1fr;
    margin-top: 80px; /* Space for the extending form */
  }
  
  .image-grid{
    grid-template-columns:1fr 1fr;
    gap:15px;
  }
  
  .big,.small{
    height:200px; /* Reduced height */
  }
  
  .dots{
    display:none;
  }
  
  .expect-content{
    grid-template-columns:1fr;
    text-align:center;
  }
  
  .expect-image img{
    margin:auto;
  }
  
  .expect-item{
    justify-content:center;
  }
  
  /* Show mobile scroll, hide desktop grid */
  .services-grid {
    display:none;
  }
  
  .services-scroll-container {
    display:block;
  }
  
  .ac-grid {
    display:none;
  }
  
  .ac-scroll-container {
    display:block;
  }
}

@media(max-width:768px) {
  .hero h1 {
    font-size:28px;
  }
  
  .hero-tags span {
    padding: 6px 12px;
    font-size: 12px;
  }
  
  .hero-btns a {
    max-width: 280px;
    padding: 12px 20px;
  }
  
  .mobile-form {
    bottom: -110px;
    padding: 22px 18px;
    width: 92%;
  }
  
  .mobile-form h3 {
    font-size: 18px;
  }
  
  .about-left h2 {
    font-size:30px;
  }
  
  .services-title h2 {
    font-size:28px;
  }
  
  .expect-title h2 {
    font-size:28px;
  }
  
  .ac-section h2 {
    font-size:24px;
  }
  
  .services-scroll-wrapper .service-card {
    min-width:260px; /* Further reduced for mobile */
    width:260px;
  }
  
  .ac-card {
    min-width:180px;
    height:180px;
  }
}

@media(max-width:600px){
  .hero {
    padding: 30px 0 160px;
  }
  
  .hero-btns a {
    max-width: 260px;
  }
  
  .hero-tags{
    gap:8px;
  }
  
  .hero-tags span{
    padding:6px 12px;
    font-size:12px;
  }
  
  .popup-content {
    width:95%;
    padding:20px;
  }
  
  .services-scroll-wrapper .service-card {
    min-width:240px;
    width:240px;
  }
  
  .ac-card {
    min-width:160px;
    height:160px;
  }
  
  .mobile-form {
    bottom: -100px;
    padding: 20px 15px;
  }
  
  .mobile-form input,
  .mobile-form select,
  .mobile-form textarea {
    padding: 10px 12px;
    font-size: 13px;
  }
  
  .mobile-form button {
    padding: 12px;
    font-size: 15px;
  }
}

@media(max-width:480px) {
  .hero {
    min-height: auto;
    padding: 25px 0 150px;
  }
  
  .hero h1 {
    font-size: 24px;
  }
  
  .hero-btns a {
    max-width: 240px;
  }
  
  .hero-inner {
    gap:25px;
  }
  
  .about-left h2 {
    font-size:26px;
  }
  
  .service-content h3 {
    font-size:15px;
  }
  
  .expect-text h3 {
    font-size:20px;
  }
  
  .services-scroll-wrapper .service-card {
    min-width:220px;
    width:220px;
  }
  
  .ac-card {
    min-width:140px;
    height:150px;
    padding:15px;
  }
  
  .ac-card h4 {
    font-size:12px;
  }
  
  .image-grid {
    grid-template-columns:1fr;
  }
  
  .cross-1,
  .cross-2,
  .cross-3,
  .cross-4 {
    grid-column:1;
    margin-top:0;
  }
  
  .cross-2 {
    grid-row:2;
  }
  
  .cross-3 {
    grid-row:3;
  }
  
  .cross-4 {
    grid-row:4;
  }
  
  .mobile-form {
    bottom: -90px;
    padding: 18px 12px;
  }
  
  .mobile-form h3 {
    font-size: 16px;
  }
}

/* For very small mobile screens */
@media(max-width:360px) {
  .hero h1 {
    font-size:22px;
  }
  
  .hero-btns a {
    max-width: 220px;
  }
  
  .services-scroll-wrapper .service-card {
    min-width:200px;
    width:200px;
  }
  
  .ac-card {
    min-width:120px;
    height:140px;
    padding:12px;
  }
  
  .ac-card img {
    max-height:70px;
  }
  
  .mobile-form {
    bottom: -80px;
    padding: 15px 10px;
  }
  
  .mobile-form h3 {
    font-size: 15px;
  }
  
  .mobile-form input,
  .mobile-form select,
  .mobile-form textarea {
    padding: 8px;
    font-size: 12px;
  }
  
  .mobile-form button {
    padding: 10px;
    font-size: 14px;
  }
}
</style>
</head>

<body>

<!-- HERO SECTION -->
<section class="hero">
  <!-- Video Background -->
  <div class="hero-video-container">
    <video class="hero-video" autoplay muted loop playsinline>
      <source src="images/ac.mp4" type="video/mp4">
      Your browser does not support the video tag.
    </video>
  </div>
  
  <!-- Overlay -->
  <div class="hero-overlay"></div>
  
  <div class="hero-inner">
    <div>
      <h1>Trusted Air Conditioner Services in Hyderabad</h1>
      <div class="hero-tags">
        <span>AC Repair</span>
        <span>AC Installation</span>
        <span>AC Maintenance</span>
        <span>24/7 Service</span>
        <span>Expert Technicians</span>
      </div>

      <div class="hero-btns">
        <a href="tel:9704535039" class="btn-call">CALL NOW</a>
        <a href="#" class="btn-whatsapp" onclick="whatsappDirect()">WHATSAPP</a>
      </div>
    </div>

    <!-- Desktop form (half on hero, half outside) -->
    <div class="enquiry desktop-form">
      <h3>Get an Enquiry</h3>
      <input type="text" placeholder="Name" id="enquiryNameDesktop" required>
      <input type="tel" placeholder="Phone" id="enquiryPhoneDesktop" required>
      <select id="enquiryServiceDesktop" required>
        <option value="">Select Service</option>
        <option value="AC Repair">AC Repair</option>
        <option value="AC Installation">AC Installation</option>
        <option value="AC Maintenance">AC Maintenance</option>
        <option value="AC Uninstallation">AC Uninstallation</option>
        <option value="AC Gas Refill">AC Gas Refill</option>
        <option value="Other">Other</option>
      </select>
      <textarea placeholder="Message" id="enquiryMessageDesktop"></textarea>
      <button type="button" onclick="submitEnquiryDesktop()">SUBMIT</button>
    </div>
  </div>
  
  <!-- Mobile form - positioned absolutely to extend below hero -->
  <div class="enquiry mobile-form">
    <h3>Get an Enquiry</h3>
    <input type="text" placeholder="Name" id="enquiryNameMobile" required>
    <input type="tel" placeholder="Phone" id="enquiryPhoneMobile" required>
    <select id="enquiryServiceMobile" required>
      <option value="">Select Service</option>
      <option value="AC Repair">AC Repair</option>
      <option value="AC Installation">AC Installation</option>
      <option value="AC Maintenance">AC Maintenance</option>
      <option value="AC Uninstallation">AC Uninstallation</option>
      <option value="AC Gas Refill">AC Gas Refill</option>
      <option value="Other">Other</option>
    </select>
    <textarea placeholder="Message" id="enquiryMessageMobile"></textarea>
    <button type="button" onclick="submitEnquiryMobile()">SUBMIT</button>
  </div>
</section>

<!-- ABOUT SECTION -->
<section class="about-section">
  <div class="about-container">
    <!-- LEFT CONTENT -->
    <div class="about-left">
      <small>ABOUT US</small>
      <h2>LG Appliance Service Experts</h2>

      <p>
        We provide reliable and professional LG home appliance repair services,
        ensuring long-lasting performance and comfort for your home.
      </p>

      <p>
        Our certified technicians specialize in LG Air Conditioners, Washing Machines,
        Refrigerators, and Microwave Ovens using genuine parts and advanced tools.
      </p>

      <p>
        With fast response times and transparent pricing, we are committed to delivering
        exceptional service and complete customer satisfaction.
      </p>

      <a href="tel:+9704535039" class="about-call-btn">
        📞 CALL NOW : +91 9704535039
      </a>
    </div>

    <!-- RIGHT IMAGE GRID - ALL 4 IMAGES DISPLAYED -->
    <div class="about-right">
      <div class="dots top"></div>
      <div class="dots bottom"></div>

      <div class="image-grid">
        <img src="https://shiptons.ca/wp-content/uploads/2023/05/Air-Conditioning-Maintenance-Service.webp"
             class="big cross-1" alt="LG Appliance Service">
        <img src="https://shanvithacservices.in/wp-content/uploads/2024/06/Add-a-heading-12-1024x683.png"
             class="small cross-2" alt="AC Repair">
        <img src="https://media.istockphoto.com/id/2154707821/photo/air-conditioner-service-the-air-conditioner-technician-is-using-a-gauge-to-measure-the.jpg?s=612x612&w=0&k=20&c=I-EvZdWGrPOTJcmFUYqCohZ3raVYnV-QFhS2CBiCI8Q="
             class="small cross-3" alt="AC Maintenance">
        <img src="https://media.istockphoto.com/id/1437896577/photo/air-conditioner-technician-repairing-central-air-conditioning-system-with-outdoor-tools.jpg?s=612x612&w=0&k=20&c=Vt5lo-He1rM3_d-G5GHaFVYD0lyMGAtsUccuwNaCe08="
             class="big cross-4" alt="AC Installation">
      </div>
    </div>
  </div>
</section>

<!-- SERVICES SECTION -->
<section class="services-section">
  <div class="services-title">
    <h2>Our Services</h2>
    <span></span>
  </div>

  <!-- Desktop Grid -->
  <div class="services-grid">
    <!-- Service 1 -->
    <div class="service-card" data-service="AC Repair - Comprehensive Inspection">
      <img src="https://www.galmicheandsons.com/hvac-blog/wp-content/uploads/diy-ac-repair-tips-1.jpg" alt="AC Repair Inspection">
      <div class="service-content">
        <h3>AC Repair - Comprehensive Inspection</h3>
        <p>Thorough inspection and diagnosis of AC issues by certified technicians.</p>
        <button class="book-btn">BOOK NOW</button>
      </div>
    </div>

    <!-- Service 2 -->
    <div class="service-card" data-service="Professional AC Service">
      <img src="https://www.acmaintenancewale.com/images/products/ac-maintenance-service.jpg" alt="Professional AC Service">
      <div class="service-content">
        <h3>Professional AC Service</h3>
        <p>Complete AC servicing including cleaning, maintenance, and performance check.</p>
        <button class="book-btn">BOOK NOW</button>
      </div>
    </div>

    <!-- Service 3 -->
    <div class="service-card" data-service="AC Gas Refill Service">
      <img src="https://res.cloudinary.com/urbanclap/image/upload/t_high_res_template,q_auto:low,f_auto/dpr_2,fl_progressive:steep,q_auto:low,f_auto,c_limit/images/supply/customer-app-supply/1745414099439-5d0167.jpeg" alt="AC Gas Refill">
      <div class="service-content">
        <h3>AC Gas Refill Service</h3>
        <p>Expert AC gas refilling with proper leak testing and pressure checking.</p>
        <button class="book-btn">BOOK NOW</button>
      </div>
    </div>

    <!-- Service 4 -->
    <div class="service-card" data-service="AC Leak Detection & Repair">
      <img src="https://vipulac.in/wp-content/uploads/2023/10/zcqefcyj.png" alt="AC Leak Detection">
      <div class="service-content">
        <h3>AC Leak Detection & Repair</h3>
        <p>Advanced leak detection and permanent repair solutions for AC systems.</p>
        <button class="book-btn">BOOK NOW</button>
      </div>
    </div>

    <!-- Service 5 -->
    <div class="service-card" data-service="AC Installation Service">
      <img src="https://parmarbrothers.in/wp-content/uploads/2022/03/ac-service1-1-1024x576.jpg" alt="AC Installation">
      <div class="service-content">
        <h3>AC Installation Service</h3>
        <p>Professional AC installation with proper wiring, piping, and testing.</p>
        <button class="book-btn">BOOK NOW</button>
      </div>
    </div>

    <!-- Service 6 -->
    <div class="service-card" data-service="AC Uninstallation Service">
      <img src="https://acservice299.com/wp-content/uploads/2023/12/44.png" alt="AC Uninstallation">
      <div class="service-content">
        <h3>AC Uninstallation Service</h3>
        <p>Safe and professional AC removal without damage to walls or units.</p>
        <button class="book-btn">BOOK NOW</button>
      </div>
    </div>
  </div>

  <!-- Mobile Scroll -->
  <div class="services-scroll-container">
    <div class="services-scroll-wrapper">
      <!-- Service 1 -->
    <div class="service-card" data-service="AC Repair - Comprehensive Inspection">
      <img src="https://www.galmicheandsons.com/hvac-blog/wp-content/uploads/diy-ac-repair-tips-1.jpg" alt="AC Repair Inspection">
      <div class="service-content">
        <h3>AC Repair - Comprehensive Inspection</h3>
        <p>Thorough inspection and diagnosis of AC issues by certified technicians.</p>
        <button class="book-btn">BOOK NOW</button>
      </div>
    </div>

    <!-- Service 2 -->
    <div class="service-card" data-service="Professional AC Service">
      <img src="https://www.acmaintenancewale.com/images/products/ac-maintenance-service.jpg" alt="Professional AC Service">
      <div class="service-content">
        <h3>Professional AC Service</h3>
        <p>Complete AC servicing including cleaning, maintenance, and performance check.</p>
        <button class="book-btn">BOOK NOW</button>
      </div>
    </div>

    <!-- Service 3 -->
    <div class="service-card" data-service="AC Gas Refill Service">
      <img src="https://res.cloudinary.com/urbanclap/image/upload/t_high_res_template,q_auto:low,f_auto/dpr_2,fl_progressive:steep,q_auto:low,f_auto,c_limit/images/supply/customer-app-supply/1745414099439-5d0167.jpeg" alt="AC Gas Refill">
      <div class="service-content">
        <h3>AC Gas Refill Service</h3>
        <p>Expert AC gas refilling with proper leak testing and pressure checking.</p>
        <button class="book-btn">BOOK NOW</button>
      </div>
    </div>

    <!-- Service 4 -->
    <div class="service-card" data-service="AC Leak Detection & Repair">
      <img src="https://vipulac.in/wp-content/uploads/2023/10/zcqefcyj.png" alt="AC Leak Detection">
      <div class="service-content">
        <h3>AC Leak Detection & Repair</h3>
        <p>Advanced leak detection and permanent repair solutions for AC systems.</p>
        <button class="book-btn">BOOK NOW</button>
      </div>
    </div>

    <!-- Service 5 -->
    <div class="service-card" data-service="AC Installation Service">
      <img src="https://parmarbrothers.in/wp-content/uploads/2022/03/ac-service1-1-1024x576.jpg" alt="AC Installation">
      <div class="service-content">
        <h3>AC Installation Service</h3>
        <p>Professional AC installation with proper wiring, piping, and testing.</p>
        <button class="book-btn">BOOK NOW</button>
      </div>
    </div>

    <!-- Service 6 -->
    <div class="service-card" data-service="AC Uninstallation Service">
      <img src="https://acservice299.com/wp-content/uploads/2023/12/44.png" alt="AC Uninstallation">
      <div class="service-content">
        <h3>AC Uninstallation Service</h3>
        <p>Safe and professional AC removal without damage to walls or units.</p>
        <button class="book-btn">BOOK NOW</button>
      </div>
    </div>
  </div>
</section>

<!-- WHAT TO EXPECT SECTION -->
<section class="expect-section">
  <div class="expect-container">
    <div class="expect-title">
      <h2>What to Expect</h2>
      <span></span>
    </div>

    <div class="expect-content">
      <!-- LEFT IMAGE -->
      <div class="expect-image">
        <img src="images/ac3.png" alt="AC Service Technician">
      </div>

      <!-- RIGHT CONTENT -->
      <div class="expect-text">
        <h3>A Reputation for Excellence</h3>

        <div class="expect-item">
          <div class="icon-img">
            <img src="images/ac.png" alt="Truck Icon">
          </div>
          <div>
            <strong>A Fleet of Trucks & Skilled Technicians</strong>
            <p>With over 150 dedicated employees, we guarantee fast service and response times.</p>
          </div>
        </div>

        <div class="expect-item">
          <div class="icon-img">
            <img src="images/ac1.png" alt="Emergency Icon">
          </div>
          <div>
            <strong>Same-Day & Emergency Services</strong>
            <p>Speak to a live person who will connect you with a technician 24/7.</p>
          </div>
        </div>

        <div class="expect-item">
          <div class="icon-img">
            <img src="images/ac2.png" alt="Estimate Icon">
          </div>
          <div>
            <strong>Free In-Person Estimates for Installations</strong>
            <p>We visit your home or business to provide a professional quote.</p>
          </div>
        </div>

        <a href="tel:9704535039" class="expect-call-btn">
          📞 CALL NOW : +91 9704535039
        </a>
      </div>
    </div>
  </div>
</section>

<!-- TYPES OF AC SECTION -->
<section class="ac-section">
  <h2>End-to-End Air Conditioning Solutions</h2>

  <!-- Desktop Grid -->
  <div class="ac-grid">
    <div class="ac-card">
      <img src="https://i.pinimg.com/736x/cd/e6/02/cde602d002a5c0ff20bbc72f99efa43b.jpg">
      <h4>Split AC</h4>
    </div>
    <div class="ac-card">
      <img src="https://i.pinimg.com/736x/60/94/7f/60947fb1bcbb8701ba3ae7e1c2a2123c.jpg">
      <h4> Cassette AC</h4>
    </div>
    <div class="ac-card">
      <img src="https://i.pinimg.com/736x/7c/d1/c4/7cd1c4591c87b2acc9e5e5ba829916b7.jpg">
      <h4>Ductable AC</h4>
    </div>
    <div class="ac-card">
      <img src="https://tiimg.tistatic.com/fp/1/003/847/commercial-use-packaged-air-conditioner-152.jpg">
      <h4>Packaged AC</h4>
    </div>
    <div class="ac-card">
      <img src="https://i.pinimg.com/1200x/80/7b/3e/807b3ebb1c2f71db0b41b2fda292fae2.jpg">
      <h4>VRF System</h4>
    </div>
    <div class="ac-card">
      <img src="https://i.pinimg.com/736x/93/d2/f6/93d2f66ceac92a59694071a093dbb1cc.jpg">
      <h4>Inverter AC</h4>
    </div>
    <div class="ac-card">
      <img src="https://5.imimg.com/data5/SELLER/Default/2021/2/LD/RF/AQ/25283396/lg-outdoor-ac.jpg">
      <h4>Outdoor AC</h4>
    </div>
    <div class="ac-card">
      <img src="https://www.comfyhome.com.au/wp-content/uploads/2021/10/pros-and-cons-evaporative-cooler.png">
      <h4>Evaporative AC</h4>
    </div>
  </div>

  <!-- Mobile Scroll -->
  <div class="ac-scroll-container">
    <div class="ac-scroll-wrapper">
      <div class="ac-card">
      <img src="https://i.pinimg.com/736x/cd/e6/02/cde602d002a5c0ff20bbc72f99efa43b.jpg">
      <h4>Split AC</h4>
    </div>
    <div class="ac-card">
      <img src="https://i.pinimg.com/736x/60/94/7f/60947fb1bcbb8701ba3ae7e1c2a2123c.jpg">
      <h4> Cassette AC</h4>
    </div>
    <div class="ac-card">
      <img src="https://i.pinimg.com/736x/7c/d1/c4/7cd1c4591c87b2acc9e5e5ba829916b7.jpg">
      <h4>Ductable AC</h4>
    </div>
    <div class="ac-card">
      <img src="https://tiimg.tistatic.com/fp/1/003/847/commercial-use-packaged-air-conditioner-152.jpg">
      <h4>Packaged AC</h4>
    </div>
    <div class="ac-card">
      <img src="https://i.pinimg.com/1200x/80/7b/3e/807b3ebb1c2f71db0b41b2fda292fae2.jpg">
      <h4>VRF System</h4>
    </div>
    <div class="ac-card">
      <img src="https://i.pinimg.com/736x/93/d2/f6/93d2f66ceac92a59694071a093dbb1cc.jpg">
      <h4>Inverter AC</h4>
    </div>
    <div class="ac-card">
      <img src="https://5.imimg.com/data5/SELLER/Default/2021/2/LD/RF/AQ/25283396/lg-outdoor-ac.jpg">
      <h4>Outdoor AC</h4>
    </div>
    <div class="ac-card">
      <img src="https://www.comfyhome.com.au/wp-content/uploads/2021/10/pros-and-cons-evaporative-cooler.png">
      <h4>Evaporative AC</h4>
    </div>
    </div>
  </div>
</section>

<!-- BOOKING POPUP -->
<div class="popup-overlay" id="bookingPopup">
  <div class="popup-content">
    <button class="popup-close" onclick="closePopup()">&times;</button>
    <h3 class="popup-title">Book Service</h3>
    
    <div class="popup-service-name">
      <h4 id="popupServiceName">Service Name</h4>
    </div>
    
    <form class="popup-form" id="bookingForm" onsubmit="submitBooking(event)">
      <input type="text" name="name" placeholder="Your Name" required>
      <input type="tel" name="phone" placeholder="Phone Number" required>
      <input type="email" name="email" placeholder="Email Address">
      <input type="text" name="address" placeholder="Address" required>
      <select name="serviceType" required>
        <option value="">Select Service Type</option>
        <option value="Repair">Repair</option>
        <option value="Installation">Installation</option>
        <option value="Maintenance">Maintenance</option>
        <option value="Uninstallation">Uninstallation</option>
      </select>
      <textarea name="details" placeholder="Additional Details (Optional)"></textarea>
      
      <button type="submit" class="popup-submit">SUBMIT BOOKING</button>
    </form>
  </div>
</div>

<script>
// WhatsApp direct message
function whatsappDirect() {
  const phone = '9704535039';
  const message = 'Hello, I need AC service information';
  const url = `https://wa.me/${phone}?text=${encodeURIComponent(message)}`;
  window.open(url, '_blank');
}

// Popup Functions
function showPopup(serviceName) {
  document.getElementById('popupServiceName').textContent = serviceName;
  document.getElementById('bookingPopup').style.display = 'flex';
  document.body.style.overflow = 'hidden';
}

function closePopup() {
  document.getElementById('bookingPopup').style.display = 'none';
  document.body.style.overflow = 'auto';
}

// Close popup when clicking outside
document.getElementById('bookingPopup').addEventListener('click', function(e) {
  if (e.target === this) {
    closePopup();
  }
});

// Book Now Button Click
document.querySelectorAll('.book-btn').forEach(button => {
  button.addEventListener('click', function() {
    const serviceCard = this.closest('.service-card');
    const serviceName = serviceCard.getAttribute('data-service');
    showPopup(serviceName);
  });
});

// Booking Form Submission
function submitBooking(event) {
  event.preventDefault();
  
  const form = event.target;
  const formData = new FormData(form);
  const serviceName = document.getElementById('popupServiceName').textContent;
  
  // Format message for WhatsApp
  let message = `*🔧 AC Service Booking Request*\n\n`;
  message += `*Service Requested:* ${serviceName}\n`;
  message += `*Name:* ${formData.get('name')}\n`;
  message += `*Phone:* ${formData.get('phone')}\n`;
  message += `*Email:* ${formData.get('email') || 'Not provided'}\n`;
  message += `*Address:* ${formData.get('address')}\n`;
  message += `*Service Type:* ${formData.get('serviceType')}\n`;
  message += `*Additional Details:* ${formData.get('details') || 'None'}\n\n`;
  message += `*📅 Submitted:* ${new Date().toLocaleString()}\n`;
  message += `_This message was sent from AC Services Website_`;
  
  // Encode message for URL
  const encodedMessage = encodeURIComponent(message);
  const phone = '9704535039';
  const whatsappURL = `https://wa.me/${phone}?text=${encodedMessage}`;
  
  // Open WhatsApp
  window.open(whatsappURL, '_blank');
  
  // Show success message
  alert('✅ Booking submitted! You will be redirected to WhatsApp to confirm your booking.');
  
  // Reset form and close popup
  form.reset();
  closePopup();
  
  return false;
}

// Desktop Enquiry Form Submission
function submitEnquiryDesktop() {
  const name = document.getElementById('enquiryNameDesktop').value.trim();
  const phone = document.getElementById('enquiryPhoneDesktop').value.trim();
  const service = document.getElementById('enquiryServiceDesktop').value;
  const message = document.getElementById('enquiryMessageDesktop').value.trim();
  
  // Validation
  if (!name) {
    alert('Please enter your name');
    document.getElementById('enquiryNameDesktop').focus();
    return;
  }
  
  if (!phone) {
    alert('Please enter your phone number');
    document.getElementById('enquiryPhoneDesktop').focus();
    return;
  }
  
  if (!service) {
    alert('Please select a service');
    document.getElementById('enquiryServiceDesktop').focus();
    return;
  }
  
  // Format WhatsApp message
  let whatsappMessage = `*📩 AC Service Enquiry*\n\n`;
  whatsappMessage += `*Name:* ${name}\n`;
  whatsappMessage += `*Phone:* ${phone}\n`;
  whatsappMessage += `*Service Needed:* ${service}\n`;
  whatsappMessage += `*Message:* ${message || 'No additional message'}\n\n`;
  whatsappMessage += `*📅 Submitted:* ${new Date().toLocaleString()}\n`;
  whatsappMessage += `_This enquiry was sent from AC Services Website_`;
  
  // Encode for URL
  const encodedMessage = encodeURIComponent(whatsappMessage);
  const whatsappNumber = '9704535039';
  const whatsappURL = `https://wa.me/${whatsappNumber}?text=${encodedMessage}`;
  
  // Open WhatsApp
  window.open(whatsappURL, '_blank');
  
  // Clear form
  document.getElementById('enquiryNameDesktop').value = '';
  document.getElementById('enquiryPhoneDesktop').value = '';
  document.getElementById('enquiryServiceDesktop').value = '';
  document.getElementById('enquiryMessageDesktop').value = '';
  
  // Show success message
  alert('✅ Enquiry submitted! You will be redirected to WhatsApp to send your enquiry.');
}

// Mobile Enquiry Form Submission
function submitEnquiryMobile() {
  const name = document.getElementById('enquiryNameMobile').value.trim();
  const phone = document.getElementById('enquiryPhoneMobile').value.trim();
  const service = document.getElementById('enquiryServiceMobile').value;
  const message = document.getElementById('enquiryMessageMobile').value.trim();
  
  // Validation
  if (!name) {
    alert('Please enter your name');
    document.getElementById('enquiryNameMobile').focus();
    return;
  }
  
  if (!phone) {
    alert('Please enter your phone number');
    document.getElementById('enquiryPhoneMobile').focus();
    return;
  }
  
  if (!service) {
    alert('Please select a service');
    document.getElementById('enquiryServiceMobile').focus();
    return;
  }
  
  // Format WhatsApp message
  let whatsappMessage = `*📩 AC Service Enquiry*\n\n`;
  whatsappMessage += `*Name:* ${name}\n`;
  whatsappMessage += `*Phone:* ${phone}\n`;
  whatsappMessage += `*Service Needed:* ${service}\n`;
  whatsappMessage += `*Message:* ${message || 'No additional message'}\n\n`;
  whatsappMessage += `*📅 Submitted:* ${new Date().toLocaleString()}\n`;
  whatsappMessage += `_This enquiry was sent from AC Services Website_`;
  
  // Encode for URL
  const encodedMessage = encodeURIComponent(whatsappMessage);
  const whatsappNumber = '9704535039';
  const whatsappURL = `https://wa.me/${whatsappNumber}?text=${encodedMessage}`;
  
  // Open WhatsApp
  window.open(whatsappURL, '_blank');
  
  // Clear form
  document.getElementById('enquiryNameMobile').value = '';
  document.getElementById('enquiryPhoneMobile').value = '';
  document.getElementById('enquiryServiceMobile').value = '';
  document.getElementById('enquiryMessageMobile').value = '';
  
  // Show success message
  alert('✅ Enquiry submitted! You will be redirected to WhatsApp to send your enquiry.');
}

// Handle form visibility based on screen size
function handleFormVisibility() {
  const isMobile = window.innerWidth <= 900;
  const desktopForm = document.querySelector('.desktop-form');
  const mobileForm = document.querySelector('.mobile-form');
  
  if (isMobile) {
    if (desktopForm) desktopForm.style.display = 'none';
    if (mobileForm) mobileForm.style.display = 'block';
  } else {
    if (desktopForm) desktopForm.style.display = 'block';
    if (mobileForm) mobileForm.style.display = 'none';
  }
}

// Initial call and on resize
handleFormVisibility();
window.addEventListener('resize', handleFormVisibility);

// Handle Enter key in enquiry forms
document.getElementById('enquiryNameDesktop')?.addEventListener('keypress', function(e) {
  if (e.key === 'Enter') {
    e.preventDefault();
    submitEnquiryDesktop();
  }
});

document.getElementById('enquiryPhoneDesktop')?.addEventListener('keypress', function(e) {
  if (e.key === 'Enter') {
    e.preventDefault();
    submitEnquiryDesktop();
  }
});

document.getElementById('enquiryNameMobile')?.addEventListener('keypress', function(e) {
  if (e.key === 'Enter') {
    e.preventDefault();
    submitEnquiryMobile();
  }
});

document.getElementById('enquiryPhoneMobile')?.addEventListener('keypress', function(e) {
  if (e.key === 'Enter') {
    e.preventDefault();
    submitEnquiryMobile();
  }
});
</script>
</body>
</html>
<?php include 'footer.php'; ?>