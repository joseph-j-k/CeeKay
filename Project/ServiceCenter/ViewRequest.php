<?php
include("../Assets/Connection/Connection.php");
include('Head.php');
session_start();

if(isset($_GET["status"])) {
    $updateQury = "UPDATE tbl_servicerequest SET request_status = '".$_GET["status"]."' WHERE request_id = '".$_GET["rid"]."'";
    if($conn->query($updateQury)) {
        ?>
        <script>
            alert("Status updated successfully");
            window.location = "ViewRequest.php";
        </script>
        <?php
    }
}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta charset="utf-8" />
<title>Service Request</title>

<style>
.service-request-page {
    background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
    min-height: 100vh;
    padding: 40px 20px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #e0e0e0;
}

.service-request-page h1 {
    color: #90ee90;
    text-align: center;
    margin-bottom: 30px;
}

.service-request-page table {
    background-color: #2a2a2a;
    color: #e0e0e0;
    border-collapse: separate;
    border-spacing: 0;
    width: 90%;
    margin: auto;
    border-radius: 12px;
    box-shadow: 0 0 15px rgba(0,0,0,0.7);
    overflow: hidden;
}

.service-request-page th,
.service-request-page td {
    padding: 12px 15px;
    text-align: center;
    border-bottom: 1px solid #404040;
}

.service-request-page th {
    background: linear-gradient(135deg, #151515, #2d2d2d);
    font-weight: 600;
    font-size: 14px;
}

.service-request-page tr:nth-child(even) {
    background-color: #252525;
}

.service-request-page tr:hover {
    background-color: #333;
}

.service-request-page a {
    color: #90ee90;
    font-weight: 600;
    text-decoration: none;
    padding: 4px 10px;
    border-radius: 6px;
    border: 1px solid #90ee90;
    transition: background-color 0.3s ease;
}

.service-request-page a:hover {
    background-color: #90ee90;
    color: #1a1a1a;
}

.service-request-page span {
    display: block;
    color: #ffc107;
    font-weight: 500;
    margin-bottom: 8px;
}

.service-request-page img {
    border: 2px solid #444;
    border-radius: 5px;
    width: 100px;
    height: 100px;
    object-fit: cover;
}

@media (max-width: 768px) {
    .service-request-page table {
        width: 100%;
    }
    .service-request-page th,
    .service-request-page td {
        padding: 10px;
        font-size: 13px;
    }
    .service-request-page img {
        width: 80px;
        height: 80px;
    }
}
</style>

</head>
<body>
<div class="service-request-page">
    <h1>Service Request</h1>
    <form action="" method="post" name="form1" id="form1">
        <table>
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
                                  WHERE s.center_id='".$_SESSION['cid']."'";
                $resultService = $conn->query($selectService);
                while($rowService = $resultService->fetch_assoc()) {
                    $i++;
            ?>
            <tr>
                <td><?php echo $i ?></td>
                <td><?php echo htmlspecialchars($rowService["user_name"]) ?></td>
                <td><?php echo htmlspecialchars($rowService["center_name"]) ?></td>
                <td><img src="../Assets/Files/ServiceProduct/Photo/<?php echo htmlspecialchars($rowService["request_photo"]) ?>" alt="Request Photo" /></td>
                <td><?php echo htmlspecialchars($rowService["request_details"]) ?></td>
                <td>
                    <?php 
                        $status = $rowService["request_status"];
                        if($status == 1) {
                            echo '<span>Request</span><a href="ViewRequest.php?rid='.$rowService["request_id"].'&status=2">Received</a>';
                        } elseif($status == 2) {
                            echo '<span>Received</span><a href="ViewRequest.php?rid='.$rowService["request_id"].'&status=3">Diagnosing</a>';
                        } elseif($status == 3) {
                            echo '<span>Diagnosing</span><a href="ViewRequest.php?rid='.$rowService["request_id"].'&status=4">In Progress</a>';
                        } elseif($status == 4) {
                            echo '<span>In Progress</span><a href="ViewRequest.php?rid='.$rowService["request_id"].'&status=5">Completed</a>';
                        } elseif($status == 5) {
                            echo '<span>Completed</span><a href="ViewRequest.php?rid='.$rowService["request_id"].'&status=6">Ready to Dispatch</a>';
                        } elseif($status == 6) {
                            echo '<span>Ready to Dispatch</span>';
                        }
                    ?>
                </td>
            </tr>
            <?php } ?>
        </table>
    </form>
</div>
<?php include('Foot.php');?>

