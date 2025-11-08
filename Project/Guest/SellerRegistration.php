<?php 
include("../Assets/Connection/Connection.php");

if(isset($_POST["btn_submit"])) {
    $name = $_POST["txt_name"];
    $email = $_POST["txt_email"];
    $password = $_POST["txt_password"];
    $contact = $_POST["txt_contact"];
    $address = $_POST["txt_address"];
    $district = $_POST["selDistrict"];
    $place = $_POST["selPlace"];

    $photo = $_FILES["photo"]["name"];
    $temp = $_FILES["photo"]["tmp_name"];
    move_uploaded_file($temp,'../Assets/Files/Seller/Photo/'.$photo);

    $proof = $_FILES["proof"]["name"];
    $temp = $_FILES["proof"]["tmp_name"];
    move_uploaded_file($temp,'../Assets/Files/Seller/Proof/'.$proof);

    $insertQuery = "INSERT INTO tbl_seller (seller_name, seller_email, seller_password, seller_address, seller_contact, seller_photo, seller_proof, place_id) 
                    VALUES ('$name', '$email', '$password', '$address', '$contact', '$photo', '$proof', '$place')";
    if($conn->query($insertQuery)) {
        echo "<script>alert('Registration Successful'); window.location='SellerRegistration.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Seller Registration - SAervice</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
/* 🌈 Background */
body {
    background: linear-gradient(120deg, #08452e, #2e8b57, #3cb371);
    background-size: 300% 300%;
    animation: gradientShift 10s ease infinite;
    font-family: "Poppins", sans-serif;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0;
}

@keyframes gradientShift {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* 🧭 Card Container */
.registration-card {
    width: 100%;
    max-width: 800px;
    background: rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    padding: 40px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    border: 1px solid rgba(255,255,255,0.2);
    color: #fff;
    transition: transform 0.3s ease;
}
.registration-card:hover {
    transform: translateY(-6px);
}

/* ✨ Header */
h1 {
    text-align: center;
    font-size: 32px;
    margin-bottom: 10px;
    color: #fff;
}
p {
    text-align: center;
    color: #d1d5db;
    margin-bottom: 30px;
}

/* 🔲 Form Grid */
.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 25px;
}
.form-group {
    display: flex;
    flex-direction: column;
}
label {
    font-weight: 600;
    color: #f0f0f0;
    margin-bottom: 6px;
}
input, select, textarea {
    padding: 14px 16px;
    border-radius: 10px;
    border: none;
    background: rgba(255,255,255,0.9);
    font-size: 15px;
    transition: 0.3s;
}
input:focus, select:focus, textarea:focus {
    outline: none;
    box-shadow: 0 0 8px rgba(50,205,50,0.6);
    transform: scale(1.02);
}

/* 🧾 Textarea */
textarea {
    resize: vertical;
    min-height: 100px;
}

/* 📸 File Inputs */
input[type="file"] {
    border: 2px dashed #a5d6a7;
    background: rgba(255,255,255,0.8);
    cursor: pointer;
}
input[type="file"]:hover {
    border-color: #43a047;
}

/* 🟩 Buttons */
button {
    width: 100%;
    padding: 14px;
    border-radius: 10px;
    border: none;
    font-weight: 600;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
    letter-spacing: 0.5px;
}
.btn-primary {
    background: linear-gradient(135deg, #1b5e20, #43a047);
    color: white;
    margin-top: 15px;
}
.btn-primary:hover {
    background: linear-gradient(135deg, #2e7d32, #4caf50);
    transform: translateY(-2px);
    box-shadow: 0 8px 15px rgba(72, 187, 120, 0.3);
}
.btn-secondary {
    background: rgba(255,255,255,0.85);
    color: #2e7d32;
    border: 1px solid #c8e6c9;
    margin-top: 10px;
}
.btn-secondary:hover {
    background: #f1f8e9;
}

/* 📱 Responsive */
@media (max-width: 768px) {
    .form-grid { grid-template-columns: 1fr; }
    .registration-card { padding: 25px; }
}
</style>
</head>

<body>
    <div class="registration-card">
        <h1><i class="fas fa-store"></i> Become a Seller</h1>
        <p>Join <strong>SAervice</strong> and grow your business effortlessly</p>

        <form method="post" enctype="multipart/form-data" id="form1">
            <div class="form-grid">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="txt_name" required placeholder="John Doe">
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="txt_email" required placeholder="john@example.com">
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="txt_password" required minlength="6" placeholder="At least 6 characters">
                </div>
                <div class="form-group">
                    <label>Contact Number</label>
                    <input type="text" name="txt_contact" required pattern="[0-9]{10}" placeholder="10-digit mobile number">
                </div>
            </div>

            <div class="form-group">
                <label>Business Address</label>
                <textarea name="txt_address" required placeholder="Enter your complete business address"></textarea>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label>District</label>
                    <select name="selDistrict" id="selDistrict" onchange="getPlace(this.value)" required>
                        <option value="">Select District</option>
                        <?php 
                        $selectQry ="SELECT * FROM tbl_district";
                        $row = $conn->query($selectQry);
                        while($data = $row->fetch_assoc()) {
                            echo "<option value='{$data['district_id']}'>{$data['district_name']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Place</label>
                    <select name="selPlace" id="selPlace" required>
                        <option value="">Select Place</option>
                    </select>
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label>Profile Photo</label>
                    <input type="file" name="photo" accept="image/*" required>
                </div>
                <div class="form-group">
                    <label>Business Proof</label>
                    <input type="file" name="proof" accept="image/*,.pdf" required>
                </div>
            </div>

            <button type="submit" name="btn_submit" class="btn-primary">
                <i class="fas fa-user-plus"></i> Create Seller Account
            </button>
            <button type="reset" class="btn-secondary">
                <i class="fas fa-rotate-left"></i> Clear Form
            </button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
    function getPlace(did) {
        if(did) {
            $.ajax({
                url: "../Assets/AjaxPages/AjaxPlace.php?did=" + did,
                success: function(html) {
                    $("#selPlace").html(html);
                },
                error: function() {
                    alert("Error loading places. Please check the server connection or file path.");
                }
            });
        } else {
            $("#selPlace").html('<option value="">Select Place</option>');
        }
    }
    </script>
</body>
</html>
