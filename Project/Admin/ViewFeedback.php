<?php 
session_start(); 
include("../Assets/Connection/Connection.php"); 
include("header.php");
?>  

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Feedback</title>

<style>
    /* === Dark Theme for View Feedback Page === */
    body {
        background-color: #ffffffff;
        color: #fff8f8ff;
        font-family: Arial, sans-serif;
    }

    .container {
        padding: 20px;
    }

    h1, .card-title {
        color: black;
        text-align: center;
    }

    .card {
        background-color: #ffffffff;
        border: 1px solid #333;
        box-shadow: 0 0 10px rgba(255,255,255,0.05);
    }

    .card-header {
        background-color: #ffffffff;
        border-bottom: 1px solid #333;
    }

    .card-body {
        background-color: #ffffffff;
    }

    .table {
        background-color: #1a1a1a;
        color: #ffffffff;
    }

    .table thead {
        background-color: #2b2b2b;
    }

    .table thead th {
        color: #ffffff;
        border-color: #444;
    }

    .table-striped tbody tr:nth-of-type(odd) {
        background-color: #ffffffff;
    }

    .table-striped tbody tr:nth-of-type(even) {
        background-color: #a3a0a0ff;
    }


    .text-start {
        text-align: left !important;
    }

    .text-center {
        text-align: center !important;
    }
</style>





</head>

<body>
    <div class="container mt-5">
        
        <!-- Feedback Table -->
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0" style="font-size: 30px; font-weight: 700">View Feedbacks</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr class="text-center">
                                        <th>Sl No</th>
                                        <th>User Name</th>
                                        <th>Feedback</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php  
                                    $selqry = "select * from tbl_feedback f inner join tbl_user u on u.user_id=f.user_id"; 
                                    $res = $conn->query($selqry); 
                                    $i = 0; 
                                    
                                    if($res->num_rows > 0) {
                                        while($row = $res->fetch_assoc()) { 
                                            $i++; 
                                            ?>
                                            <tr class="text-center"> 
                                                <td><?php echo $i;?></td>
                                                <td><?php echo $row["user_name"] ?></td>
                                                <td class="text-start"><?php echo $row["feedback_content"] ?></td>
                                            </tr>
                                            <?php 
                                        }
                                    } else {
                                        ?>
                                        <tr>
                                            <td colspan="3" class="text-center text-muted">No feedbacks found</td>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php
include("footer.php");?>

