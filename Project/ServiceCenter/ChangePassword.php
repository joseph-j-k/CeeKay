<?php 
include("../Assets/Connection/Connection.php");
include('Head.php');
session_start();

$selQry = "SELECT * FROM tbl_servicecenter WHERE center_id='".$_SESSION['cid']."'";
$row = $conn->query($selQry);
$data = $row->fetch_assoc();
$password = $data["center_password"];

if(isset($_POST["btn_password"])) {
    $oldpassword = $_POST["txt_oldpassword"];
    $newpassword = $_POST["txt_newpassword"];
    $retypepassword = $_POST["txt_retypepassword"];

    if($password == $oldpassword) {  // Your current plain text check
        if($newpassword == $retypepassword) {
            $upQry = "UPDATE tbl_servicecenter SET center_password='$newpassword' WHERE center_id='".$_SESSION['cid']."'";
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
    <title>Center Change Password</title>
    <style>
    .change-password-page {
        background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
        min-height: 100vh;
        padding: 40px 20px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .change-password-container {
        max-width: 600px;
        width: 100%;
        background: #2a2a2a;
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        padding: 40px;
        overflow: hidden;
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
    .change-password-container h1 {
        background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
        color: #fff;
        font-size: 32px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 2px;
        padding: 30px 20px;
        margin: 0 0 30px 0;
        text-align: center;
        border-bottom: 2px solid #404040;
    }
    .change-password-container table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 15px;
    }
    .change-password-container td {
        padding: 8px;
        vertical-align: middle;
        color: #e0e0e0;
        font-size: 14px;
        font-weight: 500;
    }
    .change-password-container td:first-child {
        width: 30%;
        color: #fff;
        font-weight: 600;
        text-transform: uppercase;
        text-align: right;
        padding-right: 20px;
        letter-spacing: 0.5px;
        font-size: 12px;
    }
    .change-password-container input[type="password"] {
        width: 100%;
        padding: 12px 15px;
        background: #1a1a1a;
        border: 1px solid #404040;
        border-radius: 6px;
        color: #fff;
        font-size: 14px;
        box-sizing: border-box;
        transition: border-color 0.3s ease, background 0.3s ease;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .change-password-container input[type="password"]:focus {
        outline: none;
        border-color: #666666;
        background: #222222;
        box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.1);
    }
    .change-password-container input[type="submit"],
    .change-password-container input[type="reset"] {
        background: linear-gradient(135deg, #4a4a4a 0%, #2d2d2d 100%);
        color: #fff;
        border: 1px solid #555555;
        padding: 14px 40px;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        font-size: 16px;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin: 5px;
        transition: background 0.3s ease, box-shadow 0.3s ease, transform 0.3s ease;
    }
    .change-password-container input[type="submit"]:hover,
    .change-password-container input[type="reset"]:hover {
        background: linear-gradient(135deg, #5a5a5a 0%, #3d3d3d 100%);
        box-shadow: 0 4px 15px rgba(255, 255, 255, 0.1);
        transform: translateY(-2px);
    }
    @media (max-width: 768px) {
        .change-password-page {
            padding: 20px 10px;
        }
        .change-password-container {
            padding: 30px 20px;
            border-radius: 15px;
        }
        .change-password-container h1 {
            font-size: 24px;
            padding: 25px 15px;
            border-bottom: 1px solid #404040;
            margin-bottom: 20px;
        }
        .change-password-container td:first-child {
            width: 100%;
            display: block;
            text-align: left;
            padding-right: 0;
            padding-bottom: 8px;
            font-size: 13px;
        }
        .change-password-container td:last-child {
            width: 100%;
            display: block;
            padding-left: 0;
        }
        .change-password-container input[type="submit"],
        .change-password-container input[type="reset"] {
            width: 100%;
        }
    }
    </style>
</head>
<body>
<div class="change-password-page">
  <div class="change-password-container">
    <form id="form1" name="form1" method="post" action="">
      <h1>Change Password</h1>
      <table>
        <tr>
          <td>Old Password</td>
          <td><input type="password" name="txt_oldpassword" id="txt_oldpassword" required placeholder="Enter Old Password" /></td>
        </tr>
        <tr>
          <td>New Password</td>
          <td><input type="password" name="txt_newpassword" id="txt_newpassword" required placeholder="Enter New Password" /></td>
        </tr>
        <tr>
          <td>Re-Type Password</td>
          <td><input type="password" name="txt_retypepassword" id="txt_retypepassword" required placeholder="Re-enter New Password" /></td>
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
</div>
<?php include('Foot.php');?>

