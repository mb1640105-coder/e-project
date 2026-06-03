<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Modern Professional Login</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    overflow:hidden;
    background:#0f172a;
    position:relative;
}

/* Animated Gradient Background */
body::before{
    content:"";
    position:absolute;
    width:200%;
    height:200%;
    background:
    radial-gradient(circle at top left,#3b82f6,transparent 30%),
    radial-gradient(circle at bottom right,#9333ea,transparent 30%),
    radial-gradient(circle at center,#06b6d4,transparent 25%);
    animation:bgMove 15s linear infinite;
}

@keyframes bgMove{
    0%{
        transform:rotate(0deg);
    }
    100%{
        transform:rotate(360deg);
    }
}

/* Glassmorphism Login Card */
.login-box{
    position:relative;
    width:400px;
    padding:45px;
    border-radius:25px;
    background:rgba(255,255,255,0.08);
    border:1px solid rgba(255,255,255,0.15);
    backdrop-filter:blur(18px);
    box-shadow:
    0 8px 32px rgba(0,0,0,0.4),
    inset 0 0 20px rgba(255,255,255,0.05);
    color:white;
    z-index:10;
    animation:fadeIn 1s ease;
}

@keyframes fadeIn{
    from{
        opacity:0;
        transform:translateY(40px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

.login-box h1{
    text-align:center;
    font-size:38px;
    margin-bottom:10px;
    font-weight:700;
}

.login-box p{
    text-align:center;
    color:#cbd5e1;
    margin-bottom:35px;
    font-size:14px;
}

/* Input Fields */
.input-box{
    position:relative;
    margin-bottom:25px;
}

.input-box input{
    width:100%;
    padding:16px 18px;
    border:none;
    outline:none;
    border-radius:14px;
    background:rgba(255,255,255,0.07);
    color:white;
    font-size:15px;
    transition:0.4s;
    border:1px solid transparent;
}

.input-box input:focus{
    border:1px solid #38bdf8;
    box-shadow:0 0 15px rgba(56,189,248,0.4);
    background:rgba(255,255,255,0.12);
}

.input-box label{
    position:absolute;
    top:-10px;
    left:15px;
    background:#0f172a;
    padding:0 8px;
    font-size:13px;
    color:#38bdf8;
}

/* Remember & Forgot */
.options{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
    font-size:14px;
}

.options a{
    color:#38bdf8;
    text-decoration:none;
}

.options a:hover{
    text-decoration:underline;
}

/* Button */
.login-btn{
    width:100%;
    padding:15px;
    border:none;
    border-radius:14px;
    background:linear-gradient(135deg,#3b82f6,#9333ea);
    color:white;
    font-size:17px;
    font-weight:600;
    cursor:pointer;
    transition:0.4s;
    position:relative;
    overflow:hidden;
}

.login-btn::before{
    content:"";
    position:absolute;
    top:0;
    left:-100%;
    width:100%;
    height:100%;
    background:rgba(255,255,255,0.2);
    transition:0.5s;
}

.login-btn:hover::before{
    left:100%;
}

.login-btn:hover{
    transform:translateY(-3px);
    box-shadow:0 10px 25px rgba(59,130,246,0.4);
}

/* Divider */
.divider{
    display:flex;
    align-items:center;
    margin:28px 0;
    color:#cbd5e1;
    font-size:13px;
}

.divider::before,
.divider::after{
    content:"";
    flex:1;
    height:1px;
    background:rgba(255,255,255,0.2);
}

.divider span{
    margin:0 12px;
}

/* Social Buttons */
.social-login{
    display:flex;
    gap:15px;
}

.social-login button{
    flex:1;
    padding:13px;
    border:none;
    border-radius:12px;
    background:rgba(255,255,255,0.08);
    color:white;
    cursor:pointer;
    transition:0.3s;
    font-size:14px;
}

.social-login button:hover{
    background:rgba(255,255,255,0.15);
    transform:translateY(-2px);
}

/* Register */
.register{
    text-align:center;
    margin-top:25px;
    font-size:14px;
    color:#cbd5e1;
}

.register a{
    color:#38bdf8;
    text-decoration:none;
    font-weight:600;
}

.register a:hover{
    text-decoration:underline;
}

/* Floating Shapes */
.shape{
    position:absolute;
    border-radius:50%;
    background:rgba(255,255,255,0.08);
    animation:float 6s infinite ease-in-out;
}

.shape1{
    width:120px;
    height:120px;
    top:10%;
    left:12%;
}

.shape2{
    width:180px;
    height:180px;
    bottom:8%;
    right:10%;
    animation-duration:8s;
}

@keyframes float{
    0%,100%{
        transform:translateY(0);
    }
    50%{
        transform:translateY(-20px);
    }
}

</style>
</head>

<body>

<div class="shape shape1"></div>
<div class="shape shape2"></div>

<div class="login-box">

    <h1>Welcome</h1>
    <p>Sign in to continue your journey</p>

    <form>

        <div class="input-box">
            <label>Email</label>
            <input type="email" placeholder="Enter your email" required>
        </div>

        <div class="input-box">
            <label>Password</label>
            <input type="password" placeholder="Enter your password" required>
        </div>

        <div class="options">
            <label>
                <input type="checkbox">
                Remember Me
            </label>

            <a href="#">Forgot Password?</a>
        </div>

        <button type="submit" class="login-btn">
            Login Now
        </button>

        <div class="divider">
            <span>OR CONTINUE WITH</span>
        </div>

        <div class="social-login">
            <button>Google</button>
            <button>Facebook</button>
        </div>

        <div class="register">
            Don't have an account?
            <a href="#">Create Account</a>
        </div>

    </form>

</div>

</body>
</html>