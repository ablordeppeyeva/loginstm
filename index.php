<?php
session_start();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h1>Create Account</h1>
            </div>
            
            <form id="registerForm" class="auth-form" method="post" action="fornh.php" >

                <div class="form-row">
                    <div class="input-field">
                        <input name="name" type="text" id="name" required>
                        <label for="name">Full Name</label>
                    </div>
                    <div class="input-field">
                        <input name="email" type="email" id="email" required>
                        <label for="email">Email</label>
                    </div>
                     <div class="input-field">
                        <input name="password" type="password" id="password" required>
                        <label for="email">Password</label>
                    </div>
                      <div class="input-field">
                        <input name="age" type="number" id="age" required>
                        <label for="age">Age</label>
                    </div>  
                </div>
                
                <div class="form-row">
                   
                    <div class="input-field">
                        <select name="role" id="role" required>
                            <option value="">Select Role</option>
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                        <label for="role">Role</label>
                    </div>
                </div>
                
                
                
                <button name="submit" type="submit" class="auth-btn">Create Account</button>
            </form>
            
            
            <div class="auth-footer">
                <p>Already have an account? <a href="signin.php" id="showLogin">Sign In</a></p>
            </div>
        </div>
        
         <div class="auth-card login-card" id="loginCard" style="display: none;">
            <div class="auth-header">
                <h1>Welcome Back</h1>
                <p>Sign in to your account</p>
            </div>
            <form id="loginForm" class="auth-form">
                <div class="input-field">
                    <input type="email" id="loginEmail" required>
                    <label for="loginEmail">Email Address</label>
                </div>
                
                
                
                <button name="submit" type="submit" class="auth-btn">Sign In</button>
            </form>
            
            <div class="auth-footer">
                <p>Don't have an account? <a href="#" id="showRegister">Create Account</a></p>
            </div>
        </div>
    </div>
<?php 
if(isset($_SESSION["message"])) {
    echo "". $_SESSION["message"] ."";
}
session_unset();
session_destroy();


;?>
</body>
</html>