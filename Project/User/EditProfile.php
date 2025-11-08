<?php  
include("../Assets/Connection/Connection.php");    
session_start();  
include("Head.php"); 

if(isset($_POST['btn_update'])) {
    $name = $_POST['txt_name']; 
    $email = $_POST['txt_email']; 
    $contact = $_POST['txt_contact']; 
    $address = $_POST['txt_address']; 
     
    $UpdateQuery = "update tbl_user set user_name='".$name."',user_email='".$email."' ,user_contact='".$contact."',user_address='".$address."'where user_id='".$_SESSION['uid']."'"; 
    if($conn->query($UpdateQuery)) {
        ?> 
        <script> 
        alert("Profile Updated Successfully!"); 
        window.location="MyProfile.php"; 
        </script> 
        <?php 
    }
}    
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Edit Profile</title>

<!-- Custom Edit Profile Styles -->
<style>
/* Edit Profile Container */
/* .edit-profile-container {
    padding: 50px 0;
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    min-height: calc(100vh - 200px);
} */

/* Main Edit Profile Card */
.edit-profile-card {
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    overflow: hidden;
    max-width: 700px;
    margin: 0 auto;
    transform: translateY(0);
    transition: all 0.3s ease;
}

.edit-profile-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 30px 60px rgba(0,0,0,0.15);
}

/* Profile Header */
.edit-profile-header {
    background: linear-gradient(135deg, #051922 0%, #366B5B 100%);
    padding: 40px 30px;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.edit-profile-header::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
    background-size: 20px 20px;
    animation: float 20s infinite linear;
}

@keyframes float {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Profile Title */
.edit-profile-title {
    color: #fff;
    font-size: 32px;
    font-weight: 700;
    margin: 0;
    position: relative;
    z-index: 2;
    text-shadow: 0 2px 4px rgba(0,0,0,0.3);
}

.edit-profile-title::before {
    font-family: "Font Awesome 5 Free";
    font-weight: 900;
    /* content: "\f044"; edit icon */
    margin-right: 15px;
    font-size: 28px;
}

/* Form Body */
.edit-profile-body {
    padding: 40px 30px;
}

/* Custom Form Table */
.edit-form-table {
    width: 100%;
    border: none;
    border-collapse: separate;
    border-spacing: 0 15px;
}

.edit-form-table td {
    padding: 0;
    border: none;
    vertical-align: middle;
}

/* Form Group Styling */
.form-group {
    margin-bottom: 25px;
    animation: fadeInUp 0.6s ease forwards;
    opacity: 0;
}

.form-group:nth-child(1) { animation-delay: 0.1s; }
.form-group:nth-child(2) { animation-delay: 0.2s; }
.form-group:nth-child(3) { animation-delay: 0.3s; }
.form-group:nth-child(4) { animation-delay: 0.4s; }

@keyframes fadeInUp {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Label Styling */
.form-label {
    display: block;
    font-weight: 600;
    color: #051922;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-size: 12px;
    margin-bottom: 8px;
    position: relative;
    padding-left: 20px;
}

.form-label::before {
    content: '';
    position: absolute;
    left: 0;
    top: 50%;
    transform: translateY(-50%);
    width: 3px;
    height: 15px;
    background: linear-gradient(135deg, #051922, #0a2a3a);
    border-radius: 2px;
}

/* Input Field Styling */
.form-input {
    width: 100%;
    padding: 15px 20px;
    border: 2px solid #e9ecef;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 500;
    background: #fff;
    transition: all 0.3s ease;
    box-sizing: border-box;
}

.form-input:focus {
    outline: none;
    border-color: #366B5B;
    box-shadow: 0 0 0 3px rgba(5, 25, 34, 0.1);
    background: #fafbfc;
}

.form-input:hover {
    border-color: #051922;
    background: #fafbfc;
}

/* Input Icons */
.input-wrapper {
    position: relative;
}

.input-wrapper::before {
    font-family: "Font Awesome 5 Free";
    font-weight: 900;
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #6c757d;
    font-size: 14px;
    z-index: 1;
    transition: color 0.3s ease;
}

.input-wrapper:focus-within::before {
    color: #051922;
}

/* Field-specific icons */
.input-name::before { content: "\f007"; } /* user icon */
.input-email::before { content: "\f0e0"; } /* envelope icon */
.input-contact::before { content: "\f095"; } /* phone icon */
.input-address::before { content: "\f3c5"; } /* map-marker-alt icon */

/* Update Button */
.update-btn-container {
    text-align: center;
    padding-top: 30px;
    border-top: 1px solid #f0f0f0;
    margin-top: 30px;
}

.btn-update {
    background: linear-gradient(135deg, #051922, #366B5B);
    color: #ffffff !important;
    border: none;
    padding: 15px 40px;
    border-radius: 25px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    min-width: 200px;
}

.btn-update::before {
  color: #ffffff;
    font-family: "Font Awesome 5 Free";
    font-weight: 900;
    content: "\f00c"; /* check icon */
    margin-right: 10px;
}

.btn-update:hover {
    background: linear-gradient(135deg, #366B5B, #051922);
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(5, 25, 34, 0.3);
}

.btn-update:active {
    transform: translateY(0);
}

/* Back Button */
.back-btn {
    position: absolute;
    top: 20px;
    left: 20px;
    background: rgba(255,255,255,0.2);
    color: #fff;
    border: 2px solid rgba(255,255,255,0.3);
    padding: 10px 20px;
    border-radius: 20px;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s ease;
    z-index: 3;
    position: relative;
}

.back-btn::before {
    font-family: "Font Awesome 5 Free";
    font-weight: 900;
    content: "\f060"; /* arrow-left icon */
    margin-right: 8px;
}

.back-btn:hover {
    background: rgba(255,255,255,0.3);
    border-color: rgba(255,255,255,0.5);
    color: #fff;
    text-decoration: none;
}

/* Responsive Design */
@media (max-width: 768px) {
    .edit-profile-container {
        padding: 20px 0;
    }
    
    .edit-profile-card {
        margin: 20px;
        border-radius: 15px;
    }
    
    .edit-profile-header {
        padding: 30px 20px;
    }
    
    .edit-profile-body {
        padding: 30px 20px;
    }
    
    .edit-profile-title {
        font-size: 24px;
    }
    
    .edit-profile-title::before {
        font-size: 20px;
        margin-right: 10px;
    }
    
    .form-input {
        padding: 12px 15px;
        font-size: 14px;
    }
    
    .btn-update {
        width: 100%;
        padding: 15px 20px;
    }
}

/* Loading state for form submission */
.btn-update.loading {
    opacity: 0.7;
    cursor: not-allowed;
    pointer-events: none;
}

.btn-update.loading::before {
    content: "\f110"; /* spinner icon */
    animation: spin 1s linear infinite;
}

@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

/* Form validation styling */
.form-input.error {
    border-color: #dc3545;
    box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.1);
}

.form-input.success {
    border-color: #28a745;
    box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.1);
}

/* Placeholder styling */
.form-input::placeholder {
    color: #6c757d;
    font-style: italic;
}

/* Focus ring for accessibility */
.form-input:focus {
    box-shadow: 0 0 0 3px rgba(5, 25, 34, 0.1);
}

.btn-update:focus {
    outline: 2px solid #051922;
    outline-offset: 2px;
}
</style>
</head>

<body>
    <div class="edit-profile-container" style="margin-top: 80px;">
        <div class="container">
            <div class="edit-profile-card">
                <!-- Profile Header -->
                <div class="edit-profile-header">
                    
                    <h1 class="edit-profile-title">Edit Profile</h1>
                </div>

                <!-- Form Body -->
                <div class="edit-profile-body">
                    <form id="form1" name="form1" method="post" action="">
                        <?php 
                        $selQry = "select * from tbl_user where user_id='".$_SESSION['uid']."'"; 
                        $row = $conn->query($selQry); 
                        $data = $row->fetch_assoc();
                        ?>

                        <div class="form-group">
                            <label class="form-label" for="txt_name">Full Name</label>
                            <div class="input-wrapper input-name">
                                <input type="text" name="txt_name" id="txt_name" class="form-input" 
                                       value="<?php echo $data['user_name']?>" 
                                       placeholder="Enter your full name" required />
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="txt_email">Email Address</label>
                            <div class="input-wrapper input-email">
                                <input type="email" name="txt_email" id="txt_email" class="form-input" 
                                       value="<?php echo $data['user_email']?>" 
                                       placeholder="Enter your email address" required />
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="txt_contact">Contact Number</label>
                            <div class="input-wrapper input-contact">
                                <input type="tel" name="txt_contact" id="txt_contact" class="form-input" 
                                       value="<?php echo $data['user_contact']?>" 
                                       placeholder="Enter your contact number" required />
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="txt_address">Address</label>
                            <div class="input-wrapper input-address">
                                <input type="text" name="txt_address" id="txt_address" class="form-input" 
                                       value="<?php echo $data['user_address']?>" 
                                       placeholder="Enter your address" required />
                            </div>
                        </div>

                        <div class="update-btn-container">
                            <input type="submit" name="btn_update" id="btn_update" class="btn-update" value="Update Profile" />
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
    // Add form validation and loading state
    document.getElementById('form1').addEventListener('submit', function() {
        const btn = document.getElementById('btn_update');
        btn.classList.add('loading');
        btn.value = 'Updating...';
    });

    // Input validation feedback
    const inputs = document.querySelectorAll('.form-input');
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.value.trim() !== '') {
                this.classList.remove('error');
                this.classList.add('success');
            } else {
                this.classList.remove('success');
                this.classList.add('error');
            }
        });

        input.addEventListener('focus', function() {
            this.classList.remove('error', 'success');
        });
    });
    </script>

<?php include("Foot.php"); ?>