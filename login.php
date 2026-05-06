<?php
session_start();
require 'common/db.php';

$error = '';

if(isset($_POST['login'])){
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username=?");
    $stmt->execute([$_POST['username']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if($user && password_verify($_POST['password'], $user['password'])){
        $_SESSION['user'] = $user['username'];
        $_SESSION['fullname'] = $user['fullname'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
body{
  margin:0;
  font-family:Inter,Arial;
  background:linear-gradient(135deg,#020617,#0f172a);
  display:flex;
  align-items:center;
  justify-content:center;
  height:100vh;
  color:#fff;
}

/* Card */
.login-card{
  background:#1e293b;
  padding:35px 30px;
  border-radius:14px;
  width:340px;
  box-shadow:0 15px 40px rgba(0,0,0,0.6);
}

/* Title */
.login-card h2{
  text-align:center;
  margin:0;
  margin-bottom:5px;
}

.login-card p{
  text-align:center;
  color:#94a3b8;
  font-size:13px;
  margin-bottom:25px;
}

/* Input group */
.input-group{
  margin-bottom:18px;
}

.input-group label{
  display:block;
  font-size:12px;
  color:#94a3b8;
  margin-bottom:6px;
}

/* Input */
.input-group input{
  width:100%;
  padding:10px 12px;
  border-radius:8px;
  border:1px solid #334155;
  background:#020617;
  color:#fff;
  font-size:14px;
  outline:none;
  transition:0.2s;
}

/* Focus effect */
.input-group input:focus{
  border-color:#22c55e;
  box-shadow:0 0 0 2px rgba(34,197,94,0.2);
}

/* Button */
button{
  width:100%;
  padding:11px;
  background:#22c55e;
  border:none;
  border-radius:8px;
  color:#fff;
  font-weight:600;
  font-size:14px;
  cursor:pointer;
  transition:0.2s;
  margin-top:10px;
}

button:hover{
  background:#16a34a;
}

/* Error */
.error{
  background:#dc2626;
  padding:10px;
  border-radius:6px;
  margin-bottom:15px;
  font-size:13px;
  text-align:center;
}

/* Logo */
.logo{
  text-align:center;
  margin-bottom:15px;
}

.logo-icon{
  font-size:22px;
}

.logo-text{
  font-size:14px;
  color:#cbd5f5;
  margin-top:5px;
}

/* Titles */
.title{
  text-align:center;
  margin:10px 0 5px;
}

.subtitle{
  text-align:center;
  color:#94a3b8;
  font-size:13px;
  margin-bottom:25px;
}

/* Input */
.input-group{
  margin-bottom:18px;
}

.input-group label{
  display:block;
  font-size:12px;
  color:#94a3b8;
  margin-bottom:6px;
}

.input-group input{
  width:92%;
  padding:10px 12px;
  border-radius:8px;
  border:1px solid #334155;
  background:#020617;
  color:#fff;
}

/* Password */
.password-wrapper{
  position:relative;
}

.password-wrapper input{
  padding-right:14px;
}

.toggle {
    position: absolute;
    right: 0px;
    top: 25%;
    transform: translateY(-50%);
    background: none;
    border: none;
    cursor: pointer;
    color: #94a3b8;
}


/* Button */
.btn-login{
  width:100%;
  padding:11px;
  background:#22c55e;
  border:none;
  border-radius:8px;
  color:#fff;
  font-weight:600;
  margin-top:10px;
  cursor:pointer;
}

.btn-reveal{
  width:14%;
  padding:7px;
  border:none;
  border-radius:8px;
  color:#000;
  font-weight:600;
  margin-top:10px;
  cursor:pointer;
}

.btn-login:hover{
  background:#16a34a;
}
  
.card{
    box-shadow:0 10px 30px rgba(0,0,0,0.5);
  }

.toggle{
  color:#cbd5f5;
}

.subtitle{
  color:#cbd5f5;
  opacity:0.9;
}

.card{
  background:#1e293b;
  border:1px solid #334155; /* subtle separation */
}

input:focus{
  border-color:#22c55e;
  box-shadow:0 0 0 2px rgba(34,197,94,0.25);
  outline:none;
}

input{
  background:#020617;
  border:1px solid #475569; /* brighter border */
  color:#fff;
}

input::placeholder{
  color:#64748b;
}

label{
  color:#cbd5f5;  /* brighter */
  font-weight:500;
}  
  
</style>

</head>

<body>

<div class="login-card fade-in">

  <!-- Logo -->
  <div class="logo">
    <div class="logo-icon"><img src="asset/evoto_logo_white.png" width="50%" /></div>
    <div class="logo-text">Evoto Inventory</div>
  </div>

  <h2 class="title">Welcome Back</h2>
  <p class="subtitle">Login to your account</p>

  <?php if($error): ?>
    <div class="error"><?= $error ?></div>
  <?php endif; ?>

  <form method="POST">

    <div class="input-group">
      <label>Username</label>
      <input type="text" name="username" required>
    </div>

    <div class="input-group">
      <label>Password</label>

      <div class="password-wrapper">
        <input type="password" name="password" id="password" required>
        <button type="button" class="toggle btn-reveal" onclick="togglePassword()">👁</button>
      </div>
    </div>

    <button name="login" class="btn-login">Login</button>

  </form>

</div>

<script>
function togglePassword(){
  const input = document.getElementById('password');
  input.type = input.type === "password" ? "text" : "password";
}

</script>
</body>
</html>