<?php require_once("section-head.php");?>
<?php require_once("header.php");?>
<style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600&display=swap');
        
        body {
            font-family: 'Cairo', sans-serif;
            background: linear-gradient(rgba(255,255,255,0.9), rgba(255,255,255,0.9)),
                        url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI1MCIgaGVpZ2h0PSI1MCI+CiAgPHBhdGggZD0iTTAgMGg1MHY1MEgweiIgZmlsbD0iI2ZmZiIvPgogIDxjaXJjbGUgY3g9IjI1IiBjeT0iMjUiIHI9IjIwIiBmaWxsPSJub25lIiBzdHJva2U9IiNmZmQ3MDAiIHN0cm9rZS13aWR0aD0iMiIvPgo8L3N2Zz4=');
            min-height: 100vh;
        }

        .registration-container {
            animation: fadeIn 1s ease-in;
        }

        .form-container {
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }

        .tips-container {
            background-color: #fff5e6;
            border-radius: 15px;
            border-right: 5px solid #ffd700;
        }

        .form-label {
            color: #2c3e50;
            font-weight: 600;
        }

        .form-control {
            border-radius: 10px;
            border: 2px solid #e0e0e0;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: #ffd700;
            box-shadow: 0 0 0 0.2rem rgba(255, 215, 0, 0.25);
        }

        .btn-primary {
            background-color: #4CAF50;
            border: none;
            border-radius: 10px;
            padding: 10px 30px;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            background-color: #45a049;
            transform: translateY(-2px);
        }

        .icon-container {
            width: 40px;
            height: 40px;
            background-color: #ffd700;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 10px;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .floating {
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
    </style>
<br><br><br><br>
    <div class="container registration-container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="text-center mb-4">
                    <h1 class="text-primary mb-3 floating">
                        <i class="fas fa-school"></i> Modern Kindergarten
                    </h1>
                    <p class="text-muted">Welcome to our family! Please fill out the form below to register your child.</p>
                </div>
                
                <div class="row">
                    <div class="col-md-8">
                        <div class="form-container p-4">
                            <form autocomplete="off" onsubmit="event.preventDefault();">
                        <p class="small text-muted" role="note">Academic form preview only. Do not enter real information about children or guardians.</p>
                                <div class="mb-3">
                                    <label class="form-label">
                                        <i class="fas fa-child"></i> Child's Name
                                    </label>
                                    <input type="text" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">
                                        <i class="fas fa-calendar-alt"></i> Date of Birth
                                    </label>
                                    <input type="date" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">
                                        <i class="fas fa-user-friends"></i> Guardian's Name
                                    </label>
                                    <input type="text" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">
                                        <i class="fas fa-phone"></i> Phone Number
                                    </label>
                                    <input type="tel" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">
                                        <i class="fas fa-envelope"></i> Email
                                    </label>
                                    <input type="email" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">
                                        <i class="fas fa-home"></i> Address
                                    </label>
                                    <textarea class="form-control" rows="3" required></textarea>
                                </div>

                                <button type="submit" class="btn btn-primary w-100" disabled>
                                    <i class="fas fa-paper-plane"></i> Submit Registration Request
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="tips-container p-3 mb-3">
                            <h5 class="text-primary">
                                <i class="fas fa-lightbulb"></i> Important Tips
                            </h5>
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success"></i>
                                    Suitable age for registration: 3 to 5 years
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success"></i>
                                    Please attach a recent photo of the child
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success"></i>
                                    Ensure the phone number entered is correct
                                </li>
                            </ul>
                        </div>

                        <div class="tips-container p-3">
                            <h5 class="text-primary">
                                <i class="fas fa-star"></i> Kindergarten Features
                            </h5>
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success"></i>
                                    Specialized teaching staff
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success"></i>
                                    Various educational activities
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success"></i>
                                    Safe and stimulating environment
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <?php require_once("footer.php");?>
</body>
</html>
