<?php 
include("../Assets/Connection/Connection.php");
include('Head.php');
session_start();

$selQry = "SELECT * FROM tbl_seller WHERE seller_id='".$_SESSION['sid']."'";
$row = $conn->query($selQry);
$data = $row->fetch_assoc();
$password = $data["seller_password"];

if(isset($_POST["btn_password"])) {
    $oldpassword = $_POST["txt_oldpassword"];
    $newpassword = $_POST["txt_newpassword"];
    $retypepassword = $_POST["txt_retypepassword"];

    if($password == $oldpassword) {
        if($newpassword == $retypepassword) {
            $upQry = "UPDATE tbl_seller SET seller_password='$newpassword' WHERE seller_id='".$_SESSION['sid']."'";
            if($conn->query($upQry)) {
                echo "<script>alert('Password Updated'); window.location='ChangePassword.php';</script>";
            }
        } else {
            echo "<script>alert('New Password and Re-Type Password do not match');</script>";
        }
    } else {
        echo "<script>alert('Old Password is incorrect');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <title>Seller Change Password</title>
    <style>
    .change-password-page {
        background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
        min-height: 100vh;
        padding: 40px 20px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .change-password-page #form1 {
        max-width: 600px;
        margin: 0 auto;
        background: #2a2a2a;
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        overflow: hidden;
    }
    .change-password-page h1 {
        background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
        color: #ffffff;
        padding: 30px 20px;
        margin: 0;
        text-align: center;
        font-size: 32px;
        font-weight: 600;
        letter-spacing: 2px;
        text-transform: uppercase;
        border-bottom: 2px solid #404040;
    }
    .change-password-page table {
        width: 100%;
        padding: 40px;
        border-collapse: separate;
        border-spacing: 0 15px;
    }
    .change-password-page td {
        padding: 8px;
        vertical-align: middle;
        color: #e0e0e0;
        font-size: 14px;
        font-weight: 500;
    }
    .change-password-page td:first-child {
        width: 30%;
        text-align: right;
        padding-right: 20px;
        font-weight: 600;
        color: #ffffff;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-size: 12px;
    }
    .change-password-page input[type="text"],
    .change-password-page input[type="password"] {
        width: 100%;
        padding: 12px 15px;
        background: #1a1a1a;
        border: 1px solid #404040;
        border-radius: 6px;
        color: #ffffff;
        font-size: 14px;
        transition: all 0.3s ease;
        box-sizing: border-box;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .change-password-page input[type="text"]:focus,
    .change-password-page input[type="password"]:focus {
        outline: none;
        border-color: #666666;
        background: #222222;
        box-shadow: 0 0 0 3px rgba(255,255,255,0.1);
    }
    .change-password-page input[type="text"]::placeholder,
    .change-password-page input[type="password"]::placeholder {
        color: #888888;
    }
    .change-password-page input[type="submit"],
    .change-password-page input[type="reset"] {
        background: linear-gradient(135deg, #4a4a4a 0%, #2d2d2d 100%);
        color: #ffffff;
        border: 1px solid #555555;
        padding: 14px 40px;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 16px;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin: 5px;
    }
    .change-password-page input[type="submit"]:hover,
    .change-password-page input[type="reset"]:hover {
        background: linear-gradient(135deg, #5a5a5a 0%, #3d3d3d 100%);
        box-shadow: 0 4px 15px rgba(255,255,255,0.1);
        transform: translateY(-2px);
    }
    @media (max-width: 768px) {
        .change-password-page {
            padding: 20px 10px;
        }
        .change-password-page #form1 {
            margin: 0 10px;
            border-radius: 15px;
        }
        .change-password-page h1 {
            font-size: 24px;
            padding: 25px 15px;
        }
        .change-password-page table {
            padding: 30px 20px;
        }
        .change-password-page td:first-child {
            width: 100%;
            display: block;
            text-align: left;
            padding-right: 0;
            padding-bottom: 8px;
        }
        .change-password-page td:last-child {
            width: 100%;
            display: block;
            padding-left: 0;
        }
        .change-password-page input[type="submit"],
        .change-password-page input[type="reset"] {
            width: 100%;
        }
    }
    .change-password-page #form1 {
        animation: slideIn 0.5s ease-out;
    }
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    </style>
</head>
<body>
<div class="change-password-page">
    <br><br>
    <form id="form1" name="form1" method="post" action="">
        <h1>Change Password</h1>
        <table>
            <tr>
                <td>Old Password</td>
                <td>
                    <input type="password" name="txt_oldpassword" id="txt_oldpassword" required placeholder="Enter Old Password" />
                </td>
            </tr>
            <tr>
                <td>New Password</td>
                <td>
                    <input type="password" name="txt_newpassword" id="txt_newpassword" required placeholder="Enter New Password" />
                </td>
            </tr>
            <tr>
                <td>Re-Type Password</td>
                <td>
                    <input type="password" name="txt_retypepassword" id="txt_retypepassword" required placeholder="Re-enter New Password" />
                </td>
            </tr>
            <tr>
                <td colspan="2" align="center">
                    <input type="submit" name="btn_password" id="btn_password" value="Change Password" />
                    <input type="reset" name="btn_cancel" id="btn_cancel" value="Cancel" />
                </td>
            </tr>
        </table>
    </form>
</div>
<?php include('Foot.php');?>

