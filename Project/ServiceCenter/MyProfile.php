<?php

include("../Assets/Connection/Connection.php");   
include('Head.php'); 
session_start();    	 	 
$selQry="select *from tbl_servicecenter  u inner join tbl_place p on u.place_id = p.place_id inner join tbl_district d on p.district_id = d.district_id where center_id='".$_SESSION['cid']."'"; 
$row=$conn->query($selQry); 
$data=$row->fetch_assoc(); 
?>

<!-- Custom Profile Card Styles -->
<style>
.profile-container {
    padding: 50px 0;
    background: linear-gradient(135deg, #121212 0%, #1f1f1f 100%);
    min-height: calc(100vh - 200px);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #e0e0e0;
}

.profile-card {
    background: #1e1e1e;
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.6);
    max-width: 600px;
    margin: 0 auto;
    overflow: hidden;
    transition: all 0.3s ease;
    color: #ddd;
}

.profile-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 30px 60px rgba(0,0,0,0.8);
}

.profile-header {
    background: linear-gradient(135deg, #0e3a57 0%, #154769 100%);
    padding: 40px 30px;
    text-align: center;
    position: relative;
    overflow: hidden;
    color: #fff;
}

.profile-header::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.05) 1px, transparent 1px);
    background-size: 20px 20px;
    animation: float 20s infinite linear;
    z-index: 1;
}

@keyframes float {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.profile-title {
    position: relative;
    font-size: 32px;
    font-weight: 700;
    z-index: 2;
    text-shadow: 0 2px 6px rgba(0,0,0,0.7);
    margin: 0;
}

.profile-body {
    padding: 40px 30px;
}

.profile-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    color: #ddd;
}

.profile-table td {
    padding: 15px 20px;
    border-bottom: 1px solid #333;
    vertical-align: middle;
    position: relative;
}

.profile-table tr:hover {
    background: rgba(20,40,60,0.3);
}

.profile-table td:first-child {
    font-weight: 600;
    color: #0e3a57;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-size: 12px;
    width: 35%;
    position: relative;
}

.profile-table td:first-child::after {
    content: '';
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    width: 3px;
    height: 20px;
    background: linear-gradient(135deg, #0e3a57, #154769);
    border-radius: 2px;
}

.profile-table td:last-child {
    font-size: 16px;
    color: #ccc;
    font-weight: 500;
}

.profile-actions {
    background: #121212;
    padding: 20px;
    text-align: center;
    border-radius: 0 0 20px 20px;
}

.profile-actions a {
    display: inline-block;
    padding: 12px 25px;
    margin: 0 10px;
    border-radius: 25px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    color: #0e3a57;
    border: 2px solid #0e3a57;
}

.profile-actions a:first-child {
    background: linear-gradient(135deg, #0e3a57, #154769);
    color: #fff;
    border: 2px solid transparent;
}

.profile-actions a:first-child:hover {
    background: linear-gradient(135deg, #154769, #0e3a57);
    box-shadow: 0 10px 25px rgba(14,58,87,0.7);
    color: #fff;
    transform: translateY(-2px);
}

.profile-actions a:last-child:hover {
    background: #0e3a57;
    color: #fff;
    box-shadow: 0 10px 25px rgba(14,58,87,0.5);
    transform: translateY(-2px);
}

.profile-actions a::before {
    font-family: "Font Awesome 5 Free";
    font-weight: 900;
    margin-right: 8px;
    color: inherit;
}

.profile-actions a:first-child::before {
    content: "\f044"; /* edit icon */
}

.profile-actions a:last-child::before {
    content: "\f084"; /* key icon */
}

.separator {
    display: inline-block;
    margin: 0 5px;
    color: #444;
}

/* Responsive */
@media (max-width: 768px) {
    .profile-container {
        padding: 20px 15px;
    }
    .profile-card {
        margin: 20px;
        border-radius: 15px;
    }
    .profile-header {
        padding: 30px 20px;
    }
    .profile-body {
        padding: 30px 20px;
    }
    .profile-title {
        font-size: 24px;
    }
    .profile-table td {
        padding: 12px 15px;
        font-size: 14px;
    }
    .profile-table td:first-child {
        width: 35%;
        font-size: 11px;
    }
    .profile-actions a {
        display: block;
        margin: 10px auto;
        width: 80%;
    }
    .separator {
        display: none;
    }
}

/* Image fade-in */
.profile-image img {
    opacity: 0;
    animation: fadeIn 1s ease-in-out 0.5s forwards;
}

@keyframes fadeIn {
    to { opacity: 1; }
}
</style>


<body>
    <div class="profile-container " style="margin-top: 80px;">
        <div class="container">
            <div class="profile-card">
                <!-- Profile Header -->
                <div class="profile-header">
                   
                    <h1 class="profile-title">My Profile</h1>
                </div>

                <!-- Profile Body -->
                <div class="profile-body">
                    <form id="form1" name="form1" method="post" action="">
                        <table class="profile-table">
                            <tr class="fade-in">
                                <td>Name</td>
                                <td><?php echo $data['center_name'] ?></td>
                            </tr>
                            <tr class="fade-in">
                                <td>Email</td>
                                <td><?php echo $data['center_email'] ?></td>
                            </tr>
                           
                            <tr class="fade-in">
                                <td>District</td>
                                <td><?php echo $data['district_name']?></td>
                            </tr>
                            <tr class="fade-in">
                                <td>Place</td>
                                <td><?php echo $data['place_name']?></td>
                            </tr>
                        </table>
                    </form>
                </div>

                <!-- Action Buttons -->
                <div class="profile-actions">
                    <a href="EditProfile.php">Edit Profile</a>
                    <span class="separator">|</span>
                    <a href="ChangePassword.php">Change Password</a>
                </div>
            </div>
        </div>
    </div>

<?php include('Foot.php');?>