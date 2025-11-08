<?php 

include("../Assets/Connection/Connection.php");
include('Head.php');
session_start();

if(isset($_POST['btn_update'])) {
    $name = $_POST['txt_name'];
    $email = $_POST['txt_email'];
    $contact = $_POST['txt_contact'];
    $address = $_POST['txt_address'];

    $UpdateQuery = "UPDATE tbl_seller SET 
        seller_name='$name',
        seller_email='$email',
        seller_contact='$contact',
        seller_address='$address' 
        WHERE seller_id='".$_SESSION['sid']."'";

    if($conn->query($UpdateQuery)) {
        echo "<script>alert('Updated'); window.location='MyProfile.php';</script>";
    }
}

$selQry = "SELECT * FROM tbl_seller WHERE seller_id='".$_SESSION['sid']."'";
$row = $conn->query($selQry);
$data = $row->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <title>Edit Profile</title>
    <style>
        .edit-profile-page {
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            min-height: 100vh;
            padding: 40px 20px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .edit-profile-page #form1 {
            max-width: 600px;
            margin: 0 auto;
            background: #2a2a2a;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
            overflow: hidden;
        }

        .edit-profile-page h1 {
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

        .edit-profile-page table {
            width: 100%;
            padding: 40px;
            border-collapse: separate;
            border-spacing: 0 15px;
        }

        .edit-profile-page td {
            padding: 8px;
            vertical-align: middle;
            color: #e0e0e0;
            font-size: 14px;
            font-weight: 500;
        }

        .edit-profile-page td:first-child {
            width: 30%;
            text-align: right;
            padding-right: 20px;
            font-weight: 600;
            color: #ffffff;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 12px;
        }

        .edit-profile-page input[type="text"],
        .edit-profile-page input[type="email"],
        .edit-profile-page textarea {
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

        .edit-profile-page input[type="text"]:focus,
        .edit-profile-page input[type="email"]:focus,
        .edit-profile-page textarea:focus {
            outline: none;
            border-color: #666666;
            background: #222222;
            box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.1);
        }

        .edit-profile-page input[type="text"]::placeholder,
        .edit-profile-page input[type="email"]::placeholder,
        .edit-profile-page textarea::placeholder {
            color: #888888;
        }

        .edit-profile-page textarea {
            resize: vertical;
            min-height: 100px;
        }

        .edit-profile-page input[type="submit"] {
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
        }

        .edit-profile-page input[type="submit"]:hover {
            background: linear-gradient(135deg, #5a5a5a 0%, #3d3d3d 100%);
            box-shadow: 0 4px 15px rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }

        .edit-profile-page input[type="submit"]:active {
            transform: translateY(0);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .edit-profile-page {
                padding: 20px 10px;
            }

            .edit-profile-page #form1 {
                margin: 0 10px;
                border-radius: 15px;
            }

            .edit-profile-page h1 {
                font-size: 24px;
                padding: 25px 15px;
            }

            .edit-profile-page table {
                padding: 30px 20px;
            }

            .edit-profile-page td:first-child {
                width: 100%;
                display: block;
                text-align: left;
                padding-right: 0;
                padding-bottom: 8px;
            }

            .edit-profile-page td:last-child {
                width: 100%;
                display: block;
                padding-left: 0;
            }

            .edit-profile-page input[type="submit"] {
                width: 100%;
            }
        }

        /* Animation for form appearance */
        .edit-profile-page #form1 {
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
    <div class="edit-profile-page">
        <br><br>
        <form id="form1" name="form1" method="post" action="">
            <h1>Edit Profile</h1>
            <table>
                <tr>
                    <td>Name</td>
                    <td><input type="text" name="txt_name" id="txt_name" required placeholder="Enter Name" value="<?php echo $data['seller_name']?>"/></td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td><input type="email" name="txt_email" id="txt_email" required placeholder="Enter Email" value="<?php echo $data['seller_email']?>"/></td>
                </tr>
                <tr>
                    <td>Contact</td>
                    <td><input type="text" name="txt_contact" id="txt_contact" required placeholder="Enter Contact" value="<?php echo $data['seller_contact']?>"/></td>
                </tr>
                <tr>
                    <td>Address</td>
                    <td><textarea name="txt_address" id="txt_address" required placeholder="Enter Address"><?php echo $data['seller_address']?></textarea></td>
                </tr>
                <tr>
                    <td colspan="2" align="center">
                        <input type="submit" name="btn_update" id="btn_update" value="Update" />
                        <input type="reset" name="btn_reset" id="btn-reset" value="Reset" />
                    </td>
                </tr>
            </table>
        </form>
    </div>
<?php include('Foot.php');?>
