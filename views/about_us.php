<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Collaborative Learning Platform</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f0f4f8;
            color: #2c3e50;
        }

        .hero-section {
            background: url('https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1920&q=80') no-repeat center center;
            background-size: cover;
            position: relative;
            padding: 150px 0;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(41, 128, 185, 0.9), rgba(52, 152, 219, 0.9));
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .hero-title {
            font-size: 4rem;
            font-weight: 700;
            color: #fff;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .hero-subtitle {
            font-size: 1.5rem;
            color: #ecf0f1;
            max-width: 800px;
            margin: 0 auto;
        }

        .section-title {
            font-size: 2.5rem;
            color: #3498db;
            font-weight: 600;
            margin-bottom: 40px;
            position: relative;
            display: inline-block;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 50%;
            height: 3px;
            background-color: #3498db;
            transition: width 0.3s ease;
        }

        .section-title:hover::after {
            width: 100%;
        }

        .about-card {
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 40px;
            margin-bottom: 30px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .about-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .about-icon {
            font-size: 3rem;
            color: #3498db;
            margin-bottom: 20px;
        }

        .feature-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 30px;
        }

        .feature-icon {
            font-size: 1.5rem;
            color: #3498db;
            margin-right: 15px;
            background-color: #ecf0f1;
            padding: 10px;
            border-radius: 50%;
        }

        .feature-text h4 {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .feature-text p {
            font-size: 1rem;
            color: #7f8c8d;
        }

        .cta-section {
            background-color: #3498db;
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }

        .cta-section::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 10%, transparent 40%);
            transform: rotate(30deg);
        }

        .cta-content {
            position: relative;
            z-index: 1;
        }

        .cta-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #fff;
            margin-bottom: 20px;
        }

        .cta-text {
            font-size: 1.2rem;
            color: #ecf0f1;
            margin-bottom: 30px;
        }

        .btn-cta {
            background-color: #fff;
            color: #3498db;
            font-size: 1.1rem;
            font-weight: 600;
            padding: 12px 30px;
            border-radius: 30px;
            transition: all 0.3s ease;
        }

        .btn-cta:hover {
            background-color: #2c3e50;
            color: #fff;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>

    <!-- Hero Section -->
    <section class="hero-section text-center">
        <div class="container hero-content">
            <h1 class="hero-title">About Us</h1>
            <p class="hero-subtitle">Welcome to the platform designed to connect students, staff, and projects for collaborative growth!</p>
        </div>
    </section>

    <!-- About Us Content -->
    <section class="container py-5">
        <div class="row justify-content-center mb-5">
            <div class="col-md-8 text-center">
                <h2 class="section-title">Our Mission</h2>
                <p>Our mission is to provide a seamless and interactive platform where students can engage in academic and professional projects, collaborate with mentors, and enhance their learning experiences.</p>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="about-card text-center">
                    <i class="fas fa-lightbulb about-icon"></i>
                    <h3>Inspire</h3>
                    <p>We inspire students to explore their potential and push the boundaries of their knowledge.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="about-card text-center">
                    <i class="fas fa-users about-icon"></i>
                    <h3>Connect</h3>
                    <p>We connect students with mentors, peers, and industry professionals to foster meaningful relationships.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="about-card text-center">
                    <i class="fas fa-rocket about-icon"></i>
                    <h3>Innovate</h3>
                    <p>We encourage innovation by providing a platform for creative problem-solving and project development.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="container py-5">
        <h2 class="section-title text-center">Why Choose Us?</h2>
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="feature-item">
                    <i class="fas fa-check-circle feature-icon"></i>
                    <div class="feature-text">
                        <h4>Comprehensive Platform</h4>
                        <p>A one-stop platform for students to find projects, track progress, and showcase their achievements.</p>
                    </div>
                </div>
                <div class="feature-item">
                    <i class="fas fa-user-graduate feature-icon"></i>
                    <div class="feature-text">
                        <h4>Mentorship Opportunities</h4>
                        <p>Students can connect with staff and industry professionals for guidance and mentorship.</p>
                    </div>
                </div>
                <div class="feature-item">
                    <i class="fas fa-hands-helping feature-icon"></i>
                    <div class="feature-text">
                        <h4>Collaboration</h4>
                        <p>A collaborative environment for students to work together on projects across various domains.</p>
                    </div>
                </div>
                <div class="feature-item">
                    <i class="fas fa-chart-line feature-icon"></i>
                    <div class="feature-text">
                        <h4>Career Growth</h4>
                        <p>We provide resources to help students enhance their career prospects through hands-on experience and exposure to real-world challenges.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section class="cta-section">
        <div class="container text-center cta-content">
            <h2 class="cta-title">Ready to Start Your Journey?</h2>
            <p class="cta-text">Join our platform today and unlock a world of opportunities for growth and collaboration!</p>
            <a href="../index.php" class="btn btn-cta">Get Started Now</a>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
