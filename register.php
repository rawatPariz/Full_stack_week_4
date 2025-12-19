<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    if (empty($name)) $errors[] = "Name is required.";
    if (empty($email)) $errors[] = "Email is required.";
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email.";

    if (empty($password)) $errors[] = "Password is required.";
    elseif (strlen($password) < 6) $errors[] = "Password must be at least 6 characters.";
    elseif (!preg_match("/[!@#$%^&*]/", $password)) $errors[] = "Password must contain a special character.";

    if ($password !== $confirm_password) $errors[] = "Passwords do not match.";

    if (empty($errors)) {
        $file = "users.json";
        if (!file_exists($file)) file_put_contents($file, "[]");

        $json = file_get_contents($file);
        $users = json_decode($json, true);

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $users[] = [
            "name" => $name,
            "email" => $email,
            "password" => $hashed_password
        ];

        file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT));

        $success = "Registration Successful!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Result</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h2>Registration Result</h2>

<?php if ($success): ?>
    <p class="success"><?= $success ?></p>
<?php endif; ?>

<?php if (!empty($errors)): ?>
    <div class="error-box">
        <?php foreach ($errors as $e): ?>
            <p class="error"><?= $e ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<a class="back-btn" href="index.html">← Go Back</a>

</div>

</body>
</html>
