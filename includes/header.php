<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Fixed Header with Search</title>

<style>
    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
        font-family:"Poppins", sans-serif;
    }

    body{
        background:#f5f5f5;
        margin-top:90px; /* Prevent content from hiding behind header */
    }

    /* HEADER */
    .header{
        width:100%;
        background:#ada9a9ff;
        padding:12px 40px;
        display:flex;
        justify-content:space-between;
        align-items:center;

        position:fixed;   /* ALWAYS visible */
        top:0;
        left:0;
        z-index:9999;     /* On top of all content */
    }

    /* LOGO */
    .logo img{
        height:45px;
        width:auto;
    }

    /* NAVIGATION */
    .nav-wrapper{
        display:flex;
        align-items:center;
        gap:40px;
    }

    .nav-menu{
        display:flex;
        gap:60px;
    }

    .nav-menu a{
        text-decoration:none;
        color:black;
        font-size:18px;
    }

    /* SEARCH ICON */
    .search-icon{
        width:26px;
        height:26px;
        cursor:pointer;
        display:flex;
        justify-content:center;
        align-items:center;
    }

    .search-icon svg{
        width:24px;
        height:24px;
        stroke:#2f2f2f;
        transition:0.3s ease;
    }

    .search-icon:hover svg{
        stroke:white;
    }

    /* SEARCH BOX */
    .search-box{
        width:0;
        opacity:0;
        overflow:hidden;
        transition:0.4s ease;
    }

    .search-box input{
        width:260px;
        padding:8px 14px;
        font-size:16px;
        border:1px solid black;
        background:white;
        color:black;
        border-radius:5px;
        outline:none;
    }

    .search-box.active{
        width:260px;
        opacity:1;
    }

</style>
</head>

<body>

<header class="header">

    <!-- LOGO -->
    <div class="logo">
        <img src="images/logo.png" alt="Logo">
    </div>

    <div class="nav-wrapper">

        <!-- NAV -->
        <nav class="nav-menu">
            <a href="index.php">Home</a>
            <a href="aboutus.php">About</a>
            <a href="#">Product</a>
            <a href="#">Contact</a>
        </nav>

        <!-- SEARCH BOX -->
        <div class="search-box" id="searchBox">
            <input type="text" placeholder="Search...">
        </div>

        <!-- SEARCH ICON -->
        <div class="search-icon" onclick="toggleSearch()">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="2">
                <circle cx="11" cy="11" r="7"></circle>
                <line x1="16.5" y1="16.5" x2="22" y2="22"></line>
            </svg>
        </div>

    </div>

</header>

<script>
function toggleSearch() {
    document.getElementById("searchBox").classList.toggle("active");
}
</script>



</body>
</html>
