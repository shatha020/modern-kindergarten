<?php require_once("section-head.php");?>
<style>
        .about-section {
         padding: 80px 0;
        }

        .about-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
            height: 100%;
        }

        .about-card:hover {
            transform: translateY(-5px);
        }

        .about-icon {
            width: 60px;
            height: 60px;
            background: #ff6b6b;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            color: white;
            font-size: 24px;
            margin-bottom: 20px;
        }

        .section-title {
            position: relative;
            margin-bottom: 60px;
            color: #2d4059;
        }

        .section-title:after {
            content: '';
            position: absolute;
            left: 50%;
            bottom: -15px;
            transform: translateX(-50%);
            width: 50px;
            height: 3px;
            background: #ff6b6b;
        }

        .card-title {
            color: #2d4059;
            font-weight: 600;
        }

        .card-text {
            color: #666;
            line-height: 1.6;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #ff6b6b;
        }

        .stat-label {
            color: #666;
            font-size: 0.9rem;
        }
    </style>
</head>


<section class="about-section" id="about">
    <div class="container">
        <h2 class="text-center section-title mb-5">About Us</h2>
        
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="about-card p-4 text-center">
                    <div class="about-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <h3 class="card-title">Our Vision</h3>
                    <p class="card-text">To create a nurturing environment where every child can discover, learn, and grow to their full potential.</p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="about-card p-4 text-center">
                    <div class="about-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3 class="card-title">Our Mission</h3>
                    <p class="card-text">Providing high-quality early childhood education through innovative learning methods and dedicated care.</p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="about-card p-4 text-center">
                    <div class="about-icon">
                        <i class="fas fa-shapes"></i>
                    </div>
                    <h3 class="card-title">Our Values</h3>
                    <p class="card-text">We believe in creativity, respect, safety, and the unique potential within every child.</p>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-4">
            <div class="col-6 col-md-3">
                <div class="about-card p-4 text-center">
                    <div class="stat-number">15+</div>
                    <div class="stat-label">Years Experience</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="about-card p-4 text-center">
                    <div class="stat-number">500+</div>
                    <div class="stat-label">Happy Students</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="about-card p-4 text-center">
                    <div class="stat-number">30+</div>
                    <div class="stat-label">Qualified Teachers</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="about-card p-4 text-center">
                    <div class="stat-number">20+</div>
                    <div class="stat-label">Activities & Programs</div>
                </div>
            </div>
        </div>
    </div>
</section>


