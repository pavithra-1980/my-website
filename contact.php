
# Create services.php
services_php = '''<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services - Pavithra</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #0a0a0a;
            color: #ffffff;
            overflow-x: hidden;
        }
        
        .bg-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 50%, #0a0a0a 100%);
        }
        
        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }
        
        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 50%;
            animation: float 15s infinite;
        }
        
        @keyframes float {
            0%, 100% {
                transform: translateY(100vh) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-100vh) rotate(720deg);
                opacity: 0;
            }
        }
        
        nav {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            padding: 20px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            background: rgba(10, 10, 10, 0.8);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #fff;
            text-decoration: none;
            letter-spacing: 2px;
        }
        
        .logo span {
            color: #00d4ff;
        }
        
        .nav-links {
            display: flex;
            list-style: none;
            gap: 40px;
        }
        
        .nav-links a {
            color: #ffffff;
            text-decoration: none;
            font-size: 16px;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .nav-links a:hover {
            color: #00d4ff;
        }
        
        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: #00d4ff;
            transition: width 0.3s ease;
        }
        
        .nav-links a:hover::after {
            width: 100%;
        }
        
        .nav-links a.active {
            color: #00d4ff;
        }
        
        .nav-links a.active::after {
            width: 100%;
        }
        
        .content {
            padding: 120px 50px 50px;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .page-title {
            font-size: 42px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .page-title span {
            color: #00d4ff;
        }
        
        .page-subtitle {
            text-align: center;
            color: #888;
            font-size: 18px;
            margin-bottom: 60px;
        }
        
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }
        
        .service-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 40px;
            transition: all 0.3s ease;
            text-align: center;
        }
        
        .service-card:hover {
            transform: translateY(-10px);
            border-color: rgba(0, 212, 255, 0.3);
            box-shadow: 0 20px 40px rgba(0, 212, 255, 0.1);
        }
        
        .service-icon {
            font-size: 50px;
            margin-bottom: 20px;
            color: #00d4ff;
        }
        
        .service-card h3 {
            font-size: 24px;
            margin-bottom: 15px;
        }
        
        .service-card p {
            color: #aaa;
            line-height: 1.6;
            font-size: 16px;
        }
        
        .menu-toggle {
            display: none;
            flex-direction: column;
            cursor: pointer;
            gap: 5px;
        }
        
        .menu-toggle span {
            width: 25px;
            height: 3px;
            background: #fff;
            transition: all 0.3s;
        }
        
        @media (max-width: 768px) {
            .nav-links {
                position: fixed;
                top: 70px;
                right: -100%;
                width: 100%;
                height: calc(100vh - 70px);
                background: rgba(10, 10, 10, 0.95);
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 30px;
                transition: right 0.3s ease;
            }
            
            .nav-links.active {
                right: 0;
            }
            
            .menu-toggle {
                display: flex;
            }
            
            .content {
                padding: 100px 20px 30px;
            }
            
            .services-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="bg-animation"></div>
    <div class="particles" id="particles"></div>
    
    <nav>
        <a href="index.php" class="logo">Pavi<span>thra</span></a>
        <div class="menu-toggle" onclick="toggleMenu()">
            <span></span>
            <span></span>
            <span></span>
        </div>
        <ul class="nav-links" id="navLinks">
            <li><a href="index.php">Home</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="services.php" class="active">Services</a></li>
            <li><a href="projects.php">Projects</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>
    </nav>
    
    <div class="content">
        <h1 class="page-title">My <span>Services</span></h1>
        <p class="page-subtitle">Professional web development solutions tailored to your needs</p>
        
        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon">🌐</div>
                <h3>Website Development</h3>
                <p>Custom websites built from scratch with clean code, responsive design, and modern technologies. From simple landing pages to complex web applications.</p>
            </div>
            
            <div class="service-card">
                <div class="service-icon">📱</div>
                <h3>Responsive Design</h3>
                <p>Mobile-first approach ensuring your website looks perfect on all devices - desktops, tablets, and smartphones with smooth user experience.</p>
            </div>
            
            <div class="service-card">
                <div class="service-icon">⚡</div>
                <h3>Performance Optimization</h3>
                <p>Speed up your website with code optimization, image compression, caching strategies, and best practices for lightning-fast load times.</p>
            </div>
            
            <div class="service-card">
                <div class="service-icon">🎨</div>
                <h3>UI/UX Design</h3>
                <p>Beautiful and intuitive user interfaces designed with user experience in mind. Wireframing, prototyping, and visual design for web applications.</p>
            </div>
            
            <div class="service-card">
                <div class="service-icon">🔧</div>
                <h3>Website Maintenance</h3>
                <p>Ongoing support and maintenance services including updates, security patches, bug fixes, and content updates to keep your site running smoothly.</p>
            </div>
            
            <div class="service-card">
                <div class="service-icon">🚀</div>
                <h3>SEO Optimization</h3>
                <p>Improve your search engine rankings with proper HTML structure, meta tags, schema markup, and performance optimization techniques.</p>
            </div>
        </div>
    </div>
    
    <script>
        const particlesContainer = document.getElementById('particles');
        for (let i = 0; i < 50; i++) {
            const particle = document.createElement('div');
            particle.className = 'particle';
            particle.style.left = Math.random() * 100 + '%';
            particle.style.animationDelay = Math.random() * 15 + 's';
            particle.style.animationDuration = (Math.random() * 10 + 10) + 's';
            particle.style.width = particle.style.height = (Math.random() * 4 + 2) + 'px';
            particlesContainer.appendChild(particle);
        }
        
        function toggleMenu() {
            document.getElementById('navLinks').classList.toggle('active');
        }
    </script>
</body>
</html>



