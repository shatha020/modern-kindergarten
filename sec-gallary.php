
    <!-- روابط Bootstrap وBootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- رابط خط Cairo -->
    <!-- slick -->
    <!-- Owl Carousel CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
    <!-- سكريبتات -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        /* متغيرات CSS */
        :root {
            --navbar-bg-transparent: transparent;
            --navbar-bg-solid: rgba(255, 255, 255, 1);
            --text-color-initial: white;
            --text-hover: red;
            --text-color: #1d6b32;
            --primary-color: #ff0000;
            --secondary-color: #6c757d;
            --lightened-color: #e4ffe8;
            --back-color-icon: #1d6b32;
            --back-color-section: #E4FFE8;
            --border-color: #f8f9fa;
        }

        /* تطبيق خط Cairo على كل العناصر */
        body {
            font-family: 'Cairo', sans-serif;
        }

        /* إعدادات المعرض */
        .slider-gallary {
            margin-right: 6px !important;
            margin-left: 6px !important;
            border-radius: 40px !important;
            overflow: hidden;
        }

        .owl-carousel .item {
            height: 250px;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 24px;
        }

        .owl-carousel .item img {
            max-height: 100%;
            width: auto;
            border-radius: 10px;
            transition: transform 0.3s ease-in-out;
        }

        .owl-carousel .item:hover img {
            transform: scale(1.1);
        }

        .lightbox {
            display: none;
            position: fixed;
            z-index: 1000;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8);
            justify-content: center;
            align-items: center;
        }

        .lightbox-content {
            max-width: 90%;
            max-height: 90%;
            position: relative;
        }

        .lightbox-image {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .close-button,
        .nav-button {
            position: absolute;
            font-size: 30px;
            color: white;
            cursor: pointer;
            background-color: rgba(0, 0, 0, 0.5);
            padding: 10px;
            border-radius: 5px;
        }

        .close-button {
            top: 20px;
            right: 20px;
        }

        .nav-button {
            top: 50%;
            transform: translateY(-50%);
        }

        .prev-button {
            left: 20px;
        }

        .next-button {
            right: 20px;
        }

        .owl-nav,
        .owl-dots {
            display: none;
        }

        .section-title {
            text-align: center;
            padding-bottom: 30px;
        }

        .section-title h2 {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 20px;
            padding-bottom: 20px;
            position: relative;
            color: var(--text-section-title-color);
        }

        

        .section-title h2::after {
            content: '';
            position: absolute;
            display: block;
            width: 40px;
            height: 3px;
            background: var(--primary-color);
            bottom: 10;
            left: calc(50% - 20px);
        }
    </style>
    <main>
        <!-- start section slider gallary  -->
        <section id="gallery" class="container-fluid" style="direction: ltr !important;">
            <div class="container">
                <div class="section-title">
                    <h2> Gallery </h2>
                </div>
            </div>

            <div class="slider-gallary owl-carousel owl-theme" dir="ltr">
                <div class="item"><img src="./images/6.jpg" alt="صورة 1"></div>
                <div class="item"><img src="./images/7.webp" alt="صورة 2"></div>
                <div class="item"><img src="./images/3.jpg" alt="صورة 3"></div>
                <div class="item"><img src="./images/4.webp" alt="صورة 4"></div>
                <div class="item"><img src="./images/5.jpg" alt="صورة 5"></div>
            </div>

            <div class="lightbox">
                <span class="close-button">&times;</span>
                <div class="lightbox-content" dir="ltr">
                    <img class="lightbox-image" src="" alt="صورة كبيرة">
                    <span class="nav-button prev-button">&#10094;</span>
                    <span class="nav-button next-button">&#10095;</span>
                </div>
            </div>
        </section>
        <!-- end slider gallary -->
    </main>

    <script>
        // js to slider gallary
        $(document).ready(function () {
            // إعداد Owl Carousel
            $('.owl-carousel').owlCarousel({
                loop: true,
                margin: 6,
                nav: true,
                autoplay: true,
                autoplayTimeout: 3000,
                autoplayHoverPause: true,
                responsive: {
                    0: { items: 1 },
                    600: { items: 2 },
                    1000: { items: 3 },
                    1200: { items: 5 }
                }
            });

            const lightbox = document.querySelector('.lightbox');
            const lightboxImage = document.querySelector('.lightbox-image');
            const closeButton = document.querySelector('.close-button');
            const prevButton = document.querySelector('.prev-button');
            const nextButton = document.querySelector('.next-button');
            let currentLightboxIndex = 0;
            const slides = document.querySelectorAll('.item img');

            function openLightbox(index) {
                currentLightboxIndex = index;
                lightboxImage.src = slides[index].src;
                lightbox.style.display = 'flex';
            }

            function closeLightbox() {
                lightbox.style.display = 'none';
            }

            function navigateLightbox(direction) {
                currentLightboxIndex = (currentLightboxIndex + direction + slides.length) % slides.length;
                lightboxImage.src = slides[currentLightboxIndex].src;
            }

            slides.forEach((slide, index) => {
                slide.addEventListener('click', () => openLightbox(index));
            });

            closeButton.addEventListener('click', closeLightbox);
            prevButton.addEventListener('click', () => navigateLightbox(-1));
            nextButton.addEventListener('click', () => navigateLightbox(1));
        });
    </script>

