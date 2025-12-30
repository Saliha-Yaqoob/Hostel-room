<?php
include 'db.php';
if (isset($_POST['signup'])) {
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $usersCollection->insertOne([
        'name' => $_POST['name'],
        'email' => $_POST['email'],
        'password' => $password,
        'role' => $_POST['role']
    ]);
    header("Location: login.php?success=Account Created!");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="dbstyle.css"> <title>Sign Up | TUF</title>
</head>
<body>
    <header><h1>TUF University Hostel Portal</h1></header>
    <div class="form-container">
        <h2>Create Account</h2>
        <form method="POST">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <select name="role">
                <option value="student">Student</option>
                <option value="warden">Warden</option>
            </select>
            <button type="submit" name="signup" class="btn-red">Sign Up</button>
        </form>
    </div>
</body>
</html>