<?php
include 'db.php'; // Database connection
session_start();

// --- 1. SIGNUP LOGIC ---
if (isset($_POST['signup'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Password secure karne ke liye

    $userData = [
        'name' => $name,
        'email' => $email,
        'password' => $password,
        'role' => $role
    ];

    $result = $usersCollection->insertOne($userData);
    
    if ($result->getInsertedCount() > 0) {
        echo "<script>alert('Account Created Successfully!'); window.location='login.php';</script>";
    }
}

// --- 2. LOGIN LOGIC ---
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $user = $usersCollection->findOne(['email' => $email]);

    if ($user && password_verify($password, $user['password'])) {
        // Session mein data save karna taake website ko pata chale kaun login hai
        $_SESSION['user_id'] = (string)$user['_id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['role'] = $user['role'];

        // Role ke mutabiq redirect karna
        if ($user['role'] == 'warden') {
            header("Location: warden_panel.php");
        } else {
            header("Location: index.php");
        }
    } else {
        echo "<script>alert('Invalid Email or Password!'); window.location='login.php';</script>";
    }
}
?>