<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="dbstyle.css"> 
    <title>Home | TUF Hostel Portal</title>
    <style>
        /* Background image setup for the white part (Pichla halka background) */
        .hero-section {
            padding: 40px 20px; /* Padding thori kam ki hai taake upar jagah banay */
            text-align: center;
            /* Yahan apni background image ka path dein jo halki nazar aaye */
            background: linear-gradient(rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.9)), 
                        url('university_building.jpg'); 
            background-size: cover;
            background-position: center;
            min-height: 500px;
        }

        /* --- NAYI IMAGE KA STYLE --- */
        .top-banner-img {
            width: 100%;          /* Container ki poori chaurai le */
            max-width: 900px;     /* Text ke hisab se maximum width */
            height: auto;         /* Image kharab na ho, aspect ratio same rahe */
            margin-bottom: 30px;  /* Heading aur image ke darmiyan fasla */
            border-radius: 8px;   /* Konay thoray gol (optional) */
            box-shadow: 0 4px 8px rgba(0,0,0,0.1); /* Halka sa saya (optional) */
        }

        /* Icons Section Styling (Pehle wala same code) */
        .icons-container {
            display: flex;
            justify-content: center;
            gap: 50px;
            margin-top: 40px;
            flex-wrap: wrap;
        }

        .icon-box {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            width: 200px;
            transition: 0.3s;
        }

        .icon-box:hover {
            transform: translateY(-5px);
        }

        .icon-box img {
            width: 60px;
            margin-bottom: 10px;
        }

        .icon-box h3 {
            color: var(--primary-red);
            font-size: 1.2rem;
        }
    </style>
</head>
<body>
    <header>
        <h1>TUF University Hostel Portal</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="about.php">About Us</a>
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="student_form.php">Request Room</a>
                <a href="index.php" style="color: yellow;">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="signup.php">Register</a>
            <?php endif; ?>
        </nav>
    </header>

    <div class="hero-section">
        
        <img src="https://tuf.edu.pk/Main/frontend/images/new-design/faculty-banner.png" alt="University Banner" class="top-banner-img">

        <h2 style="color: var(--primary-red); font-size: 2.5rem;">Welcome to The University of Faisalabad</h2>
        <p style="font-size: 1.2rem; color: #555;">Your comfort is our priority. Apply for your hostel room online.</p>
        
        <?php if(!isset($_SESSION['user_id'])): ?>
            <div style="margin-top: 20px;">
                <button onclick="window.location.href='login.php'" class="btn-red">Get Started</button>
            </div>
        <?php else: ?>
            <p style="margin-top: 20px;">Welcome back, <strong><?php echo $_SESSION['user_name'] ?? 'Student'; ?></strong>!</p>
        <?php endif; ?>

        <div class="icons-container">
            <div class="icon-box">
                <span style="font-size: 50px;">🏠</span>
                <h3>Secure Rooms</h3>
                <p>Safe and clean environment.</p>
            </div>
            <div class="icon-box">
                <span style="font-size: 50px;">📶</span>
                <h3>Free Wi-Fi</h3>
                <p>24/7 high-speed internet.</p>
            </div>
            <div class="icon-box">
                <span style="font-size: 50px;">🍱</span>
                <h3>Quality Food</h3>
                <p>Hygienic mess facilities.</p>
            </div>
        </div>
    </div>
</body>
</html>
<?php include 'footer.php'; ?>