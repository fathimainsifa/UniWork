<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>UniWork - Sign Up</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body{
    margin:0;
    height:100vh;
}

/* ---------- TOP BAR ---------- */
.top-bar{
    background:#fff;
    padding:15px 30px;
    display:flex;
    align-items:center;
}

.top-bar img{
    width:38px;
    margin-right:10px;
}

.top-bar span{
    font-size:26px;
    font-weight:600;
    color:#000; /* CHANGED TO BLACK */
}

.blue-strip{
    height:40px;
    background:#5fa2cf;
}

/* ---------- SPLIT SCREEN ---------- */
.main{
    display:flex;
    height:calc(100vh - 95px);
}

/* LEFT SIDE */
.left{
    flex:1;
    background-image: url("assets/signupbackground.png");
    background-position: center;
    background-repeat: no-repeat;
    background-size: cover;
}

/* RIGHT SIDE */
.right{
    flex:1;
    background:#bfe3ff;
    display:flex;
    justify-content:center;
    align-items:center;
}

/* ---------- SIGNUP CARD ---------- */
.signup-card{
    width:380px;
    background:#bfe3ff;
    padding:30px;
    text-align:center;
}

.signup-card h2{
    margin-bottom:30px;
    font-size:28px;
    color:#222;
    text-decoration:underline;
}

/* INPUT GROUP */
.input-group{
    background:#fff;
    border-radius:30px;
    padding:10px 15px;
    display:flex;
    align-items:center;
    margin-bottom:25px;
}

.input-group img{
    width:22px;
    margin-right:10px;
}

.input-group input{
    border:none;
    outline:none;
    width:100%;
    font-size:15px;
}

/* BUTTON */
button{
    background:#184f73;
    color:#fff;
    border:none;
    padding:10px 25px;
    border-radius:8px;
    font-size:16px;
    cursor:pointer;
}

/* LOGIN TEXT */
.login-text{
    margin-top:30px;
    color:#184f73;
}

.login-text a{
    color:#184f73;
    text-decoration:none;
    font-weight:600;
}
</style>
</head>

<body>

<!-- TOP BAR -->
<div class="top-bar">
    <img src="assets/uniwork logo.png" alt="UniWork Logo">
    <span>UniWork</span>
</div>
<div class="blue-strip"></div>

<div class="main">

    <!-- LEFT -->
    <div class="left"></div>

    <!-- RIGHT -->
    <div class="right">
        <div class="signup-card">

            <h2>Create Account</h2>

            <div class="input-group">
                <img src="https://img.icons8.com/ios-filled/50/user.png">
                <input type="text" placeholder="Username">
            </div>

            <div class="input-group">
                <img src="https://img.icons8.com/ios-filled/50/new-post.png">
                <input type="email" placeholder="Email">
            </div>

            <div class="input-group">
                <img src="https://img.icons8.com/ios-filled/50/lock-2.png">
                <input type="password" placeholder="Password">
            </div>

            <div class="input-group">
                <img src="https://img.icons8.com/ios-filled/50/id-verified.png">
                <input type="text" placeholder="ID No">
            </div>

            <div class="input-group">
                <img src="https://img.icons8.com/ios-filled/50/marker.png">
                <input type="text" placeholder="Address">
            </div>

            <button>Sign Up</button>

            <div class="login-text">
                Already have an account ?
                <a href="#">Login</a>
            </div>

        </div>
    </div>

</div>

</body>
</html>
