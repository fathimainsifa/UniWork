<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>UniWork - Profile</title>
<style>
*{
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}
body{
    margin:0;
    background:#5d9dc9;
}
header{
    background:#fff;
    padding:10px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

/* ✅ LOGO STYLE (ADDED) */
.logo{
    display:flex;
    align-items:center;
    gap:10px;
}
.logo img{
    width:35px;
    height:35px;
    object-fit:contain;
}

header nav a{
    margin-left:20px;
    text-decoration:none;
    color:#333;
    font-weight:500;
}
.container{
    width:85%;
    margin:20px auto;
}
.card{
    background:#fff;
    border-radius:12px;
    padding:20px;
    margin-bottom:25px;
}
h2{
    margin-top:0;
    font-size:20px;
}
.personal{
    display:grid;
    grid-template-columns: 200px 1fr 1fr;
    gap:20px;
}
.avatar{
    text-align:center;
}
.avatar img{
    width:120px;
    height:120px;
    border-radius:50%;
}
.avatar button{
    margin-top:10px;
    padding:6px 12px;
    border:none;
    background:#3b7dbf;
    color:#fff;
    border-radius:20px;
    cursor:pointer;
}
.form-group{
    margin-bottom:10px;
}
label{
    font-size:13px;
    color:#555;
}
input{
    width:100%;
    padding:7px;
    border-radius:6px;
    border:1px solid #ccc;
}
.radio-group{
    display:flex;
    gap:15px;
}
.languages input{
    width:auto;
}
.professional{
    display:grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap:20px;
}
.box{
    background:#e9f1f7;
    border-radius:10px;
    padding:15px;
}
.box ul{
    padding-left:20px;
}
.tag{
    background:#3b7dbf;
    color:#fff;
    padding:4px 10px;
    border-radius:15px;
    display:inline-block;
    margin:4px;
    font-size:12px;
}
textarea{
    width:100%;
    height:100px;
    border-radius:6px;
    border:1px solid #ccc;
    padding:8px;
}
.schedule table{
    width:100%;
    border-collapse:collapse;
}
.schedule th, .schedule td{
    padding:10px;
    text-align:center;
}
.toggle{
    width:40px;
    height:20px;
    background:#ccc;
    border-radius:20px;
    position:relative;
    margin:auto;
}
.toggle::after{
    content:'';
    width:16px;
    height:16px;
    background:#fff;
    border-radius:50%;
    position:absolute;
    top:2px;
    left:2px;
}
.toggle.active{
    background:#3b7dbf;
}
.toggle.active::after{
    left:22px;
}
.save-btn{
    text-align:center;
}
.save-btn button{
    padding:10px 25px;
    background:#2f6fa3;
    color:#fff;
    border:none;
    border-radius:25px;
    font-size:15px;
    cursor:pointer;
}
</style>
</head>
<body>

<header>
    <!-- ✅ LOGO + TEXT (ADDED) -->
    <div class="logo">
        <img src="assets/uniwork logo.png" alt="UniWork Logo">
        <strong>UniWork</strong>
    </div>

    <nav>
        <a href="#">Home</a>
        <a href="#">Services</a>
        <a href="#">About Us</a>
        <a href="#">Contact Us</a>
    </nav>
</header>

<div class="container">

<div class="card">
<h2>Personal Details</h2>
<div class="personal">
    <div class="avatar">
        <img src="assets/studentprofile.png">
        <button>Upload Photo</button>
    </div>

    <div>
        <div class="form-group">
            <label>Full Name</label>
            <input value="karthik">
        </div>
        <label>Gender</label>
        <div class="radio-group">
            <label><input type="radio" checked> Male</label>
            <label><input type="radio"> Female</label>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input value="sample@gmail.com">
        </div>
        <div class="form-group">
            <label>Phone Number</label>
            <input value="0770123230">
        </div>
        <div class="form-group">
            <label>Location</label>
            <input value="Batticaloa">
        </div>
    </div>

    <div>
        <div class="form-group">
            <label>University</label>
            <input value="University of Kelaniya">
        </div>
        <div class="form-group">
            <label>Year of Study</label>
            <input value="Third year">
        </div>
        <div class="form-group">
            <label>Degree</label>
            <input value="BICT">
        </div>
        <div class="languages">
            <label>Languages Known</label><br>
            <label><input type="checkbox" checked> English</label><br>
            <label><input type="checkbox" checked> Tamil</label><br>
            <label><input type="checkbox"> Sinhala</label>
        </div>
    </div>
</div>
</div>

<div class="card">
<h2>Professional Details</h2>
<div class="professional">
    <div class="box">
        <h4>Skills</h4>
        <div class="add-area">
            <input type="text" id="skillInput" placeholder="Add skill">
            <button>Add</button>
        </div>
        <div id="skillsList">
            <div class="tag">Web Development ×</div>
            <div class="tag">Coding & Programming ×</div>
            <div class="tag">UX Design ×</div>
            <div class="tag">Project Management ×</div>
        </div>
    </div>

    <div class="box">
        <h4>Job Tags</h4>
        <div class="add-area">
            <input type="text" id="jobInput" placeholder="Add job tag">
            <button>Add</button>
        </div>
        <div id="jobList">
            <div class="tag">Event decoration ×</div>
            <div class="tag">Tutoring ×</div>
            <div class="tag">Data Entry ×</div>
        </div>
    </div>

    <div class="box">
        <h4>Experience</h4>
        <textarea placeholder="Type your experience here..."></textarea>
    </div>
</div>
</div>

<div class="card schedule">
<h2>Availability Schedule</h2>
<table>
<tr>
<th>Day</th><th>Enable</th><th>Start</th><th>End</th>
</tr>
<tr>
<td>Monday</td><td><div class="toggle active"></div></td><td>8:00 am</td><td>4:00 pm</td>
</tr>
<tr>
<td>Tuesday</td><td><div class="toggle active"></div></td><td>9:00 am</td><td>3:00 pm</td>
</tr>
<tr>
<td>Sunday</td><td><div class="toggle active"></div></td><td>10:00 am</td><td>5:00 pm</td>
</tr>
</table>
</div>

<div class="save-btn">
<button>Save changes</button>
</div>

</div>
</body>
</html>
