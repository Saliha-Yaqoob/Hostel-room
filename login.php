<?php
include 'db.php'; // Database connection
session_start();

if (isset($_POST['login'])) {
    // Database mein user ko email se dhoondna
    $user = $usersCollection->findOne(['email' => $_POST['email']]);

    // Check karna ke user mil gaya aur password match kar raha hai
    if ($user && password_verify($_POST['password'], $user['password'])) {
        $_SESSION['user_id'] = (string)$user['_id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['role'] = $user['role'];
        
        // Role ke mutabiq redirect karna
        if ($user['role'] == 'warden') {
            header("Location: warden_panel.php"); //
        } else {
            header("Location: index.php");
        }
        exit();
    } else {
        $error = "Invalid Email or Password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="dbstyle.css"> <title>Login | TUF Hostel Portal</title>
</head>
<body>
    <header>
        <h1>TUF University Hostel Portal</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="about.php">About Us</a>
            <a href="signup.php">Register</a>
        </nav>
    </header>

    <div class="container">
        <div class="form-container">
            <h2>User Login</h2>
            
            <?php if(isset($error)): ?>
                <p style="color: #b3001b; text-align: center; font-weight: bold; background: #ffe6e6; padding: 10px; border-radius: 5px;">
                    <?php echo $error; ?>
                </p>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="Enter your email" required>
                
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter password" required>
                
                <button type="submit" name="login" class="btn-red">Login</button>
            </form>
            <p style="text-align: center; margin-top: 15px;">
                Don't have an account? <a href="signup.php" style="color: var(--primary-red); font-weight: bold;">Sign up here</a>
            </p>
        </div>
    </div>
</body>
</html>