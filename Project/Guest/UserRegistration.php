<?php 
include("../Assets/Connection/Connection.php");

if(isset($_POST["btn_submit"]))
{
	
	$name = $_POST["txt_name"];
	$email = $_POST["txt_email"];
	$password = $_POST["txt_password"];
	$contact = $_POST["txt_contact"];
	$address = $_POST["txt_address"];
	$district = $_POST["selDistrict"];
	$place = $_POST["selPlace"];
	$photo=$_FILES["photo"]["name"];
	$temp=$_FILES["photo"]["tmp_name"];
	move_uploaded_file($temp,'../Assets/Files/User/Photo/'.$photo);
	$proof = $_FILES["proof"]["name"];
	$temp=$_FILES["photo"]["tmp_name"];
	move_uploaded_file($temp,'../Assets/Files/User/Proof/'.$proof);
	
	
	$insertQuery="insert into tbl_user(user_name, user_email, user_password, user_address, user_contact, user_photo, user_proof, place_id)values('".$name."', '".$email."', '".$password."', '".$address."', '".$contact."', '".$photo."', '".$proof."', '".$place."')";
	if($conn -> query($insertQuery))
	{
		
		
		?>
        <script>
		alert("Inserted");
		window.location="UserRegistration.php";
        </script>
		<?php
		
		}
	}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Registration - SAervice</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
        /* background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); */
        background: linear-gradient(135deg, #2a2a2aff 20%, #366B5B 80%);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .user-registration-portal {
        width: 100%;
        max-width: 800px;
    }

    .user-registration-card {
        /* background: rgba(255, 255, 255, 0.95); */
            background: rgba(40, 38, 38, 0.52);

        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .user-registration-header {
        text-align: center;
        margin-bottom: 40px;
    }

    .user-registration-title {
        font-size: 32px;
        font-weight: 700;
        color: #bec0c4ff;
        margin-bottom: 10px;
    }

    .user-registration-subtitle {
        color: #bec0c4ff;
        font-size: 16px;
    }

    .user-form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
        margin-bottom: 25px;
    }

    .user-form-full-width {
        grid-column: 1 / -1;
    }

    .user-form-group {
        margin-bottom: 25px;
    }

    .user-form-label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #bec0c4ff;
        font-size: 14px;
    }

    .user-input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    .user-input-icon {
        position: absolute;
        left: 15px;
        color: #bec0c4ff;
        z-index: 2;
    }

    .user-form-input {
        width: 100%;
        padding: 15px 15px 15px 45px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 15px;
        transition: all 0.3s ease;
        background: #fff;
    }

    .user-form-input:focus {
        outline: none;
        border-color: #366B5B;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        transform: translateY(-2px);
    }

    .user-form-textarea {
        width: 100%;
        padding: 15px;
        border: 2px solid #c8c8c8ff;
        border-radius: 12px;
        font-size: 15px;
        transition: all 0.3s ease;
        background: #fff;
        resize: vertical;
        min-height: 120px;
        font-family: inherit;
    }

    .user-form-textarea:focus {
        outline: none;
        border-color: #366B5B;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        transform: translateY(-2px);
    }

    .user-form-select {
        width: 100%;
        padding: 15px 15px 15px 45px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 15px;
        transition: all 0.3s ease;
        background: #fff;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%23a0aec0' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 15px center;
        background-size: 12px;
    }

    .user-form-select:focus {
        outline: none;
        border-color: #366B5B;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        transform: translateY(-2px);
    }

    .user-file-input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    .user-file-input {
        width: 100%;
        padding: 15px 15px 15px 45px;
        border: 2px dashed #cbd5e0;
        border-radius: 12px;
        font-size: 15px;
        transition: all 0.3s ease;
        background: #f7fafc;
        cursor: pointer;
    }

    .user-file-input:hover {
        border-color: #366B5B;
        background: #edf2f7;
    }

    .user-file-input:focus {
        outline: none;
        border-color: #366B5B;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .user-form-actions {
        display: flex;
        gap: 15px;
        margin-top: 30px;
    }

    .btn-user-form {
        flex: 1;
        padding: 16px 20px;
        border: none;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-user-primary {
        /* background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); */
            background: linear-gradient(135deg, #08452eff 0%, #366B5B 100%);

        color: white;
    }

    .btn-user-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(158, 159, 164, 0.3);
    }

    .btn-user-secondary {
        background: #f7fafc;
        color: #4a5568;
        border: 2px solid #e2e8f0;
    }

    .btn-user-secondary:hover {
        background: #edf2f7;
        transform: translateY(-2px);
    }

    @media (max-width: 768px) {
        .user-form-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }
        
        .user-registration-card {
            padding: 30px 25px;
        }
        
        .user-form-actions {
            flex-direction: column;
        }
    }

    .user-form-hint {
        font-size: 12px;
        color: #718096;
        margin-top: 5px;
        display: block;
    }

    .password-strength {
        margin-top: 5px;
        height: 4px;
        border-radius: 2px;
        background: #e2e8f0;
        overflow: hidden;
    }

    .password-strength-bar {
        height: 100%;
        width: 0%;
        transition: all 0.3s ease;
        border-radius: 2px;
    }
</style>
</head>

<body>
    <div class="user-registration-portal">
        <div class="user-registration-card">
            <div class="user-registration-header">
                <h1 class="user-registration-title">Join Service</h1>
                <p class="user-registration-subtitle">Create your account and discover amazing services</p>
            </div>

            <form action="" method="post" enctype="multipart/form-data" name="form1" id="form1">
                <div class="user-form-grid">
                    <div class="user-form-group">
                        <label for="txt_name" class="user-form-label">Full Name</label>
                        <div class="user-input-wrapper">
                            <i class="fas fa-user user-input-icon"></i>
                            <input type="text" name="txt_name" id="txt_name" class="user-form-input" required placeholder="Enter your full name"/>
                        </div>
                    </div>

                    <div class="user-form-group">
                        <label for="txt_email" class="user-form-label">Email Address</label>
                        <div class="user-input-wrapper">
                            <i class="fas fa-envelope user-input-icon"></i>
                            <input type="email" name="txt_email" id="txt_email" class="user-form-input" required placeholder="Enter your email address"/>
                        </div>
                    </div>

                    <div class="user-form-group">
                        <label for="txt_password" class="user-form-label">Password</label>
                        <div class="user-input-wrapper">
                            <i class="fas fa-lock user-input-icon"></i>
                            <input type="password" name="txt_password" id="txt_password" class="user-form-input" required placeholder="Create a secure password"/>
                        </div>
                        <div class="password-strength">
                            <div class="password-strength-bar" id="passwordStrengthBar"></div>
                        </div>
                    </div>

                    <div class="user-form-group">
                        <label for="txt_contact" class="user-form-label">Contact Number</label>
                        <div class="user-input-wrapper">
                            <i class="fas fa-phone user-input-icon"></i>
                            <input type="text" name="txt_contact" id="txt_contact" class="user-form-input" required placeholder="Enter your contact number"/>
                        </div>
                    </div>
                </div>

                <div class="user-form-group user-form-full-width">
                    <label for="txt_address" class="user-form-label">Address</label>
                    <textarea name="txt_address" id="txt_address" class="user-form-textarea" required placeholder="Enter your complete address"></textarea>
                </div>

                <div class="user-form-grid">
                    <div class="user-form-group">
                        <label for="selDistrict" class="user-form-label">District</label>
                        <div class="user-input-wrapper">
                            <i class="fas fa-map-marker-alt user-input-icon"></i>
                            <select name="selDistrict" id="selDistrict" class="user-form-select" onchange="getPlace(this.value)" required>
                                <option value="">Select District</option>
                                <?php 
                                $selectQry ="select * from tbl_district";
                                $row = $conn -> query($selectQry);
                                while($data = $row -> fetch_assoc())
                                {
                                ?>
                                <option value="<?php echo $data["district_id"] ?>"><?php echo $data["district_name"] ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>

                    <div class="user-form-group">
                        <label for="selPlace" class="user-form-label">Place</label>
                        <div class="user-input-wrapper">
                            <i class="fas fa-location-dot user-input-icon"></i>
                            <select name="selPlace" id="selPlace" class="user-form-select" required>
                                <option value="">Select Place</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="user-form-grid">
                    <div class="user-form-group">
                        <label for="photo" class="user-form-label">Profile Photo</label>
                        <div class="user-file-input-wrapper">
                            <i class="fas fa-camera user-input-icon"></i>
                            <input type="file" name="photo" id="photo" class="user-form-input user-file-input" accept="image/*" required/>
                        </div>
                        <span class="user-form-hint">Upload a clear profile picture (JPEG, PNG)</span>
                    </div>

                    <div class="user-form-group">
                        <label for="proof" class="user-form-label">ID Proof</label>
                        <div class="user-file-input-wrapper">
                            <i class="fas fa-id-card user-input-icon"></i>
                            <input type="file" name="proof" id="proof" class="user-form-input user-file-input" accept="image/*,.pdf" required/>
                        </div>
                        <span class="user-form-hint">Upload government ID proof (Aadhar, License, etc.)</span>
                    </div>
                </div>

                <div class="user-form-actions">
                    <input type="submit" name="btn_submit" id="btn_submit" value="Create Account" class="btn-user-form btn-user-primary"/>
                    <input type="reset" name="btn_reset" id="btn_reset" value="Clear Form" class="btn-user-form btn-user-secondary"/>
                </div>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script>
    function getPlace(did) {
        $.ajax({
            url: "../Assets/AjaxPages/AjaxPlace.php?did=" + did,
            success: function(html) {
                $("#selPlace").html(html);
            }
        });
    }

    // Enhanced form interactions
    document.querySelectorAll('.user-form-input, .user-form-select, .user-form-textarea').forEach(element => {
        element.addEventListener('focus', function() {
            this.parentElement.style.transform = 'scale(1.02)';
        });
        
        element.addEventListener('blur', function() {
            this.parentElement.style.transform = 'scale(1)';
        });
    });

    // File input styling
    document.querySelectorAll('.user-file-input').forEach(input => {
        input.addEventListener('change', function() {
            if(this.files.length > 0) {
                this.style.borderColor = '#48bb78';
                this.style.background = '#f0fff4';
            }
        });
    });

    // Password strength indicator
    document.getElementById('txt_password').addEventListener('input', function() {
        const password = this.value;
        const strengthBar = document.getElementById('passwordStrengthBar');
        let strength = 0;
        
        if (password.length >= 8) strength += 25;
        if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength += 25;
        if (password.match(/\d/)) strength += 25;
        if (password.match(/[^a-zA-Z\d]/)) strength += 25;
        
        strengthBar.style.width = strength + '%';
        
        if (strength < 50) {
            strengthBar.style.background = '#e53e3e';
        } else if (strength < 75) {
            strengthBar.style.background = '#ed8936';
        } else {
            strengthBar.style.background = '#38a169';
        }
    });

    // Add floating animation to card
    const card = document.querySelector('.user-registration-card');
    card.style.animation = 'userFloat 4s ease-in-out infinite';
    
    // Create keyframes for floating animation
    const style = document.createElement('style');
    style.textContent = `
        @keyframes userFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }
    `;
    document.head.appendChild(style);

    // Contact number validation
    document.getElementById('txt_contact').addEventListener('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
        if (this.value.length > 10) {
            this.value = this.value.slice(0, 10);
        }
    });


document.getElementById("form1").addEventListener("submit", function (e) {
    let isValid = true;
    let name = document.getElementById("txt_name").value.trim();
    let email = document.getElementById("txt_email").value.trim();
    let password = document.getElementById("txt_password").value;
    let contact = document.getElementById("txt_contact").value.trim();
    let address = document.getElementById("txt_address").value.trim();
    let district = document.getElementById("selDistrict").value;
    let place = document.getElementById("selPlace").value;
    let photo = document.getElementById("photo").files[0];
    let proof = document.getElementById("proof").files[0];

    // Name validation (only letters and spaces)
    if (!/^[A-Za-z\s]+$/.test(name)) {
        alert("Please enter a valid name (letters and spaces only).");
        isValid = false;
    }

    // Email validation
    if (!/^\S+@\S+\.\S+$/.test(email)) {
        alert("Please enter a valid email address.");
        isValid = false;
    }

    // Password strength check
    if (password.length < 8 ||
        !/[A-Z]/.test(password) ||
        !/[a-z]/.test(password) ||
        !/[0-9]/.test(password) ||
        !/[^\w\s]/.test(password)) {
        alert("Password must be at least 8 characters and include uppercase, lowercase, number, and special character.");
        isValid = false;
    }

    // Contact number validation
    if (!/^[0-9]{10}$/.test(contact)) {
        alert("Contact number must be exactly 10 digits.");
        isValid = false;
    }

    // Address
    if (address === "") {
        alert("Address cannot be empty.");
        isValid = false;
    }

    // District and place selection
    if (district === "" || place === "") {
        alert("Please select both district and place.");
        isValid = false;
    }

    // File validation
    const allowedPhotoTypes = ["image/jpeg", "image/png", "image/jpg"];
    const allowedProofTypes = [...allowedPhotoTypes, "application/pdf"];

    if (!photo || !allowedPhotoTypes.includes(photo.type)) {
        alert("Please upload a valid profile photo (JPEG/PNG).");
        isValid = false;
    }

    if (!proof || !allowedProofTypes.includes(proof.type)) {
        alert("Please upload a valid proof document (JPEG/PNG/PDF).");
        isValid = false;
    }

    // If validation fails, prevent form submission
    if (!isValid) {
        e.preventDefault();
    }
});









    </script>
</body>
</html>