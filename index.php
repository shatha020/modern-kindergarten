
<?php require_once("header.php");?>
<?php require_once("sec-hero.php");?>
<?php require_once("sec-about.php");?>
<?php require_once("sec-activites.php");?>
<?php require_once("sec-gallary.php");?>

<?php require_once("footer.php");?>

<style>
 * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
    height: 100vh;
    background: linear-gradient(120deg, #FF9AA2, #FFB7B2, #FFDAC1, #E2F0CB, #B5EAD7, #C7CEEA);
    position: relative;
    overflow-x: hidden;
}


        /* كرات ملونة */
        .ball {
            position: absolute;
            border-radius: 50%;
            animation: bounce 3s infinite alternate;
        }

        .ball1 {
            width: 40px;
            height: 40px;
            background: #FF6B6B;
            left: 10%;
            top: 20%;
        }

        .ball2 {
            width: 30px;
            height: 30px;
            background: #4ECDC4;
            right: 15%;
            top: 40%;
            animation-delay: 0.5s;
        }

        .ball3 {
            width: 35px;
            height: 35px;
            background: #FFD93D;
            left: 20%;
            bottom: 30%;
            animation-delay: 1s;
        }

        /* قلم رصاص */
        .pencil {
            position: absolute;
            right: 10%;
            bottom: 20%;
            width: 15px;
            height: 80px;
            background: #FFD700;
            transform: rotate(-45deg);
        }

        .pencil::before {
            content: '';
            position: absolute;
            top: -15px;
            left: 0;
            width: 0;
            height: 0;
            border-left: 7.5px solid transparent;
            border-right: 7.5px solid transparent;
            border-bottom: 15px solid #FF6B6B;
        }

        .pencil::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 15px;
            height: 15px;
            background: #8B4513;
        }

        /* كتاب */
        .book {
            position: absolute;
            left: 15%;
            top: 60%;
            width: 60px;
            height: 45px;
            background: #4169E1;
            border-radius: 5px;
            transform: rotate(-10deg);
        }

        .book::before {
            content: '';
            position: absolute;
            left: 5px;
            top: 5px;
            width: 50px;
            height: 5px;
            background: #ffffff;
            border-radius: 2px;
            box-shadow: 0 10px 0 #ffffff, 0 20px 0 #ffffff;
        }

        /* أشكال هندسية */
        .shape {
            position: absolute;
            opacity: 0.6;
        }

        .triangle {
            width: 0;
            height: 0;
            border-left: 25px solid transparent;
            border-right: 25px solid transparent;
            border-bottom: 40px solid #FF69B4;
            right: 30%;
            top: 15%;
        }

        .circle {
            width: 35px;
            height: 35px;
            background: #9370DB;
            border-radius: 50%;
            left: 25%;
            top: 25%;
        }

        .square {
            width: 30px;
            height: 30px;
            background: #32CD32;
            right: 20%;
            bottom: 30%;
        }

        /* قوس قزح مصغر */
        .mini-rainbow {
            position: absolute;
            width: 100px;
            height: 50px;
            border-radius: 50px 50px 0 0;
            background: linear-gradient(
                to bottom,
                #ff0000,
                #ff7f00,
                #ffff00,
                #00ff00,
                #0000ff,
                #4b0082
            );
            opacity: 0.5;
            left: 40%;
            top: 10%;
        }

        /* نجوم متحركة */
        .star {
            position: absolute;
            width: 0;
            height: 0;
            border-left: 10px solid transparent;
            border-right: 10px solid transparent;
            border-bottom: 20px solid #FFD700;
            animation: twinkle 1.5s infinite alternate;
        }

        .star:after {
            content: '';
            position: absolute;
            border-left: 10px solid transparent;
            border-right: 10px solid transparent;
            border-top: 20px solid #FFD700;
            top: 6px;
            left: -10px;
        }

        /* الرسوم المتحركة */
        @keyframes bounce {
            from { transform: translateY(0); }
            to { transform: translateY(-20px); }
        }

        @keyframes twinkle {
            from { opacity: 0.3; }
            to { opacity: 1; }
        }

        /* الغيوم */
        .cloud {
            position: absolute;
            background: white;
            border-radius: 20px;
            animation: float 15s infinite linear;
            opacity: 0.8;
        }

        .cloud::before,
        .cloud::after {
            content: '';
            position: absolute;
            background: white;
            border-radius: 50%;
        }

        .cloud1 {
            width: 80px;
            height: 30px;
            top: 30%;
            left: -80px;
        }

        .cloud1::before {
            width: 35px;
            height: 35px;
            top: -15px;
            left: 10px;
        }

        .cloud1::after {
            width: 30px;
            height: 30px;
            top: -10px;
            left: 35px;
        }

        @keyframes float {
            from { transform: translateX(-100px); }
            to { transform: translateX(calc(100vw + 100px)); }
        }
</style>

<!-- الكرات -->
    <div class="ball ball1"></div>
    <div class="ball ball2"></div>
    <div class="ball ball3"></div>

    <!-- قلم الرصاص -->
    <div class="pencil"></div>

    <!-- الكتاب -->
    <div class="book"></div>

    <!-- الأشكال الهندسية -->
    <div class="shape triangle"></div>
    <div class="shape circle"></div>
    <div class="shape square"></div>

    <!-- قوس قزح مصغر -->
    <div class="mini-rainbow"></div>

    <!-- النجوم -->
    <div class="star" style="top: 15%; left: 75%;"></div>
    <div class="star" style="top: 25%; right: 85%;"></div>
    <div class="star" style="bottom: 35%; left: 60%;"></div>

    <!-- الغيوم -->
    <div class="cloud cloud1"></div>

    <script>
     
        // إضافة المزيد من النجوم بشكل عشوائي
        function createRandomStars() {
            for(let i = 0; i < 10; i++) {
                const star = document.createElement('div');
                star.className = 'star';
                star.style.top = Math.random() * 80 + 10 + '%';
                star.style.left = Math.random() * 80 + 10 + '%';
                star.style.animationDelay = Math.random() * 2 + 's';
                document.body.appendChild(star);
            }
        }
        createRandomStars();
  
    </script>
</body>
</html>
