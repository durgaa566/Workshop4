<?php
$errors = [
    'name' => '',
    'email' => '',
    'password' => '',
    'confirm_password' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {

    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($name === '') {
        $errors['name'] = 'Please enter name';
    }

    if ($email === '') {
        $errors['email'] = 'Please enter email';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Invalid email format';
    }

    if ($password === '') {
        $errors['password'] = 'Please enter password';
    } else {
        if (strlen($password) < 8)
            $errors['password'] = 'Password must be at least 8 characters';
        elseif (!preg_match('/[A-Z]/', $password))
            $errors['password'] = 'Must contain uppercase letter';
        elseif (!preg_match('/[0-9]/', $password))
            $errors['password'] = 'Must contain a number';
        elseif (!preg_match('/[\W]/', $password))
            $errors['password'] = 'Must contain a special character';
    }

    if ($confirm_password === '') {
        $errors['confirm_password'] = 'Please confirm password';
    } elseif ($password !== $confirm_password) {
        $errors['confirm_password'] = 'Passwords do not match';
    }

    if (!array_filter($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $user = [
            'name' => $name,
            'email' => $email,
            'password' => $hashedPassword
        ];

        $file = 'users.json';
        $users = [];

        if (file_exists($file)) {
            $users = json_decode(file_get_contents($file), true) ?? [];
        }

        $users[] = $user;
        file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT));

        echo "<p style='color:green;'>Registration successful</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Registration</title>
</head>
<body>

<form method="POST" action="">
    <label>Name:</label>
    <input type="text" name="name">
    <span style="color:red;"><?= $errors['name'] ?></span><br><br>

    <label>Email:</label>
    <input type="email" name="email">
    <span style="color:red;"><?= $errors['email'] ?></span><br><br>

    <label>Password:</label>
    <input type="password" name="password">
    <span style="color:red;"><?= $errors['password'] ?></span><br><br>

    <label>Confirm Password:</label>
    <input type="password" name="confirm_password">
    <span style="color:red;"><?= $errors['confirm_password'] ?></span><br><br>

    <button type="submit" name="register">Register</button>
</form>

</body>
</html>
