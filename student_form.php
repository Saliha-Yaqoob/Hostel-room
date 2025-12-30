<?php
include 'db.php'; // Database connection
session_start();

// Check karein ke user login hai ya nahi
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?error=Please login first");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="dbstyle.css"> <title>Request Room | TUF</title>
</head>
<body>
    <header>
        <h1>TUF University Hostel Portal</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="logout.php" style="color: yellow;">Logout</a>
        </nav>
    </header>

    <div class="container" style="margin-top: 50px;">
        <div class="form-container">
            <h2 style="color: var(--primary-red); text-align: center;">Hostel Room Application</h2>
            <p style="text-align: center;">Welcome, <strong><?php echo $_SESSION['user_name']; ?></strong>! Please fill your details.</p>
            
            <form action="submit_request.php" method="POST">
                <label>Student Full Name</label>
                <input type="text" name="student_name" value="<?php echo $_SESSION['user_name']; ?>" required>
                
                <label>Registration ID (e.g., TUF-2023)</label>
                <input type="text" name="student_id" placeholder="Enter your ID" required>
                
                <label>Select Hostel Hall</label>
                <select name="hall_name" required>
                    <option value="">-- Choose Hall --</option>
                    <option>Maryam Hall</option>
                    <option>Fatima Hall</option>
                    <option>Ayesha Hall</option>
                    <option>Ruquiya Hall</option>
                </select>

                <h3 style="margin-top: 20px;">Choose Room Type</h3>
                <div style="display: flex; gap: 20px; justify-content: space-around; margin: 20px 0;">
                    <div style="border: 1px solid #ddd; padding: 10px; border-radius: 8px; text-align: center;">
                        <img src="room2.jpg" alt="2-Bed" style="width: 100px; border-radius: 5px;"><br>
                        <p>2-Bed Room</p>
                        <input type="radio" name="room_pref" value="2-Bed-AC" required> AC 
                        <input type="radio" name="room_pref" value="2-Bed-NonAC"> Non-AC
                    </div>
                    <div style="border: 1px solid #ddd; padding: 10px; border-radius: 8px; text-align: center;">
                        <img src="room3.jpg" alt="3-Bed" style="width: 100px; border-radius: 5px;"><br>
                        <p>3-Bed Room</p>
                        <input type="radio" name="room_pref" value="3-Bed-AC"> AC 
                        <input type="radio" name="room_pref" value="3-Bed-NonAC"> Non-AC
                    </div>
                </div>

                <label>Contact Email</label>
                <input type="email" name="email" placeholder="Your email address" required>
                
                <button type="submit" name="submit_app" class="btn-red">Submit Application</button>
            </form>
        </div>
    </div>
</body>
</html>