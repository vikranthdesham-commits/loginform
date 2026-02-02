<?php
session_start();
$errors=[
    'login'=>$_SESSION['login_error'] ?? '',
    'register'=>$_SESSION['register_error'] ?? ''
]
;
$active_form = $_SESSION['active_form'] ?? 'login';
 
session_unset();

function showError($error) {
    return (!empty($error)) ?"<p class='error-message'>$error</p>" : '';
       
    }
function isActiveForm($formName, $active_form) {
    return ($formName === $active_form) ? 'active' : '';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>vikranth</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
      <div class="form-box <?= isActiveForm('login', $active_form) ?>" id="login-form">
    
    <form action="login_form.php" method="post">
        <h2>Login</h2><br><br>
        <?=showError($errors['login'])?>
        <label for="email"></label>
        <input type="email" id="email" name="email" placeholder="email" required><br><br>
        
        <label for="password"></label>
        <input type="password" id="password" name="password"placeholder="password"  required><br><br>
        <button type="submit" name="login">login</button>
        <p>Don't have an account? <a href="#" onclick="showform('register-form')">Register</a></p>
    </form>
    </div>
    
    <div class="form-box <?=isActiveForm('register', $active_form) ?>" id="register-form">
    
    <form action="login_form.php" method="post">
        <h2>Register</h2><br><br>
        <?=showError($errors['register'])?>
        <label for="name-label"></label>
        <input type="text" id="name" name="name" placeholder="Name" required><br><br>

        <label for="email"></label>
        <input type="email" id="email" name="email" placeholder="email" required><br><br>
        
        <label for="password"></label>
        <input type="password" id="password" name="password" placeholder="password" required><br><br>

        <input type="hidden" name="role" value="user">
        <div class="role-display">Role: User</div>
        <button type="submit" name="register">Register</button>
        <p>Already have an account? <a href="#" onclick="showform('login-form')">Login</a></p>    
    </form>
    </div>

    </div>

    <script src="script.js"></script>
</body>
</html>