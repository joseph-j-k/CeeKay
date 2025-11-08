<?php

include("../Assets/Connection/Connection.php"); 
include('Head.php');   
session_start();    	 	 
$selQry="select *from tbl_seller  u inner join tbl_place p on u.place_id = p.place_id inner join tbl_district d on p.district_id = d.district_id where seller_id='".$_SESSION['sid']."'"; 
$row=$conn->query($selQry); 
$data=$row->fetch_assoc(); 
?>

<!-- Custom Profile Card Styles -->
<style>
/* Profile Card Container */
.profile-container {
    padding: 50px 20px;
    background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
    min-height: 100vh;
}

/* Main Profile Card */
.profile-card {
    background: #2a2a2a;
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.4);
    overflow: hidden;
    max-width: 600px;
    margin: 0 auto;
    transform: translateY(0);
    transition: all 0.3s ease;
}

.profile-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 30px 60px rgba(0,0,0,0.6);
}

/* Profile Header */
.profile-header {
    background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
    padding: 40px 30px;
    text-align: center;
    position: relative;
    overflow: hidden;
    border-bottom: 2px solid #404040;
}

.profile-header::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.03) 1px, transparent 1px);
    background-size: 20px 20px;
    animation: float 20s infinite linear;
}

@keyframes float {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Profile Image */
.profile-image {
    position: relative;
    z-index: 2;
    margin-bottom: 20px;
}

.profile-image img {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    border: 4px solid rgba(255,255,255,0.1);
    object-fit: cover;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(0,0,0,0.4);
}

.profile-image:hover img {
    transform: scale(1.05);
    border-color: rgba(255,255,255,0.2);
}

/* Profile Title */
.profile-title {
    color: #ffffff;
    font-size: 32px;
    font-weight: 700;
    margin: 0;
    position: relative;
    z-index: 2;
    text-shadow: 0 2px 4px rgba(0,0,0,0.5);
    text-transform: uppercase;
    letter-spacing: 2px;
}

/* Profile Body */
.profile-body {
    padding: 40px 30px;
    background: #1a1a1a;
}

/* Custom Table Styling */
.profile-table {
    width: 100%;
    border: none;
    border-collapse: separate;
    border-spacing: 0 12px;
}

.profile-table td {
    padding: 15px 20px;
    border: none;
    vertical-align: middle;
    position: relative;
    background: #2a2a2a;
}

.profile-table tr {
    border-radius: 8px;
    overflow: hidden;
}

.profile-table tr:hover td {
    background: #252525;
    transition: background 0.3s ease;
}

/* Label Column */
.profile-table td:first-child {
    font-weight: 600;
    color: #ffffff;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-size: 12px;
    width: 30%;
    position: relative;
    border-radius: 8px 0 0 8px;
}

.profile-table td:first-child::after {
    content: '';
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    width: 3px;
    height: 20px;
    background: linear-gradient(135deg, #4a4a4a, #5a5a5a);
    border-radius: 2px;
}

/* Value Column */
.profile-table td:last-child {
    font-size: 16px;
    color: #e0e0e0;
    font-weight: 500;
    border-radius: 0 8px 8px 0;
}

/* Action Buttons Row */
.profile-actions {
    background: #2a2a2a;
    padding: 30px 20px;
    text-align: center;
    border-radius: 0 0 20px 20px;
    border-top: 1px solid #404040;
}

.profile-actions a {
    display: inline-block;
    padding: 14px 30px;
    margin: 0 10px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-size: 14px;
}

/* Edit Profile Button */
.profile-actions a:first-child {
    background: linear-gradient(135deg, #4a4a4a 0%, #2d2d2d 100%);
    color: #ffffff;
    border: 1px solid #555555;
}

.profile-actions a:first-child:hover {
    background: linear-gradient(135deg, #5a5a5a 0%, #3d3d3d 100%);
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(255, 255, 255, 0.1);
    color: #ffffff;
}

/* Change Password Button */
.profile-actions a:last-child {
    background: transparent;
    color: #ffffff;
    border: 1px solid #555555;
}

.profile-actions a:last-child:hover {
    background: #3a3a3a;
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(255, 255, 255, 0.1);
}

/* Separator */
.separator {
    display: inline-block;
    margin: 0 5px;
    color: #666666;
}

/* Animation Classes */
.fade-in {
    opacity: 0;
    transform: translateY(20px);
    animation: fadeInUp 0.6s ease forwards;
}

.fade-in:nth-child(1) { animation-delay: 0.1s; }
.fade-in:nth-child(2) { animation-delay: 0.2s; }
.fade-in:nth-child(3) { animation-delay: 0.3s; }
.fade-in:nth-child(4) { animation-delay: 0.4s; }
.fade-in:nth-child(5) { animation-delay: 0.5s; }
.fade-in:nth-child(6) { animation-delay: 0.6s; }

@keyframes fadeInUp {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Responsive Design */
@media (max-width: 768px) {
    .profile-container {
        padding: 20px;
    }
    
    .profile-card {
        margin: 20px 0;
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

/* Loading Animation for Image */
.profile-image img {
    opacity: 0;
    animation: fadeIn 1s ease-in-out 0.5s forwards;
}

@keyframes fadeIn {
    to {
        opacity: 1;
    }
}
</style>

<body>
    <div class="profile-container" style="margin-top: 80px;">
        <div class="container">
            <div class="profile-card">
                <!-- Profile Header -->
                <div class="profile-header">
                    <div class="profile-image">
                        <img src="../Assets/Files/Seller/Photo/<?php echo $data['seller_photo']?>" alt="Profile Picture">
                    </div>
                    <h1 class="profile-title">My Profile</h1>
                </div>

                <!-- Profile Body -->
                <div class="profile-body">
                    <form id="form1" name="form1" method="post" action="">
                        <table class="profile-table">
                            <tr class="fade-in">
                                <td>Name</td>
                                <td><?php echo $data['seller_name'] ?></td>
                            </tr>
                            <tr class="fade-in">
                                <td>Email</td>
                                <td><?php echo $data['seller_email'] ?></td>
                            </tr>
                            <tr class="fade-in">
                                <td>Contact</td>
                                <td><?php echo $data['seller_contact'] ?></td>
                            </tr>
                            <tr class="fade-in">
                                <td>Address</td>
                                <td><?php echo $data['seller_address'] ?></td>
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