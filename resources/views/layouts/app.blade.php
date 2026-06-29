<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SRC E-voting System') - University of Botswana</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Boxicons -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    
    <!-- Custom CSS -->
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f4f4f4;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Header Styles */
        .header {
            background: linear-gradient(135deg, #003366, #002244);
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.5rem 2rem;
            font-size: 0.9rem;
            flex-wrap: wrap;
        }

        .header-left {
            display: flex;
            gap: 1.5rem;
        }

        .header-left a {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.3rem;
            transition: color 0.3s;
        }

        .header-left a:hover {
            color: #ffd700;
        }

        .header-right {
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }

        .header-right button {
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 0.3rem 1rem;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .header-right button:hover {
            background: #ffd700;
            border-color: #ffd700;
            color: #003366;
        }

        /* Navigation */
        .nav {
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 0.5rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
        }

        .logo {
            width: 60px;
            height: 60px;
        }

        .logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .navbar {
            display: flex;
            gap: 1.5rem;
            align-items: center;
        }

        .navbar a {
            text-decoration: none;
            color: #003366;
            font-weight: 500;
            padding: 0.5rem 0;
            position: relative;
            transition: color 0.3s;
        }

        .navbar a:hover {
            color: #ffd700;
        }

        .navbar a.active {
            color: #ffd700;
            border-bottom: 2px solid #ffd700;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-left: 2rem;
            padding-left: 2rem;
            border-left: 1px solid #ddd;
        }

        .user-name {
            color: #003366;
            font-weight: 500;
        }

        .logout-btn {
            background: transparent;
            border: 1px solid #003366;
            color: #003366;
            padding: 0.3rem 1rem;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .logout-btn:hover {
            background: #003366;
            color: white;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            padding: 2rem;
            max-width: 1400px;
            margin: 0 auto;
            width: 100%;
        }

        /* Footer */
        .footer {
            background: #003366;
            color: white;
            text-align: center;
            padding: 1rem;
            margin-top: auto;
        }

        .footer a {
            color: #ffd700;
            text-decoration: none;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        /* Alerts */
        .alert {
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1rem;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .alert-info {
            background-color: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }

        /* Buttons */
        .btn {
            display: inline-block;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s;
        }

        .btn-primary {
            background: #003366;
            color: white;
        }

        .btn-primary:hover {
            background: #002244;
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
        }

        .btn-success {
            background: #28a745;
            color: white;
        }

        .btn-success:hover {
            background: #218838;
        }

        .btn-warning {
            background: #ffc107;
            color: #212529;
        }

        .btn-warning:hover {
            background: #e0a800;
        }

        .btn-danger {
            background: #dc3545;
            color: white;
        }

        .btn-danger:hover {
            background: #c82333;
        }

        /* Cards */
        .card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .card-title {
            color: #003366;
            margin-bottom: 1rem;
            font-size: 1.2rem;
        }

        /* Grid */
        .grid {
            display: grid;
            gap: 1.5rem;
        }

        .grid-2 {
            grid-template-columns: repeat(2, 1fr);
        }

        .grid-3 {
            grid-template-columns: repeat(3, 1fr);
        }

        .grid-4 {
            grid-template-columns: repeat(4, 1fr);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                gap: 0.5rem;
                text-align: center;
            }

            .header-left {
                flex-wrap: wrap;
                justify-content: center;
            }

            .nav {
                flex-direction: column;
                gap: 1rem;
            }

            .navbar {
                flex-wrap: wrap;
                justify-content: center;
            }

            .user-menu {
                margin-left: 0;
                padding-left: 0;
                border-left: none;
                border-top: 1px solid #ddd;
                padding-top: 1rem;
            }

            .grid-2, .grid-3, .grid-4 {
                grid-template-columns: 1fr;
            }
        }

        /* Loading Spinner */
        .spinner {
            border: 4px solid rgba(0, 0, 0, 0.1);
            border-left-color: #003366;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
    
    <!-- Dark Mode CSS -->
    <link rel="stylesheet" href="{{ asset('css/dark-mode.css') }}">

    <style>
        /* Dark Mode Toggle Button */
        .theme-toggle {
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            width: 40px;
            height: 40px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
            margin-left: 0.5rem;
            color: white;
        }
        .theme-toggle:hover {
            transform: scale(1.1);
            background: rgba(255, 255, 255, 0.1);
        }
        .theme-toggle i {
            font-size: 1.3rem;
        }
        body.dark-mode .theme-toggle {
            border-color: #ffd700;
            color: #ffd700;
        }
    </style>
    <!-- Responsive CSS -->
<link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    @stack('styles')
</head>
<body>
    <header class="header">
        <div class="header-left">
            <a href="mailto:admin@ub.ac.bw"><i class='bx bxs-envelope'></i> admin@ub.ac.bw</a>
            <a href="tel:+2673911580"><i class='bx bxs-phone'></i> (267) 3911580</a>
            <a href="#"><i class='bx bxl-facebook-circle'></i></a>
            <a href="#"><i class='bx bxl-twitter'></i></a>
        </div>
        <div class="header-right">
            @guest
                <a href="{{ route('login') }}"><button>Login</button></a>
            @endguest
            
            <!-- Dark Mode Toggle Button -->
            <button id="theme-toggle" class="theme-toggle" onclick="toggleTheme()">
                <i class='bx bx-moon' id="theme-icon"></i>
            </button>
        </div>
    </header>

    <nav class="nav">
    <div class="logo">
        <a href="{{ route('home') }}">
            <img src="{{ asset('images/UB-LOGO-2_0.png') }}" alt="UB Logo">
        </a>
    </div>
    
    <!-- Hamburger Menu Button (for mobile) -->
    <button class="hamburger" id="hamburger" onclick="toggleMobileMenu()">
        <i class='bx bx-menu'></i>
    </button>
    
    <div class="navbar" id="navbar">
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">HOME</a>
        <a href="{{ route('study') }}" class="{{ request()->routeIs('study') ? 'active' : '' }}">STUDY</a>
        <a href="{{ route('student-life') }}" class="{{ request()->routeIs('student-life') ? 'active' : '' }}">STUDENT LIFE</a>
        <a href="{{ route('programs') }}" class="{{ request()->routeIs('programs') ? 'active' : '' }}">PROGRAMS</a>
        <a href="{{ route('opportunities') }}" class="{{ request()->routeIs('opportunities') ? 'active' : '' }}">OPPORTUNITIES</a>
        <a href="{{ route('discover') }}" class="{{ request()->routeIs('discover') ? 'active' : '' }}">DISCOVER</a>
        
        @auth
            <div class="user-menu">
                <span class="user-name">{{ Auth::user()->name }}</span>
                @if(Auth::user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Admin</a>
                @else
                    <a href="{{ route('voter.dashboard') }}" class="btn btn-secondary">Dashboard</a>
                @endif
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            </div>
        @endauth
    </div>
</nav>

    <main class="main-content">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        @if(session('info'))
            <div class="alert alert-info">
                {{ session('info') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <ul style="margin-left: 1.5rem;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="footer">
        <p>&copy; {{ date('Y') }} <a href="#">University of Botswana</a> All Rights Reserved</p>
        <div style="margin-top: 0.5rem;">
            <a href="#" style="color: white; margin: 0 0.5rem;"><i class='bx bxl-facebook-circle bx-md'></i></a>
            <a href="#" style="color: white; margin: 0 0.5rem;"><i class='bx bxl-linkedin-square bx-md'></i></a>
            <a href="mailto:admin@ub.ac.bw" style="color: white; margin: 0 0.5rem;"><i class='bx bxs-envelope bx-md'></i></a>
        </div>
    </footer>

    <script>
        // Dark Mode Toggle Function
        function toggleTheme() {
            const isDark = document.body.classList.toggle('dark-mode');
            const icon = document.getElementById('theme-icon');
            
            if (isDark) {
                icon.classList.remove('bx-moon');
                icon.classList.add('bx-sun');
                document.cookie = "theme=dark; path=/; max-age=" + (60 * 60 * 24 * 30);
            } else {
                icon.classList.remove('bx-sun');
                icon.classList.add('bx-moon');
                document.cookie = "theme=light; path=/; max-age=" + (60 * 60 * 24 * 30);
            }
        }
        
        // Load saved theme on page load
        document.addEventListener('DOMContentLoaded', function() {
            const theme = document.cookie.split('; ').find(row => row.startsWith('theme='));
            const isDark = theme && theme.split('=')[1] === 'dark';
            
            if (isDark) {
                document.body.classList.add('dark-mode');
                const icon = document.getElementById('theme-icon');
                if (icon) {
                    icon.classList.remove('bx-moon');
                    icon.classList.add('bx-sun');
                }
            }
        });

    </script>
    <script>
    // Mobile Menu Toggle
    function toggleMobileMenu() {
        const navbar = document.getElementById('navbar');
        const hamburger = document.getElementById('hamburger');
        navbar.classList.toggle('active');
        
        if (navbar.classList.contains('active')) {
            hamburger.innerHTML = '<i class="bx bx-x"></i>';
        } else {
            hamburger.innerHTML = '<i class="bx bx-menu"></i>';
        }
    }
    
    // Close mobile menu when clicking a link
    document.querySelectorAll('.navbar a').forEach(link => {
        link.addEventListener('click', () => {
            const navbar = document.getElementById('navbar');
            const hamburger = document.getElementById('hamburger');
            if (navbar.classList.contains('active')) {
                navbar.classList.remove('active');
                hamburger.innerHTML = '<i class="bx bx-menu"></i>';
            }
        });
    });
    
    // Close menu when clicking outside (optional)
    document.addEventListener('click', function(event) {
        const navbar = document.getElementById('navbar');
        const hamburger = document.getElementById('hamburger');
        const isClickInsideNav = navbar.contains(event.target);
        const isClickOnHamburger = hamburger.contains(event.target);
        
        if (!isClickInsideNav && !isClickOnHamburger && navbar.classList.contains('active')) {
            navbar.classList.remove('active');
            hamburger.innerHTML = '<i class="bx bx-menu"></i>';
        }
    });
</script>

    @stack('scripts')
</body>
</html>