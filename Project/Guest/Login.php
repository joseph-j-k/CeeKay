<?php 
include("../Assets/Connection/Connection.php");  
session_start(); 

if(isset($_POST["btn_submit"])) { 
	$email=$_POST["txt_email"]; 
	$password=$_POST["txt_password"]; 

$selUser="select * from tbl_user where user_email='".$email."' and user_password='".$password."'"; 
$selSeller="select * from tbl_seller where seller_email='".$email."' and seller_password='".$password."'"; 
$selAdmin="select * from tbl_admin where admin_email='".$email."' and admin_password='".$password."'";  
$selCenter="select * from tbl_servicecenter where center_email='".$email."' and center_password = '".$password."'"; 

$Userdata = $conn -> query($selUser); 
$Sellerdata = $conn -> query($selSeller); 
$Admindata = $conn -> query($selAdmin);
$centerData = $conn -> query($selCenter);

if($Userrow= $Userdata -> fetch_assoc()) { 
	$_SESSION['uid']= $Userrow['user_id']; 
	$_SESSION['uname'] = $Userrow['user_name']; 
	header("Location:../User/HomePage.php"); 
} 
else if ($Sellerrow = $Sellerdata -> fetch_assoc()) { 

    // Check seller_status before allowing login
    if ($Sellerrow['seller_status'] == 1) {
        $_SESSION['sid'] = $Sellerrow['seller_id']; 
        $_SESSION['sname'] = $Sellerrow['seller_name']; 
        header("Location:../Seller/HomePage.php"); 
    } 
    elseif ($Sellerrow['seller_status'] == 0) {
        echo "<script>alert('Your account is pending admin approval. Please wait for verification.');</script>";
    } 
    elseif ($Sellerrow['seller_status'] == 2) {
        echo "<script>alert('Your account has been rejected by the admin. Please contact support.');</script>";
    }
}


else if($Adminrow = $Admindata -> fetch_assoc()) { 
	$_SESSION['aid']=$Adminrow['admin_id']; 
	$_SESSION['aname']=$Adminrow['admin_name']; 
	header("Location:../Admin/HomePage.php"); 
} 
else if($centerRow = $centerData -> fetch_assoc()) { 
	$_SESSION['cid'] = $centerRow['center_id']; 
	$_SESSION['cname'] = $centerRow['center_name']; 
	header("Location:../ServiceCenter/HomePage.php"); 
} 
else { 
	echo '<script>alert("The Account Is Not Found");</script>'; 
} 
} 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SAervice</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #2a2a2aff 20%, #366B5B 80%);
            /* background: linear-gradient(135deg, #4a4a4aff 0%, #2a2a2aff 80%); */
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .auth-portal {
            width: 100%;
            max-width: 440px;
        }

        .portal-card {
            background: rgba(40, 38, 38, 0.52);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px 35px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .portal-header {
            text-align: center;
            margin-bottom: 35px;
        }

        .portal-title {
            font-size: 28px;
            font-weight: 700;
            color: #b0b2b6ff;
            margin-bottom: 8px;
        }

        .portal-subtitle {
            color: #c2c5caff;
            font-size: 14px;
        }

        .auth-form-group {
            margin-bottom: 25px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #b0b2b6ff;
            font-size: 14px;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            color: #a0aec0;
            z-index: 2;
        }

        .auth-input {
            width: 100%;
            padding: 15px 15px 15px 45px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: #fff;
        }

        .auth-input:focus {
            outline: none;
            border-color: #366B5B;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
        }

        .auth-actions {
            display: flex;
            gap: 12px;
            margin-top: 30px;
        }

        .btn-auth {
            flex: 1;
            padding: 15px 20px;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #08452eff 0%, #366B5B 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
        }

        .btn-secondary {
            background: #f7fafc;
            color: #4a5568;
            border: 2px solid #e2e8f0;
        }

        .btn-secondary:hover {
            background: #edf7f0ff;
            transform: translateY(-2px);
        }

        .registration-section {
            margin-top: 35px;
            padding-top: 25px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
        }

        .section-title {
            color: #718096;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .reg-options {
            display: flex;
            gap: 12px;
            justify-content: center;
        }

        .reg-option {
            flex: 1;
            padding: 15px;
            background: #f7fafc;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            text-decoration: none;
            color: #4a5568;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .reg-option:hover {
            background: #366B5B;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.2);
            border-color: #ffffffff;
        }

        @media (max-width: 480px) {
            .portal-card {
                padding: 30px 25px;
            }
            
            .auth-actions {
                flex-direction: column;
            }
            
            .reg-options {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
    <div class="auth-portal">
        <div class="portal-card">
            <div class="portal-header">
                <h1 class="portal-title">Welcome Back</h1>
                <p class="portal-subtitle">Sign in to your SAervice account</p>
            </div>

            <form id="form1" name="form1" method="post" action="">
                <div class="auth-form-group">
                    <label for="txt_email" class="form-label">Email Address</label>
                    <div class="input-wrapper">
                        <i class="fas fa-envelope input-icon"></i>
                        <input type="email" 
                               name="txt_email" 
                               id="txt_email" 
                               class="auth-input"
                               required="required" 
                               placeholder="Enter your email address"/>
                    </div>
                </div>

                <div class="auth-form-group">
                    <label for="txt_password" class="form-label">Password</label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" 
                               name="txt_password" 
                               id="txt_password" 
                               class="auth-input"
                               required="required" 
                               placeholder="Enter your password"/>
                    </div>
                </div>

                <div class="auth-actions">
                    <input type="submit" 
                           name="btn_submit" 
                           id="btn_submit" 
                           value="Sign In" 
                           class="btn-auth btn-primary"/>
                    <input type="reset" 
                           name="btn_cancel" 
                           id="btn_cancel" 
                           value="Clear" 
                           class="btn-auth btn-secondary"/>
                </div>
            </form>

            <div class="registration-section">
                <p class="section-title">Don't have an account? Join SAervice today!</p>
                <div class="reg-options">
                    <a href="UserRegistration.php" class="reg-option">
                        <i class="fas fa-user-plus"></i> User
                    </a>
                    <a href="SellerRegistration.php" class="reg-option">
                        <i class="fas fa-store"></i> Seller
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Enhanced interactive effects
        document.querySelectorAll('.auth-input').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'scale(1.02)';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'scale(1)';
            });
        });

        // Add floating animation to card
        const card = document.querySelector('.portal-card');
        card.style.animation = 'float 3s ease-in-out infinite';
        
        // Create keyframes for floating animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes float {
                0%, 100% { transform: translateY(0); }
                50% { transform: translateY(-10px); }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>