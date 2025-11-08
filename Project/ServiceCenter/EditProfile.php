<?php 
include("../Assets/Connection/Connection.php");
include('Head.php');
session_start();

if(isset($_POST['btn_update'])) {
    $name = $_POST['txt_name'];
    $email = $_POST['txt_email'];
    $UpdateQuery = "UPDATE tbl_servicecenter SET 
        center_name='$name',
        center_email='$email'
        WHERE center_id='".$_SESSION['cid']."'";

    if($conn->query($UpdateQuery)) {
        echo "<script>alert('Updated'); window.location='MyProfile.php';</script>";
    }
}

$selQry = "SELECT * FROM tbl_servicecenter WHERE center_id='".$_SESSION['cid']."'";
$row = $conn->query($selQry);
$data = $row->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <title>Edit Profile</title>
    <style>
    .edit-center-profile-page {
        background: linear-gradient(135deg,#1a1a1a,#2d2d2d);
        min-height: 100vh;
        padding: 40px 20px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .edit-center-profile-container {
        max-width: 600px;
        width: 100%;
        margin: 0 auto;
        background: #2a2a2a;
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        padding: 40px;
        animation: fadeInUp 0.5s ease-out;
    }
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .edit-center-profile-container h1 {
        color: #fff;
        font-size: 32px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 2px;
        text-align: center;
        margin-bottom: 30px;
        border-bottom: 2px solid #404040;
        padding-bottom: 10px;
    }
    .edit-center-profile-container table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 15px;
    }
    .edit-center-profile-container td {
        color: #e0e0e0;
        font-size: 14px;
        font-weight: 500;
        padding: 8px;
    }
    .edit-center-profile-container td:first-child {
        width: 35%;
        text-align: right;
        color: #fff;
        text-transform: uppercase;
        letter-spacing: .5px;
        font-size: 12px;
        padding-right: 20px;
    }
    .edit-center-profile-container input[type="text"],
    .edit-center-profile-container input[type="email"] {
        width: 100%;
        padding: 12px 15px;
        background: #1a1a1a;
        border: 1px solid #404040;
        border-radius: 6px;
        color: #fff;
        font-size: 14px;
        transition: all 0.3s ease;
        box-sizing: border-box;
    }
    .edit-center-profile-container input[type="text"]:focus,
    .edit-center-profile-container input[type="email"]:focus {
        outline: none;
        border-color: #666666;
        background: #222222;
        box-shadow: 0 0 0 3px rgba(255,255,255,0.1);
    }
    .edit-center-profile-container input[type="submit"] {
        background: linear-gradient(135deg,#4a4a4a,#2d2d2d);
        color: #fff;
        border: 1px solid #555555;
        padding: 14px 40px;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 16px;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-top: 10px;
    }
    .edit-center-profile-container input[type="submit"]:hover {
        background: linear-gradient(135deg,#5a5a5a,#3d3d3d);
        box-shadow: 0 4px 15px rgba(255,255,255,0.1);
        transform: translateY(-2px);
    }
    @media (max-width: 768px) {
        .edit-center-profile-page {
            padding: 20px 5px;
        }
        .edit-center-profile-container {
            padding: 30px 15px;
            border-radius: 15px;
        }
        .edit-center-profile-container h1 {
            font-size: 24px;
            padding-bottom: 8px;
        }
        .edit-center-profile-container td:first-child {
            text-align: left;
            display: block;
            width: 100%;
            padding-right: 0;
            padding-bottom: 8px;
        }
        .edit-center-profile-container td:last-child {
            width: 100%;
            display: block;
            padding-left: 0;
        }
        .edit-center-profile-container input[type="submit"] {
            width: 100%;
        }
    }
    </style>
</head>
<body>
<div class="edit-center-profile-page">
    <div class="edit-center-profile-container">
        <form id="form1" name="form1" method="post" action="">
            <h1>Edit Profile</h1>
            <table>
                <tr>
                    <td>Name</td>
                    <td>
                        <input type="text" name="txt_name" id="txt_name" required placeholder="Enter Name" value="<?php echo $data['center_name']?>"/>
                    </td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td>
                        <input type="email" name="txt_email" id="txt_email" required placeholder="Enter Email" value="<?php echo $data['center_email']?>"/>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" align="center">
                        <input type="submit" name="btn_update" id="btn_update" value="Update" />
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>
<?php include('Foot.php');?>

