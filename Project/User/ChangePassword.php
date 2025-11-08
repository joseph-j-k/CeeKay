<?php   

include("../Assets/Connection/Connection.php");   
session_start();   
include("Head.php"); 

$selQry="select *from tbl_user where user_id='".$_SESSION['uid']."'";   
$row=$conn->query($selQry);   
$data=$row->fetch_assoc();   
$password=$data["user_password"];   
if(isset($_POST["btn_password"]))   
{ 	
    $oldpassword= $_POST["txt_oldpassword"];   	
    $newpassword=$_POST["txt_newpassword"];   	
    $retypepassword=$_POST["txt_retypepassword"];    	 
    if($password==$oldpassword) 		
    { 		
        if($newpassword==$retypepassword){  		
            $upQry="update tbl_user set user_password='".$newpassword."' where user_id='".$_SESSION['uid']."'"; 		
            if($conn -> query($upQry)) 		
            { 		
                ?> 		
                <script> 		
                alert("Password Updated Successfully!"); 		
                window.location="MyProfile.php"; 		
                </script> 		
                <?php 		
            } 		
        } 		
    }  
}   
?>   

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">   
<html xmlns="http://www.w3.org/1999/xhtml">   
<head>   
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />   
<title>Change Password</title>   
<style>
/* General Container */
.change-password-container {
    padding: 40px 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.change-password-card {
    max-width: 600px;
    margin: auto;
    padding: 30px 40px;
    background: #ffffff;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

/* Header */
.password-header {
    text-align: center;
    margin-bottom: 30px;
}

.password-title {
    font-size: 28px;
    font-weight: bold;
    color: #333;
}

/* Table Styles */
.password-table {
    width: 100%;
    border-collapse: collapse;
}

.password-table td {
    padding: 15px 10px;
    vertical-align: top;
}

.form-label {
    font-weight: 600;
    color: #444;
}

/* Input Styles */
.input-wrapper {
    width: 100%;
}

.form-input {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #366B5B;
    border-radius: 5px;
    font-size: 15px;
    transition: 0.3s;
}

.form-input:focus {
    outline: none;
    border-color: #366B5B;
    box-shadow: 0 0 5px rgba(0,123,255,0.2);
}

.form-input.success {
    border-color: #366B5B;
    background-color: #e8f5e9;
}

.form-input.error {
    border-color: #dc3545;
    background-color: #f8d7da;
}

/* Buttons */
.button-container {
    text-align: center;
    margin-top: 20px;
}

.btn-change, .btn-cancel {
    padding: 10px 20px;
    margin: 0 5px;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
}

.btn-change {
    background-color: #366B5B;
    color: #fff;
}

.btn-change:hover {
    background-color: #366B5B;
}

.btn-cancel {
    background-color: #6c757d;
    color: #fff;
}

.btn-cancel:hover {
    background-color: #366B5B;
}

.btn-change.loading {
    background-color: #366B5B;
    cursor: not-allowed;
}

/* Password Strength */
.password-strength {
    margin-top: 6px;
    height: 6px;
    width: 100%;
    background-color: #e0e0e0;
    border-radius: 4px;
    overflow: hidden;
    visibility: visible;
}

.password-strength-bar {
    height: 100%;
    width: 0%;
    transition: width 0.4s ease-in-out;
}

.strength-weak {
    width: 25%;
    background-color: #dc3545; /* red */
}

.strength-fair {
    width: 50%;
    background-color: #ffc107; /* yellow */
}

.strength-good {
    width: 75%;
    background-color: #17a2b8; /* cyan */
}

.strength-strong {
    width: 100%;
    background-color: #28a745; /* green */
}


</style>


<!-- Custom Change Password Styles -->

</head>      

<body>
    <div class="change-password-container" style="margin-top: 80px;">
        <div class="container">
            <div class="change-password-card">
                <!-- Password Header -->
                <div class="password-header">
                
                    <h1 class="password-title">Change Password</h1>
                </div>

                <!-- Form Body -->
                <div class="password-body">
                    <form id="form1" name="form1" method="post" action="">
                        <table class="password-table">
                            <tr>
                                <td width="160">
                                    <label class="form-label label-old" for="txt_oldpassword">Old Password</label>
                                </td>
                                <td width="329">
                                    <div class="input-wrapper input-old">
                                        <input type="password" name="txt_oldpassword" id="txt_oldpassword" 
                                               class="form-input" required="required" 
                                               placeholder="Enter Old Password"/>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <label class="form-label label-new" for="txt_newpassword">New Password</label>
                                </td>
                                <td>
                                    <div class="input-wrapper input-new">
                                        <input type="password" name="txt_newpassword" id="txt_newpassword" 
                                               class="form-input" required="required" 
                                               placeholder="Enter New Password"/>
                                        <div class="password-strength" id="passwordStrength">
                                            <div class="password-strength-bar" id="strengthBar"></div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <label class="form-label label-retype" for="txt_retypepassword">Re-Type Password</label>
                                </td>
                                <td>
                                    <div class="input-wrapper input-retype">
                                        <input type="password" name="txt_retypepassword" id="txt_retypepassword" 
                                               class="form-input" required="required" 
                                               placeholder="Re-enter Password"/>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                    <div class="button-container">
                                        <input type="submit" name="btn_password" id="btn_password" 
                                               class="btn-change" value="Change Password" />
                                        <input type="reset" name="btn_cancel" id="btn_cancel" 
                                               class="btn-cancel" value="Cancel" />
                                    </div>
                                </td>
                            </tr>
                        </table>

                        <!-- Security Tips -->
                        
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
    // Password strength indicator
    document.getElementById('txt_newpassword').addEventListener('input', function() {
        const password = this.value;
        const strengthIndicator = document.getElementById('passwordStrength');
        const strengthBar = document.getElementById('strengthBar');
        
        if (password.length === 0) {
            strengthIndicator.classList.remove('visible');
            return;
        }
        
        strengthIndicator.classList.add('visible');
        
        let strength = 0;
        if (password.length >= 8) strength++;
        if (password.match(/[a-z]+/)) strength++;
        if (password.match(/[A-Z]+/)) strength++;
        if (password.match(/[0-9]+/)) strength++;
        if (password.match(/[$@#&!]+/)) strength++;
        
        strengthBar.className = 'password-strength-bar';
        
        if (strength <= 2) {
            strengthBar.classList.add('strength-weak');
        } else if (strength === 3) {
            strengthBar.classList.add('strength-fair');
        } else if (strength === 4) {
            strengthBar.classList.add('strength-good');
        } else {
            strengthBar.classList.add('strength-strong');
        }
    });

    // Password confirmation validation
    document.getElementById('txt_retypepassword').addEventListener('blur', function() {
        const newPassword = document.getElementById('txt_newpassword').value;
        const retypePassword = this.value;
        
        if (retypePassword !== '') {
            if (newPassword === retypePassword) {
                this.classList.remove('error');
                this.classList.add('success');
            } else {
                this.classList.remove('success');
                this.classList.add('error');
            }
        }
    });

    // Form submission loading state
    document.getElementById('form1').addEventListener('submit', function() {
        const btn = document.getElementById('btn_password');
        btn.classList.add('loading');
        btn.value = 'Changing...';
    });

    // Input validation feedback
    const inputs = document.querySelectorAll('.form-input');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.classList.remove('error', 'success');
        });
    });
    </script>

<?php include("Foot.php"); ?>
