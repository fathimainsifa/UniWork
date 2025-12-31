<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>UniWork - Employee Profile</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}
body{
    margin:0;
    background:#5d9dc9;
}
header{
    background:#fff;
    padding:10px 30px;
    display:flex;
    align-items:center;
}
.logo{
    display:flex;
    align-items:center;
    gap:10px;
    font-size:22px;
    font-weight:600;
    color:#000; /* CHANGED TO BLACK */
}
.logo img{
    width:35px;
}
.container{
    width:85%;
    margin:25px auto;
}
.card{
    background:#fff;
    border-radius:12px;
    padding:20px;
    margin-bottom:25px;
}
.card-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
}
h2{
    margin:0;
    font-size:20px;
}
.personal-grid{
    display:grid;
    grid-template-columns:180px 1fr 1fr;
    gap:20px;
    align-items:center;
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
    margin-top:8px;
    padding:6px 14px;
    border:none;
    background:#3b7dbf;
    color:#fff;
    border-radius:20px;
    cursor:pointer;
}
.grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
}
.form-group{
    margin-bottom:15px;
}
label{
    font-size:13px;
    color:#555;
}
input, textarea, select{
    width:100%;
    padding:8px;
    border-radius:6px;
    border:1px solid #ccc;
}
textarea{
    resize:none;
    height:80px;
}
input:disabled, textarea:disabled, select:disabled{
    background:#f2f2f2;
}
.edit-btn{
    background:#3b7dbf;
    color:#fff;
    border:none;
    padding:6px 18px;
    border-radius:15px;
    cursor:pointer;
}

/* --------- ACCOUNT SETTINGS --------- */
.settings-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:15px;
}

.settings-item{
    background:#f2f6fa;
    padding:14px 18px;
    border-radius:10px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    font-size:14px;
}

.settings-item span{
    color:#333;
}

.settings-item input{
    width:auto;
    cursor:pointer;
}
</style>
</head>

<body>

<header>
    <div class="logo">
        <img src="assets/uniwork logo.png">
        <span>UniWork</span>
    </div>
</header>

<div class="container">

<!-- PERSONAL INFO -->
<div class="card">
    <div class="card-header">
        <h2>Personal Information</h2>
        <button class="edit-btn" onclick="toggleEdit(this,'personal')">Edit</button>
    </div>

    <div class="personal-grid" id="personal">
        <div class="avatar">
            <img src="assets/employee profile.png">
            <button>Change Photo</button>
        </div>

        <div class="form-group">
            <label>Full Name</label>
            <input value="Ahmed Hassan" disabled>
        </div>

        <div class="form-group">
            <label>Designation</label>
            <input value="Project Manager" disabled>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input value="ahmed@company.com" disabled>
        </div>

        <div class="form-group">
            <label>Phone</label>
            <input value="+94 77 123 4567" disabled>
        </div>
    </div>
</div>

<!-- COMPANY INFO -->
<div class="card">
    <div class="card-header">
        <h2>Company Information</h2>
        <button class="edit-btn" onclick="toggleEdit(this,'company')">Edit</button>
    </div>

    <div class="grid" id="company">
        <div class="form-group">
            <label>Company Name</label>
            <input value="Tech Solutions Pvt Ltd" disabled>
        </div>
        <div class="form-group">
            <label>Industry</label>
            <input value="Information Technology" disabled>
        </div>
        <div class="form-group">
            <label>Address</label>
            <input value="Colombo, Sri Lanka" disabled>
        </div>
        <div class="form-group">
            <label>Website</label>
            <input value="www.techsolutions.lk" disabled>
        </div>
    </div>
</div>

<!-- CONTACT DETAILS -->
<div class="card">
    <div class="card-header">
        <h2>Contact Details</h2>
        <button class="edit-btn" onclick="toggleEdit(this,'contact')">Edit</button>
    </div>

    <div class="grid" id="contact">
        <div class="form-group">
            <label>Preferred Contact</label>
            <select disabled>
                <option>Email</option>
                <option>Phone</option>
            </select>
        </div>
        <div class="form-group">
            <label>Working Hours</label>
            <input value="9.00 AM - 5.00 PM" disabled>
        </div>
        <div class="form-group">
            <label>Location</label>
            <input value="Colombo" disabled>
        </div>
        <div class="form-group">
            <label>Notes</label>
            <textarea disabled>Available on weekdays</textarea>
        </div>
    </div>
</div>

<!-- ACCOUNT SETTINGS -->
<div class="card">
    <h2>Account Settings</h2>

    <div class="settings-grid">
        <label class="settings-item">
            <span>Allow students to contact me</span>
            <input type="checkbox" checked>
        </label>

        <label class="settings-item">
            <span>Receive notifications</span>
            <input type="checkbox" checked>
        </label>

        <label class="settings-item">
            <span>Public profile</span>
            <input type="checkbox">
        </label>

        <label class="settings-item">
            <span>Hide contact info</span>
            <input type="checkbox">
        </label>
    </div>
</div>

</div>

<script>
function toggleEdit(button, sectionId){
    const section = document.getElementById(sectionId);
    const fields = section.querySelectorAll("input, textarea, select");
    const editing = button.textContent === "Edit";
    fields.forEach(f => f.disabled = !editing);
    button.textContent = editing ? "Save" : "Edit";
}
</script>

</body>
</html>
