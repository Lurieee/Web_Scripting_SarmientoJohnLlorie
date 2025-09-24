<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    $file = "users.txt";
    if (!file_exists($file)) {
        die("❌ No users registered yet. <a href='register.html'>Register</a>");
    }

    $users = file($file, FILE_IGNORE_NEW_LINES);
    foreach ($users as $user) {
        list($storedUser, $storedHash) = explode(":", $user);
        if ($username === $storedUser && password_verify($password, $storedHash)) {
            die("✅ Welcome, $username!");
        }
    }

    die("❌ Invalid credentials. <a href='login.html'>Try again</a>");
}
?>
