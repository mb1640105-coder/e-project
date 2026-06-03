<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "school_system";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$message = "";

if(isset($_POST['signup'])){

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if($password != $confirm_password){

        $message = "❌ Passwords do not match!";

    }else{

        $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

        if(mysqli_num_rows($check) > 0){

            $message = "⚠️ Email already exists!";

        }else{

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users(full_name,email,password)
                    VALUES('$name','$email','$hashed_password')";

            if(mysqli_query($conn,$sql)){
                $message = "🎉 Account Created Successfully!";
            }else{
                $message = mysqli_error($conn);
            }
        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>welcome</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI',sans-serif;
}

body{
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:linear-gradient(-45deg,#0f172a,#2563eb,#7c3aed,#06b6d4);
background-size:400% 400%;
animation:bg 10s ease infinite;
overflow:hidden;
}

@keyframes bg{
0%{background-position:0% 50%;}
50%{background-position:100% 50%;}
100%{background-position:0% 50%;}
}

.form-box{
width:420px;
padding:40px;
border-radius:25px;
background:rgba(255,255,255,.12);
backdrop-filter:blur(20px);
border:1px solid rgba(255,255,255,.2);
box-shadow:0 15px 35px rgba(0,0,0,.4);
color:white;
}

h1{
text-align:center;
font-size:32px;
margin-bottom:10px;
}

p{
text-align:center;
margin-bottom:25px;
color:#ddd;
}

.input-box{
margin-bottom:18px;
position:relative;
}

.input-box input{
width:100%;
padding:15px;
border:none;
outline:none;
border-radius:12px;
background:rgba(255,255,255,.15);
color:white;
font-size:15px;
}

.input-box input::placeholder{
color:#ddd;
}

.input-box input:focus{
background:rgba(255,255,255,.25);
}

.btn{
width:100%;
padding:15px;
border:none;
border-radius:12px;
background:linear-gradient(45deg,#ff6b6b,#6c5ce7);
color:white;
font-size:16px;
font-weight:bold;
cursor:pointer;
transition:.3s;
}

.btn:hover{
transform:translateY(-3px);
box-shadow:0 10px 25px rgba(0,0,0,.4);
}

.message{
text-align:center;
margin-bottom:15px;
font-weight:bold;
}

#strength{
margin-top:8px;
font-size:14px;
font-weight:bold;
}

.toggle{
position:absolute;
right:15px;
top:15px;
cursor:pointer;
}

</style>
</head>

<body>

<div class="form-box">

<h1>✨ TrendMart</h1>
<p>Your Shopping Journey Starts Here</p>

<?php
if($message!=""){
echo "<div class='message'>$message</div>";
}
?>

<form method="POST">

<div class="input-box">
<input type="text" name="name" placeholder="👤 Full Name" required>
</div>

<div class="input-box">
<input type="email" name="email" placeholder="📧 Email Address" required>
</div>

<div class="input-box">
<input type="password" id="password" name="password" placeholder="🔒 Password" required>
<span class="toggle" onclick="togglePassword()">👁️</span>
<div id="strength"></div>
</div>

<div class="input-box">
<input type="password" name="confirm_password" placeholder="🔐 Confirm Password" required>
</div>

<button type="submit" name="signup" class="btn">
✨ Create Account
</button>

</form>

</div>

<script>

function togglePassword(){

let pass = document.getElementById("password");

if(pass.type==="password"){
pass.type="text";
}else{
pass.type="password";
}

}

document.getElementById("password").addEventListener("input",function(){

let p=this.value;
let strength=document.getElementById("strength");

if(p.length<6){
strength.innerHTML="🔴 Weak Password";
}
else if(p.length<10){
strength.innerHTML="🟡 Medium Password";
}
else{
strength.innerHTML="🟢 Strong Password";
}

});

</script>

</body>
</html>