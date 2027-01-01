
<style>
        :root {
            --primary-color: #4B89DC;
            --secondary-color: #8CC152;
            --accent-color: #FFB74D;
        }

        .intro-section {
          
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }

        .intro-section::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, var(--accent-color) 0%, transparent 70%);
            opacity: 0.1;
            border-radius: 50%;
            transform: translate(100px, -100px);
        }

        .intro-image {
            border-radius: 20px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
            overflow: hidden;
            transform: rotate(-2deg);
            transition: transform 0.3s ease;
        }

        .intro-image:hover {
            transform: rotate(0deg);
        }

        .feature-card {
            background: white;
            border-radius: 15px;
            border: none;
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            height: 100%;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            font-size: 25px;
            transition: all 0.3s ease;
        }

        .feature-card:hover .feature-icon {
            transform: scale(1.1);
        }

        .highlight-text {
            color: var(--primary-color);
            font-weight: 600;
        }

        .section-title {
            position: relative;
            margin-bottom: 40px;
            padding-bottom: 15px;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 3px;
            background: var(--accent-color);
        }

        .features-section {
            padding: 80px 0;
            background-color: #f8f9fa;
        }

        .intro-text {
            line-height: 1.8;
        }
    </style>

<!-- Introduction Section -->
<section class="intro-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <h4 class=" fw-bold mb-4">Welcome to Modern Kindergarten</h4>
                <div class="section-title">
                    <h2>Where Learning Takes Flight</h2>
                </div>
                <p class="intro-text">
                    At Modern Kindergarten, we believe every child is unique and deserves a nurturing environment to grow and learn. 
                    Since 2010, we've been providing exceptional early childhood education that combines play-based learning 
                    with structured activities to develop well-rounded individuals.
                </p>
                <p class="intro-text">
                    Our state-of-the-art facility is designed to inspire creativity, curiosity, and confidence in children 
                    aged 2-6 years. With a team of dedicated educators and a comprehensive curriculum, we ensure your child 
                    receives the best possible start in their educational journey.
                </p>
                <div class="mt-4">
                    <a href="#contact" class="btn btn-primary btn-lg me-3">Contact Us</a>
                    <a href="#about" class="btn btn-outline-primary btn-lg">Learn More</a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="intro-image">
                    <!-- Placeholder for Modern_Kindergarten image -->
                    <div style="background-color: #4B89DC; height: 400px; width: 100%; display: flex; align-items: center; justify-content: center; color: white;">
                        <i class="fas fa-school fa-4x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features-section" id="about">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Our Features & Services</h2>
            <p class="lead">Providing the best environment for your child's growth and development</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="feature-card p-4">
                    <div class="feature-icon" style="background-color: #FFE5E5;">
                        <i class="fas fa-brain" style="color: #FF7676;"></i>
                    </div>
                    <h3>Creative Learning</h3>
                    <p>Interactive activities and hands-on experiences that stimulate young minds and foster creativity.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="feature-card p-4">
                    <div class="feature-icon" style="background-color: #E5F3FF;">
                        <i class="fas fa-chalkboard-teacher" style="color: #4B89DC;"></i>
                    </div>
                    <h3>Expert Teachers</h3>
                    <p>Qualified and experienced educators dedicated to nurturing your child's potential.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="feature-card p-4">
                    <div class="feature-icon" style="background-color: #E5FFE8;">
                        <i class="fas fa-puzzle-piece" style="color: #8CC152;"></i>
                    </div>
                    <h3>Play-Based Learning</h3>
                    <p>Engaging activities that make learning fun while developing essential skills.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="feature-card p-4">
                    <div class="feature-icon" style="background-color: #FFF3E5;">
                        <i class="fas fa-shield-alt" style="color: #FFB74D;"></i>
                    </div>
                    <h3>Safe Environment</h3>
                    <p>Secure facilities and strict safety protocols to ensure your child's wellbeing.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="feature-card p-4">
                    <div class="feature-icon" style="background-color: #F5E5FF;">
                        <i class="fas fa-music" style="color: #AC92EC;"></i>
                    </div>
                    <h3>Arts & Music</h3>
                    <p>Rich cultural programs including music, dance, and creative arts activities.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="feature-card p-4">
                    <div class="feature-icon" style="background-color: #FFE5F3;">
                        <i class="fas fa-heartbeat" style="color: #FF8DC7;"></i>
                    </div>
                    <h3>Health & Nutrition</h3>
                    <p>Balanced meal plans and regular physical activities for healthy development.</p>
                </div>
            </div>
        </div>
    </div>
</section>