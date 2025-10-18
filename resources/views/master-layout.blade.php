<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="css/style.css">
    <title>Routes</title>
</head>
<body>
    <!-- background dekoratif -->
    <div class="grid-bg"></div>
    <div class="beams"></div>

    <!-- NAVBAR -->
    <nav class="nav">
        <div class="nav-inner">
            <div class="brand">
            <div class="brand-mark" aria-hidden="true"></div>
            <span class="neon-text">NEON<span style="color:var(--neon-blue)">/</span>FUTURE</span>
        </div>
        <div class="menu" role="navigation" aria-label="Utama">
            <a href="/home">Home</a>
            <a href="/fitur">Features</a>
            <a href="/contact">Contact</a>
            </div>
            <button class="hamburger" aria-label="Menu" onclick="toggleDrawer()">☰</button>
        </div>
        <div class="drawer" id="drawer" aria-hidden="true">
        <a href="/home" onclick="toggleDrawer(false)">Home</a>
        <a href="/fitur" onclick="toggleDrawer(false)">Features</a>
        <a href="/contact" onclick="toggleDrawer(false)">Contact</a>
        </div>
    </nav>

    @yield('content')
</body> 
</html>