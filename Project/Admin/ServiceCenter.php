<?php
include("header.php");
include("../Assets/Connection/Connection.php"); 

if(isset($_POST["btn_submit"])) {
    $name = $_POST["txt_name"];
    $place = $_POST["sel_place"];
    $brand = $_POST["sel_brand"];
    $email = $_POST["txt_email"];
    $password = $_POST["txt_password"];

    $insertQuery = "INSERT INTO tbl_servicecenter(center_name, brand_id, place_id, center_email, center_password) 
                    VALUES('$name', '$brand', '$place', '$email', '$password')";
    if($conn->query($insertQuery)) {
        ?>
        <script>
            alert("Service Center Inserted Successfully");
            window.location = "ViewServiceCenter.php";
        </script>
        <?php
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Service Center</title>

</head>
<body class="bg-light">

<div class="container mt-5 w-50">
    <h2 class="text-center mb-4">Add Service Center</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="post" action="">
                <div class="mb-3">
                    <label for="txt_name" class="form-label">Name</label>
                    <input type="text" name="txt_name" id="txt_name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="txt_email" class="form-label">Email</label>
                    <input type="email" name="txt_email" id="txt_email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="txt_password" class="form-label">Password</label>
                    <input type="text" name="txt_password" id="txt_password" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="sel_brand" class="form-label">Brand</label>
                    <select name="sel_brand" id="sel_brand" class="form-select" required>
                        <option value="">Select Brand</option>
                        <?php
                        $selQuery = "SELECT * FROM tbl_brand";
                        $data = $conn->query($selQuery);
                        while($row = $data->fetch_assoc()) {
                        ?>
                        <option value="<?php echo $row["brand_id"] ?>"><?php echo $row["brand_name"] ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="sel_district" class="form-label">District</label>
                    <select name="sel_district" id="sel_district" class="form-select" onChange="getPlace(this.value)" required>
                        <option value="">Select District</option>
                        <?php
                        $selQuery = "SELECT * FROM tbl_district";
                        $data = $conn->query($selQuery);
                        while($row = $data->fetch_assoc()) {
                        ?>
                        <option value="<?php echo $row["district_id"] ?>"><?php echo $row["district_name"] ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="selPlace" class="form-label">Place</label>
                    <select name="sel_place" id="selPlace" class="form-select" required>
                        <option value="">--Select Place--</option>
                    </select>
                </div>

                <div class="text-center">
                    <button type="submit" name="btn_submit" class="btn btn-primary">Submit</button>
                    <button type="reset" class="btn btn-secondary">Reset</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- jQuery for AJAX -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js" 
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script>
function getPlace(did) {
    $.ajax({
        url: "../Assets/Ajaxpages/Ajaxplace.php?did=" + did,
        success: function(html){
            $("#selPlace").html(html);
        }
    });
}
</script>

</body>
</html>

<?php
include("footer.php");
?>
