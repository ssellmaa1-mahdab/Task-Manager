<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Manager - Welcome</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }

        /* ============= NAVBAR ============= */
        .navbar {
            background: rgba(255, 255, 255, 0.98);
            padding: 1.2rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
        }

        .navbar-brand {
            font-weight: 700;
            color: #6b2d7f !important;
            font-size: 1.5rem;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .navbar-brand i {
            color: #9b3ba0;
            font-size: 1.8rem;
        }

        .nav-link {
            color: #6b2d7f !important;
            transition: all 0.3s ease;
            font-weight: 500;
            margin: 0 0.75rem;
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #9b3ba0, #c66bb3);
            transition: width 0.3s ease;
        }

        .nav-link:hover {
            color: #9b3ba0 !important;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .nav-link i {
            margin-right: 0.5rem;
        }

        .btn-signup-nav {
            background: linear-gradient(135deg, #9b3ba0 0%, #c66bb3 100%);
            border: none;
            color: white;
            padding: 0.7rem 1.5rem;
            border-radius: 8px;
            font-weight: 700;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-signup-nav:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(155, 59, 160, 0.4);
            color: white;
        }

        /* ============= HERO SECTION ============= */
        .hero-section {
            min-height: 100vh;
            background: white;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            margin-top: 70px;
        }

        /* ============= SVG WAVE SHAPES ============= */
        .wave-container {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            z-index: 1;
        }

        svg {
            width: 100%;
            height: 100%;
        }

        /* ============= STARS ============= */
        .star {
            position: absolute;
            z-index: 2;
            opacity: 0;
        }

        @keyframes twinkle {
            0%, 100% { opacity: 0; }
            50% { opacity: 1; }
        }

        .star.small {
            width: 8px;
            height: 8px;
        }

        .star.medium {
            width: 12px;
            height: 12px;
        }

        .star.large {
            width: 16px;
            height: 16px;
        }

        /* ============= HERO CONTENT ============= */
        .hero-content {
            position: relative;
            z-index: 10;
            max-width: 900px;
            text-align: left;
            color: #2c3e50;
            animation: slideInLeft 1s ease-out;
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .hero-content h1 {
            font-size: 4.5rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            letter-spacing: 2px;
            line-height: 1.1;
            animation: slideInDown 0.8s ease-out;
            color: #4a1a5c;
        }

        .hero-content .subtitle {
            font-size: 1.8rem;
            color: #9b3ba0;
            font-weight: 600;
            margin-bottom: 1.5rem;
            animation: slideInUp 0.8s ease-out 0.2s both;
        }

        .hero-content p {
            font-size: 1.1rem;
            line-height: 1.8;
            margin-bottom: 2rem;
            color: #555;
            max-width: 700px;
            animation: slideInUp 0.8s ease-out 0.4s both;
        }

        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ============= BUTTONS ============= */
        .hero-buttons {
            display: flex;
            gap: 1.5rem;
            flex-wrap: wrap;
            animation: slideInUp 0.8s ease-out 0.6s both;
        }

        .btn-primary-hero {
            background: linear-gradient(135deg, #9b3ba0 0%, #c66bb3 100%);
            border: none;
            color: white;
            padding: 1.1rem 2.8rem;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            box-shadow: 0 10px 30px rgba(155, 59, 160, 0.2);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
        }

        .btn-primary-hero:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(155, 59, 160, 0.4);
            color: white;
        }

        .btn-secondary-hero {
            background: white;
            border: 2px solid #9b3ba0;
            color: #9b3ba0;
            padding: 1.1rem 2.8rem;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
        }

        .btn-secondary-hero:hover {
            background: #9b3ba0;
            color: white;
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(155, 59, 160, 0.3);
        }

        /* ============= FEATURES SECTION ============= */
        .features-section {
            padding: 5rem 2rem;
            background: white;
            position: relative;
            z-index: 5;
        }

        .section-title {
            text-align: center;
            color: #4a1a5c;
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 3rem;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .feature-card {
            background: linear-gradient(135deg, #f8f4ff 0%, #f0e6ff 100%);
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(155, 59, 160, 0.08);
            border-top: 4px solid #9b3ba0;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 30px rgba(155, 59, 160, 0.15);
        }

        .feature-icon {
            font-size: 3rem;
            color: #9b3ba0;
            margin-bottom: 1rem;
            transition: color 0.3s ease;
        }

        .feature-card:hover .feature-icon {
            color: #c66bb3;
        }

        .feature-card h3 {
            color: #4a1a5c;
            font-weight: 700;
            margin-bottom: 1rem;
            font-size: 1.3rem;
        }

        .feature-card p {
            color: #666;
            line-height: 1.6;
            margin: 0;
        }

        /* ============= FOOTER ============= */
        .footer {
            background: linear-gradient(135deg, #6b2d7f 0%, #9b3ba0 100%);
            color: white;
            text-align: center;
            padding: 2rem;
            margin-top: 3rem;
        }

        /* ============= RESPONSIVE ============= */
        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 2.5rem;
            }

            .hero-content .subtitle {
                font-size: 1.3rem;
            }

            .hero-content p {
                font-size: 1rem;
            }

            .hero-buttons {
                flex-direction: column;
                width: 100%;
            }

            .btn-primary-hero,
            .btn-secondary-hero {
                width: 100%;
                text-align: center;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <!-- ============= NAVBAR ============= -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-tasks"></i> Task Manager
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="#home"><i class="fas fa-home"></i>Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#features"><i class="fas fa-star"></i>Features</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about"><i class="fas fa-info-circle"></i>About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact"><i class="fas fa-envelope"></i>Contact</a></li>
                    <li class="nav-item"><a class="nav-link" href="#faq"><i class="fas fa-question-circle"></i>FAQ</a></li>
                    
                    @auth
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('projects.index') }}">
                                <i class="fas fa-folder"></i> My Projects
                            </a>
                        </li>
                        <li class="nav-item ms-3">
                            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                                @csrf
                                <button class="btn-signup-nav" type="submit">
                                    <i class="fas fa-sign-out-alt"></i> Sign Out
                                </button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item ms-3">
                            <a href="{{ route('register') }}" class="btn-signup-nav">
                                <i class="fas fa-user-plus"></i> SIGN UP
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- ============= HERO SECTION ============= -->
    <section class="hero-section" id="home">
        <!-- Wave Background SVG -->
        <div class="wave-container">
            <svg viewBox="0 0 1440 900" preserveAspectRatio="none" style="position: absolute; width: 100%; height: 100%;">
                <!-- Top Left Wave (Dark Purple) -->
                <path d="M -100 150 Q 100 50 300 100 T 600 150 L 600 0 L 0 0 Z" fill="#6b2d7f" opacity="0.9"/>
                
                <!-- Top Right Wave (Light Purple) -->
                <path d="M 900 0 Q 1050 80 1200 50 T 1500 150 L 1500 0 Z" fill="#9b3ba0" opacity="0.8"/>
                
                <!-- Middle Right Wave (Dark Purple) -->
                <path d="M 1000 300 Q 1150 350 1300 400 L 1500 450 L 1500 250 Q 1300 200 1100 250 T 1000 300 Z" fill="#6b2d7f" opacity="0.85"/>
                
                <!-- Bottom Right Wave (Light Purple) -->
                <path d="M 1100 550 Q 1200 600 1300 700 L 1500 900 L 1200 900 Q 1000 800 900 750 Z" fill="#9b3ba0" opacity="0.75"/>
                
                <!-- Bottom Left Wave (Dark Purple) -->
                <path d="M 0 650 Q 150 700 300 750 T 600 850 L 0 900 Z" fill="#6b2d7f" opacity="0.85"/>
                
                <!-- Middle Accent Wave -->
                <path d="M 0 400 Q 200 350 400 300 L 500 250 Q 300 280 100 350 Z" fill="#9b3ba0" opacity="0.7"/>
            </svg>
        </div>

        <!-- Stars -->
        <svg style="position: absolute; width: 100%; height: 100%; z-index: 2;" class="stars-svg">
            <!-- Stars will be added by JavaScript -->
        </svg>

        <!-- Content -->
        <div class="hero-content">
            <h1>Welcome</h1>
            <div class="subtitle">to the Task Manager</div>
            <p>
                Manage your projects and tasks efficiently with our powerful task management system. 
                Organize your work, collaborate with your team, and stay productive to achieve your goals.
            </p>
            <div class="hero-buttons">
                @auth
                    <a href="{{ route('projects.index') }}" class="btn-primary-hero">
                        <i class="fas fa-arrow-right"></i> Go to Dashboard
                    </a>
                @else
                    <a href="{{ route('register') }}" class="btn-primary-hero">
                        <i class="fas fa-user-plus"></i> GET STARTED
                    </a>
                    <a href="{{ route('login') }}" class="btn-secondary-hero">
                        <i class="fas fa-sign-in-alt"></i> SIGN IN
                    </a>
                @endauth
            </div>
        </div>
    </section>

    <!-- ============= FEATURES SECTION ============= -->
    <section class="features-section" id="features">
        <h2 class="section-title">Why Choose Task Manager?</h2>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-tasks"></i>
                </div>
                <h3>Easy Task Management</h3>
                <p>Create, organize, and manage your tasks with ease. Track progress and stay on top of deadlines.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-folder-open"></i>
                </div>
                <h3>Project Organization</h3>
                <p>Group your tasks into projects for better organization. Keep everything in one place.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3>Progress Tracking</h3>
                <p>Monitor your progress in real-time. See what's pending, in progress, and completed.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3>Secure & Reliable</h3>
                <p>Your data is secure with encrypted storage and regular backups for peace of mind.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h3>Team Collaboration</h3>
                <p>Work together with your team members on shared projects and tasks seamlessly.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-rocket"></i>
                </div>
                <h3>Fast & Efficient</h3>
                <p>Lightning-fast performance designed for maximum productivity and smooth experience.</p>
            </div>
        </div>
    </section>

    <!-- ============= FOOTER ============= -->
    <footer class="footer">
        <p>&copy; 2024 Task Manager. All rights reserved. | Made with <i class="fas fa-heart" style="color: #fff;"></i> for your productivity</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Create twinkling stars
        const starsSvg = document.querySelector('.stars-svg');
        const starPositions = [
            // Top left area
            {x: 80, y: 200, size: 'small'},
            {x: 150, y: 350, size: 'medium'},
            {x: 120, y: 400, size: 'small'},
            {x: 90, y: 500, size: 'medium'},
            
            // Top middle area
            {x: 500, y: 150, size: 'small'},
            {x: 550, y: 200, size: 'small'},
            {x: 480, y: 280, size: 'medium'},
            
            // Top right area
            {x: 920, y: 100, size: 'large'},
            {x: 980, y: 150, size: 'small'},
            {x: 950, y: 220, size: 'small'},
            {x: 1100, y: 180, size: 'medium'},
            
            // Right side
            {x: 1320, y: 350, size: 'large'},
            {x: 1380, y: 400, size: 'small'},
            {x: 1350, y: 500, size: 'medium'},
            {x: 1310, y: 650, size: 'small'},
            
            // Bottom right area
            {x: 1250, y: 750, size: 'medium'},
            {x: 1350, y: 800, size: 'small'},
            {x: 1200, y: 850, size: 'small'},
            
            // Bottom left area
            {x: 350, y: 750, size: 'large'},
            {x: 400, y: 800, size: 'small'},
            {x: 280, y: 720, size: 'medium'},
        ];

        starPositions.forEach((pos, index) => {
            const star = document.createElementNS('http://www.w3.org/2000/svg', 'path');
            const size = pos.size === 'small' ? 6 : pos.size === 'medium' ? 10 : 14;
            const delay = Math.random() * 3;
            
            // Create star path
            star.setAttribute('d', createStarPath(pos.x, pos.y, size));
            star.setAttribute('fill', 'white');
            star.setAttribute('opacity', '0');
            star.style.animation = `twinkle 3s ease-in-out ${delay}s infinite`;
            
            starsSvg.appendChild(star);
        });

        function createStarPath(cx, cy, size) {
            const points = [];
            for (let i = 0; i < 5; i++) {
                const angle = (i * 4 * Math.PI) / 5 - Math.PI / 2;
                const radius = i % 2 === 0 ? size : size / 2;
                points.push([
                    cx + radius * Math.cos(angle),
                    cy + radius * Math.sin(angle)
                ]);
            }
            return `M ${points.map(p => p.join(',')).join(' L ')} Z`;
        }

        // Smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
</body>
</html>