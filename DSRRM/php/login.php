<?php
session_start();

$errors = [
    'login' => $_SESSION['login_error'] ?? '', 
    'register' => $_SESSION['register_error'] ?? ''
];

$activeForm = $_SESSION['active_form'] ?? 'login';

session_unset();

function showError ($error) {
    return !empty($error) ? "<p class='error-message'>$error</p>" : '';
}

function isActiveForm($formName, $activeForm) {
    return $formName === $activeForm ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="../css/loginstyle.css">
    <style>

@keyframes slideDown {
    from {
        transform: translateY(-100px); 
        opacity: 0;                    
    }
    to {
        transform: translateY(0);      
        opacity: 1;                    
    }
}

.container {
    background: white;
    padding: 40px;
    border-radius: 25px;
    width: 100%;
    max-width: 450px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);

    animation: slideDown 0.8s ease-out forwards;
}

.form-box {
    display: none;
}

.form-box.active {
    display: block;
}
    </style>
</head>
<body>

<nav class="navbar">
    <div class="logo">
        <img src="../img/logo clinic.jpg" alt="Logo" class="logo-img">
        <span>DSRRM CLINIC</span>
    </div>
    <ul class="nav-links">
        <li><a href="../html/frontpage.html">Home</a></li>
        <li><a href="../html/frontpage.html">About Us</a></li>
        <li><a href="../html/frontpage.html">Services</a></li>
        <li><a href="../html/frontpage.html">Terms and Policy</a></li>
    </ul>
    <a href="../php/login.php" class="login-btn">Log In</a>
</nav>

<div class="hero">
    <div class="container">
        <div class="form-box <?=isActiveForm('login', $activeForm) ?>" id="login-form">
            <form action="login_register.php" method="post">
                <h2>Login to DSRRM Clinic</h2>
                <?= showError($errors['login']) ?>
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="login">Login</button>
                <p>Don't have an account yet? <a href="#" onclick="showForm('register-form')">Click here</a></p>
            </form>
        </div>

        <div class="form-box <?=isActiveForm('register', $activeForm) ?>" id="register-form">
            <form action="login_register.php" method="post">
                <h2>Register to DSRRM Clinic</h2>
                <?= showError($errors['register']) ?>
                <input type="text" name="name" placeholder="Name" required>
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <select name="role" required>
                    <option value="">--Select Role--</option>
                    <option value="patient">Patient</option>
                    <option value="doctor">Doctor</option>
                    <option value="admin">Admin</option>
                </select>
                <button type="submit" name="register">Register</button>
                <p>Already have an account? <a href="#" onclick="showForm('login-form')">Click here</a></p>
            </form>
        </div>
    </div>
</div>


</script>
</body>
</html>