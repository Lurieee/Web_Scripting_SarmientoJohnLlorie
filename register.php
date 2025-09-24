<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = trim($_POST["fullname"]);
    $email = trim($_POST["email"]);
    $username = trim($_POST["username"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];
    $gender = $_POST["gender"] ?? "";
    $hobbies = $_POST["hobbies"] ?? [];
    $country = $_POST["country"];

    // Validation
    if ($password !== $confirm_password) {
        die("❌ Passwords do not match. <a href='register.html'>Go back</a>");
    }

    // Check if username already exists
    $file = "users.txt";
    if (file_exists($file)) {
        $users = file($file, FILE_IGNORE_NEW_LINES);
        foreach ($users as $user) {
            list($storedUser,) = explode(":", $user);
            if ($username === $storedUser) {
                die("❌ Username already exists. <a href='register.html'>Try again</a>");
            }
        }
    }

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Save user
    $data = $username . ":" . $hashedPassword . ":" . $fullname . ":" . $email . ":" . $gender . ":" . implode(",", $hobbies) . ":" . $country . "\n";
    file_put_contents($file, $data, FILE_APPEND);

    echo "✅ Registration successful! <a href='login.html'>Login here</a>";
}
?>
