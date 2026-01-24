<?php
$name = $username = $Passwd = $confirmPasswd = '';
$nameErr = $usernameErr = $PasswdErr = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name']) ?? '';
    $username =trim($_POST['username'] ?? '');
    $Passwd = trim($_POST['Passwd'] ?? '');
    $confirmPasswd = $_POST['confirmPasswd'] ?? '';

    if (empty($name)) {
        $nameErr = 'Please input name!';
    }

    if (empty($username)) {
        $usernameErr = 'Please input username!';
    }

    if (empty($Passwd)) {
        $PasswdErr = 'Please input password!';
    } elseif ($Passwd !== $confirmPasswd) {
        $PasswdErr = 'Password not match!';
    }
    if(usernameExists($username)){
        $usernameErr = 'Username exists!';
    }
    if(empty($nameErr) && empty($usernameErr) && empty($PasswdErr)){
        if(registerUser($name,$username,$Passwd)){
            $name = $username =$Passwd = '';
            echo '<div class="alert alert-success" role="alert">
            registered. Go to <a href="./?page=login">Login</a>
            </div>';
           // header('Location: ./?page=login');
        }
        else{
        echo '<div class= "alert alert-success"  role="alert">
            error 
            </div>'; 
        }
    }
            
    
}
?>

<form method="post" action="./?page=register" class="col-md-8 col-lg-6 mx-auto">
<h3>Register</h3>

<div class="mb-3">
    <label class="form-label">Name</label>
    <input name="name" value="<?= $name ?>" type="text"
           class="form-control <?= $nameErr ? 'is-invalid' : '' ?>">
    <div class="invalid-feedback"><?= $nameErr ?></div>
</div>

<div class="mb-3">
    <label class="form-label">Username</label>
    <input name="username" value="<?= $username ?>" type="text"
           class="form-control <?= $usernameErr ? 'is-invalid' : '' ?>">
    <div class="invalid-feedback"><?= $usernameErr ?></div>
</div>

<div class="mb-3">
    <label class="form-label">Password</label>
    <input name="Passwd" type="password"
           class="form-control <?= $PasswdErr ? 'is-invalid' : '' ?>">
</div>

<div class="mb-3">
    <label class="form-label">Confirm Password</label>
    <input name="confirmPasswd" type="password"
           class="form-control <?= $PasswdErr ? 'is-invalid' : '' ?>">
    <div class="invalid-feedback"><?= $PasswdErr ?></div>
</div>

<button type="submit" class="btn btn-primary">Submit</button>
</form>
