<?php
require_once "includes/functions.php";
$action=$_GET["action"]??"login";
if($action==="logout"){$_SESSION=[];session_destroy();session_start();set_flash("You have been logged out.");redirect("index.php");}
if(logged_in())redirect("index.php");
$errors=[];$error="";$name="";$email="";
if($_SERVER["REQUEST_METHOD"]==="POST"){
verify_csrf();$action=$_POST["action"]??"login";$email=strtolower(trim($_POST["email"]??""));
if($action==="register"){
$name=trim($_POST["name"]??"");$phone=trim($_POST["phone"]??"");$pass=$_POST["password"]??"";$confirm=$_POST["confirm_password"]??"";
if(strlen($name)<2)$errors[]="Enter your full name.";
if(!filter_var($email,FILTER_VALIDATE_EMAIL))$errors[]="Enter a valid email.";
if(strlen($pass)<8)$errors[]="Password must be at least 8 characters.";
if($pass!==$confirm)$errors[]="Password confirmation does not match.";
if(!$errors){$check=mysqli_prepare($conn,"SELECT id FROM users WHERE email=?");mysqli_stmt_bind_param($check,"s",$email);mysqli_stmt_execute($check);$exists=mysqli_fetch_assoc(mysqli_stmt_get_result($check));mysqli_stmt_close($check);
if($exists)$errors[]="This email already has an account.";
else{$hash=password_hash($pass,PASSWORD_DEFAULT);$stmt=mysqli_prepare($conn,"INSERT INTO users(full_name,email,phone,password) VALUES(?,?,?,?)");mysqli_stmt_bind_param($stmt,"ssss",$name,$email,$phone,$hash);if(mysqli_stmt_execute($stmt)){mysqli_stmt_close($stmt);set_flash("Account created. Please log in.");redirect("account.php?action=login");}$errors[]="Could not create the account.";mysqli_stmt_close($stmt);}}
}else{
$pass=$_POST["password"]??"";$stmt=mysqli_prepare($conn,"SELECT id,full_name,email,password,role FROM users WHERE email=? LIMIT 1");mysqli_stmt_bind_param($stmt,"s",$email);mysqli_stmt_execute($stmt);$user=mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));mysqli_stmt_close($stmt);
if($user&&password_verify($pass,$user["password"])){session_regenerate_id(true);$_SESSION["user_id"]=(int)$user["id"];$_SESSION["user_name"]=$user["full_name"];$_SESSION["user_email"]=$user["email"];$_SESSION["user_role"]=$user["role"];set_flash("Welcome back, ".$user["full_name"].".");redirect($user["role"]==="admin"?"admin/dashboard.php":"index.php");}
$error="Email or password is incorrect.";
}
}
$isRegister=$action==="register";$pageTitle=$isRegister?"Create account":"Log in";include "includes/header.php";
?>
<section class="form-card"><h1><?= $isRegister?"Create your account":"Welcome back" ?></h1><p class="intro"><?= $isRegister?"Join SkyWay and keep your trips in one place.":"Log in to manage your bookings." ?></p>
<?php foreach($errors as $msg): ?><div class="alert alert-danger"><?= e($msg) ?></div><?php endforeach; ?><?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post" action="account.php?action=<?= $isRegister?"register":"login" ?>"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="<?= $isRegister?"register":"login" ?>">
<?php if($isRegister): ?><div class="field"><label>Full name</label><input name="name" value="<?= e($name) ?>" required></div><?php endif; ?>
<div class="field"><label>Email address</label><input type="email" name="email" value="<?= e($email) ?>" required></div>
<?php if($isRegister): ?><div class="field"><label>Phone number</label><input name="phone"></div><?php endif; ?>
<div class="field"><label>Password</label><input type="password" name="password" minlength="<?= $isRegister?8:1 ?>" required></div>
<?php if($isRegister): ?><div class="field"><label>Confirm password</label><input type="password" name="confirm_password" minlength="8" required></div><?php endif; ?>
<button class="btn btn-block" type="submit"><?= $isRegister?"Create account":"Log in" ?></button></form>
<p class="muted">
<?php if($isRegister): ?>Already registered? <a href="account.php?action=login">Log in</a><?php else: ?>New to SkyWay? <a href="account.php?action=register">Create an account</a><?php endif; ?>
</p></section><?php include "includes/footer.php"; ?>