<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>UniWork - Role Based Login</title>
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
    color:#000; /* BLACK TEXT */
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
    background-image: url("assets/loginbackground image.png");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}

/* RIGHT SIDE */
.right{
    flex:1;
    background:#bfe3ff;
    display:flex;
    justify-content:center;
    align-items:center;
}

/* ---------- LOGIN CARD ---------- */
.login-card{
    width:380px;
    padding:30px;
    text-align:center;
}

.login-card h2{
    margin-bottom:25px;
    font-size:28px;
    text-decoration:underline;
}

/* ROLE SELECT */
.role-select{
    display:flex;
    justify-content:space-around;
    margin-bottom:25px;
}

.role-box{
    background:#fff;
    padding:10px 20px;
    border-radius:20px;
    cursor:pointer;
    display:flex;
    align-items:center;
    gap:8px;
    font-weight:500;
}

.role-box input{
    margin:0;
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
    padding:10px 35px;
    border-radius:8px;
    font-size:16px;
    cursor:pointer;
}

/* SIGNUP TEXT */
.signup-text{
    margin-top:25px;
    color:#184f73;
}

.signup-text a{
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
        <div class="login-card">

            <h2>Login</h2>

            <!-- ROLE SELECTION -->
            <div class="role-select">
                <label class="role-box">
                    <input type="radio" name="role" checked>
                    Student
                </label>

                <label class="role-box">
                    <input type="radio" name="role">
                    Employee
                </label>
            </div>

            <!-- EMAIL -->
            <div class="input-group">
                <img src="https://img.icons8.com/ios-filled/50/new-post.png">
                <input type="email" placeholder="Email">
            </div>

            <!-- PASSWORD -->
            <div class="input-group">
                <img src="https://img.icons8.com/ios-filled/50/lock-2.png">
                <input type="password" placeholder="Password">
            </div>

            <button>Login</button>

            <div class="signup-text">
                Don’t have an account ?
                <a href="#">Sign Up</a>
            </div>

        </div>
    </div>

</div>

</body>
</html>
