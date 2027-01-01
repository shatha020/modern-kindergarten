<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <link rel="icon" type="image/webp" href="./images/logo.webp">


    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="index, follow">

    <?php
    $siteName = '   روضة الأطفال الحديثة | Modern Kindergarten';
$page = isset($_GET['page']) ? htmlspecialchars($_GET['page'], ENT_QUOTES, 'UTF-8') : 'روضة الاطفال الحديثة ';
$allowed_pages = ['الرئيسية'];

if (!in_array($page, $allowed_pages)) {
    $page = '  روضة الاطفال الحديثة';
}

$title = $siteName . ' | ' . $page;
?>
<title><?php echo $title; ?></title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cairo+Play:wght@800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<!-- Owl Carousel CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
 
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
   <style>
       body {
       font-family: "Cairo", serif;
  font-weight: 700;
  background-color: #E4F7FA;
        font-style: normal;
        justify-content: center;
        
      
    }
    
    .navbar {
            transition: background-color 0.3s ease;
            padding: 50px;
        }

        .navbar.scrolled {
            background-color: white !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar-brand {
            font-weight: bold;
            font-size: 24px;
        }

        .nav-link {
            color: #333 !important;
            font-weight: 500;
            transition: color 0.3s ease;
            margin: 0 10px;
            position: relative;
        }

        .nav-link:hover {
            color: #007bff !important;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            background: #007bff;
            bottom: 0;
            left: 0;
            transition: width 0.3s;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .navbar-toggler {
            border: none;
            padding: 0;
        }

        .navbar-toggler:focus {
            box-shadow: none;
        }

        .navbar-toggler i {
            font-size: 24px;
        }

        @media (max-width: 991.98px) {
            .offcanvas {
                max-width: 300px;
            }

            .offcanvas-body {
                padding-top: 20px;
            }

            .nav-link {
                padding: 10px 0;
                margin: 10px ;
            }
        }
        /* الكود الحالي للرابط */
.nav-link {
    color: #333 !important;
    font-weight: 500;
    transition: color 0.3s ease;
    margin: 0 10px;
    position: relative;
    overflow: hidden; /* لتقييد التأثير داخل حدود الرابط */
}

/* تغيير لون الرابط عند التمرير */
.nav-link:hover {
    color: #007bff !important;
}

/* إضافة التأثير حول الرابط */
.nav-link::before {
    content: '';
    position: absolute;
    width: 0;
    height: 0;
    border-radius: 20%; /* جعل التأثير دائري */
    background: rgba(0, 123, 255, 0.2); /* لون نصف شفاف */
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%); /* لتمركز التأثير حول النص */
    transition: width 0.4s ease, height 0.4s ease;
}

/* توسيع التأثير عند تحريك الماوس */
.nav-link:hover::before {
    width: 120%; /* حجم التأثير عند التوسع */
    height: 120%;
}

        /* منع القائمة المنسدلة من الظهور عند النقر */
#accountDropdown .dropdown-menu {
    display: none;
}

/* عرض القائمة عند مرور الماوس */
#accountDropdown:hover .dropdown-menu {
    display: block;
    margin-top: 5px; /* لتجنب أي مسافة إضافية */
}

   </style>
</head>
<body>


    <nav class="navbar navbar-expand-lg fixed-top bg-transparent p-5">
        <div class="container">
        <a class="navbar-brand" href="#">
    <img src="images/logo.webp" alt="روضة الأطفال" style="height: 50px; border-radius: 50%;">
</a>

            
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-controls="sidebar">
                <i class="bi bi-list" id="toggleIcon"></i>
            </button>

            <div class="offcanvas offcanvas-start" tabindex="-1" id="sidebar">
                <div class="offcanvas-header">
                    <a class="navbar-brand" href="#">
                        <i class="bi bi-code-slash"></i> LOGO
                    </a>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">
                                <i class="bi bi-house-door"></i> Home
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php#about">
                                <i class="bi bi-info-circle"></i> About
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php#services">
                                <i class="bi bi-gear"></i> Services
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link" href="index.php#activities">
                                <i class="bi bi-gear"></i> activities
                            </a>
                        </li>
                        
                       
                        <li class="nav-item">
                            <a class="nav-link" href="index.php#gallery">
                                <i class="bi bi-info"></i> gallery
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php#contact">
                                <i class="bi bi-envelope"></i> Contact
                            </a>
                        </li>
                        <li class="nav-item dropdown" id="accountDropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" aria-expanded="false">
                        <i class="bi bi-person-circle"></i> Account
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item" href="register.php">
                                <i class="bi bi-person-plus"></i> Signup 
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="login.php">
                                <i class="bi bi-box-arrow-in-right"></i> Login 
                            </a>
                        </li>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    
    <script>
        // الحصول على العناصر
const dropdown = document.getElementById('accountDropdown');
const dropdownMenu = dropdown.querySelector('.dropdown-menu');

// إظهار القائمة عند المرور
dropdown.addEventListener('mouseenter', () => {
    dropdownMenu.classList.add('show');
});

// إخفاء القائمة عند مغادرة الماوس
dropdown.addEventListener('mouseleave', () => {
    dropdownMenu.classList.remove('show');
});

        // Change navbar background on scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Toggle icon between hamburger and X
        const sidebar = document.getElementById('sidebar');
        const toggleIcon = document.getElementById('toggleIcon');

        sidebar.addEventListener('show.bs.offcanvas', function () {
            toggleIcon.classList.remove('bi-list');
            toggleIcon.classList.add('bi-x-lg');
        });

        sidebar.addEventListener('hide.bs.offcanvas', function () {
            toggleIcon.classList.remove('bi-x-lg');
            toggleIcon.classList.add('bi-list');
        });
    </script>