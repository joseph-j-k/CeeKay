<?php
include("../Assets/Connection/Connection.php");
session_start();
include('Head.php');

if(isset($_POST['btn_submit'])){
  $date = $_POST["txtDate"];
  $service=$_POST["sel_service"];
  $detail=$_POST["txt_details"];
  $photo=$_FILES["file_photo"]["name"];
  $temp=$_FILES["file_photo"]["tmp_name"];
  move_uploaded_file($temp,'../Assets/Files/ServiceProduct/Photo/'.$photo);
  $insertQuery="INSERT INTO tbl_servicerequest(request_date, request_photo, request_details, user_id, request_status, center_id) VALUES('".$date."', '".$photo."', '".$detail."', '".$_SESSION['uid']."', 1, '".  $service."')";
  if($conn->query($insertQuery)){
    ?>
    <script>
      alert("Request Made Successfully");
      window.location="Servicerequest.php";
    </script>
    <?php
  }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>Service Request</title>
<style>
.service-request-page {
    background: linear-gradient(135deg, #1a1a1a, #2d2d2d);
    min-height: 100vh;
    padding: 40px 20px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.service-form-container {
    max-width: 600px;
    margin: 0 auto;
    background: #2a2a2a;
    border-radius: 15px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.4);
    overflow: hidden;
    padding: 40px;
    animation: fadeInUp 0.5s ease-out;
}

@keyframes fadeInUp {
    from {opacity: 0; transform: translateY(30px);}
    to {opacity: 1; transform: translateY(0);}
}

.service-request-page h1 {
    text-align: center;
    color: #fff;
    font-size: 32px;
    text-transform: uppercase;
    font-weight: 600;
    border-bottom: 2px solid #404040;
    padding-bottom: 10px;
    margin-bottom: 30px;
    letter-spacing: 2px;
}

.service-form-container table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 15px;
}

.service-form-container td {
    color: #e0e0e0;
    font-size: 14px;
    font-weight: 500;
    padding: 8px;
}

.service-form-container td:first-child {
    width: 35%;
    text-align: right;
    color: #fff;
    text-transform: uppercase;
    font-size: 12px;
    padding-right: 20px;
}

.service-form-container input[type="text"],
.service-form-container input[type="file"],
.service-form-container input[type="date"],
.service-form-container select {
    width: 100%;
    padding: 12px 15px;
    background: #1a1a1a;
    border: 1px solid #404040;
    border-radius: 6px;
    color: #fff;
    font-size: 14px;
    transition: 0.3s all ease;
}

.service-form-container input:focus,
.service-form-container select:focus {
    outline: none;
    border-color: #666;
    background: #222;
    box-shadow: 0 0 0 3px rgba(255,255,255,0.1);
}

.service-form-container input[type="file"]::file-selector-button {
    background: #404040;
    color: #ffffff;
    border: none;
    padding: 8px 16px;
    border-radius: 4px;
    cursor: pointer;
    margin-right: 10px;
    transition: background 0.3s ease;
}

.service-form-container input[type="file"]::file-selector-button:hover {
    background: #555555;
}

.service-form-container input[type="submit"],
.service-form-container input[type="reset"] {
    background: linear-gradient(135deg, #4a4a4a, #2d2d2d);
    color: #fff;
    border: 1px solid #555;
    padding: 12px 40px;
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 16px;
    text-transform: uppercase;
    margin: 5px;
}

.service-form-container input[type="submit"]:hover,
.service-form-container input[type="reset"]:hover {
    background: linear-gradient(135deg, #5a5a5a, #3d3d3d);
    box-shadow: 0 4px 15px rgba(255,255,255,0.1);
    transform: translateY(-2px);
}

.service-table {
    width: 90%;
    margin: 40px auto;
    border-collapse: collapse;
    background: #2a2a2a;
    color: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
}

.service-table th, .service-table td {
    padding: 12px 15px;
    border-bottom: 1px solid #404040;
    text-align: center;
}

.service-table th {
    background: linear-gradient(135deg, #1a1a1a, #2d2d2d);
    text-transform: uppercase;
    font-size: 13px;
    letter-spacing: 1px;
}

.service-table tr:hover {
    background: #333333;
    transition: 0.3s ease;
}

@media (max-width: 768px) {
    .service-form-container td:first-child {text-align: left;}
    .service-form-container td {display: block; width: 100%;}
    .service-form-container input[type="submit"],
    .service-form-container input[type="reset"] {width: 100%;}
}
</style>
</head>

<body>
<div class="service-request-page">
    <div class="service-form-container">
        <h1>Service Request</h1>
        <form action="" method="post" enctype="multipart/form-data" name="form1" id="form1">
            <table>
                <tr>
                    <td>Choose Service Center</td>
                    <td>
                        <select name="sel_service" id="sel_service" required>
                            <option value="">Select</option>
                            <?php
                                $selQuery="SELECT s.* FROM tbl_servicecenter s 
                                           INNER JOIN tbl_user u ON u.place_id = s.place_id 
                                           WHERE u.user_id='".$_SESSION['uid']."'";
                                $data=$conn->query($selQuery);
                                while($row=$data->fetch_assoc()){
                            ?>
                            <option value="<?php echo $row["center_id"] ?>"><?php echo $row["center_name"] ?></option>
                            <?php } ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Details</td>
                    <td><input type="text" name="txt_details" id="txt_details" required/></td>
                </tr>
                <tr>
                    <td>Photo Proof</td>
                    <td><input type="file" name="file_photo" id="file_photo" required/></td>
                </tr>
                <tr>
                    <td>Booking Date</td>
                    <td><input type="date" name="txtDate" id="txtDate" required/></td>
                </tr>
                <tr>
                    <td colspan="2" align="center">
                        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
                        <input type="reset" name="btn_reset" id="btn_reset" value="Reset" />
                    </td>
                </tr>
            </table>
        </form>
    </div>

    <table class="service-table">
        <tr>
            <th>SLNO</th>
            <th>User</th>
            <th>Center</th>
            <th>Photo</th>
            <th>Request Details</th>
            <th>Status</th>
        </tr>
        <?php 
        $i=0;
        $selectService = "SELECT * FROM tbl_servicerequest r 
                          INNER JOIN tbl_user u ON u.user_id = r.user_id 
                          INNER JOIN tbl_servicecenter s ON s.center_id = r.center_id  
                          WHERE r.user_id = '".$_SESSION["uid"]."'";
        $resultService = $conn->query($selectService);
        while($rowService = $resultService->fetch_assoc()){
            $i++;
        ?>
        <tr>
            <td><?php echo $i ?></td>
            <td><?php echo $rowService["user_name"] ?></td>
            <td><?php echo $rowService["center_name"] ?></td>
            <td><img src="../Assets/Files/ServiceProduct/Photo/<?php echo $rowService["request_photo"] ?>" width="100" height="100" /></td>
            <td><?php echo $rowService["request_details"] ?></td>
            <td>
                <?php 
                    $status = $rowService["request_status"];
                    if($status == 1) echo "<span>Request</span>";
                    elseif($status == 2) echo "<span>Received</span>";
                    elseif($status == 3) echo "<span>Diagnosing</span>";
                    elseif($status == 4) echo "<span>In Progress</span>";
                    elseif($status == 5) echo "<span>Completed</span>";
                    elseif($status == 6) {
                        // Get the request_date from the current row
                        $requestDate = $rowService["request_date"];
                        
                        // Calculate 14 days after request_date
                        $collectDate = date('Y-m-d', strtotime($requestDate . ' +14 days'));
                        
                        // Display formatted message
                        echo "<span style='color: #00ff7f; font-weight: 600;'>Ready to Dispatch, Please Collect on <br><span style='color: #ffd700;'>$collectDate</span></span>";
                    }
                ?>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
<?php include("Foot.php"); ?>
</body>
</html>
