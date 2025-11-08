<?php
include("header.php");
include("../Assets/Connection/Connection.php");

// ✅ Accept Seller
if (isset($_GET['accept_id'])) {
    $id = $_GET['accept_id'];
    $update = "UPDATE tbl_seller SET seller_status = 1 WHERE seller_id = $id";
    mysqli_query($conn, $update);
    header("Location: SellerVerification.php");
}

// ❌ Reject Seller
if (isset($_GET['reject_id'])) {
    $id = $_GET['reject_id'];
    $update = "UPDATE tbl_seller SET seller_status = 2 WHERE seller_id = $id";
    mysqli_query($conn, $update);
    header("Location: SellerVerification.php");
}

// 📋 View Sellers
$sel = "SELECT * FROM tbl_seller";
$result = mysqli_query($conn, $sel);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Verification</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }
        table {
            width: 100%;
            background: #fff;
            border-collapse: collapse;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }
        th {
            background-color: #007BFF;
            color: white;
        }
        a.button {
            text-decoration: none;
            color: white;
            padding: 6px 12px;
            border-radius: 5px;
            display: inline-block;
            margin: 5px;
        }
        .accept {
            background: green;
        }
        .reject {
            background: red;
        }
    </style>
</head>
<body>

<h2 align="center">📋 Seller Verification</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Seller Name</th>
        <th>Email</th>
        <th>Contact</th>
        <th>Address</th>
        <th>Photo</th>
        <th>Proof</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

    <?php while ($row = mysqli_fetch_array($result)) { ?>
    <tr>
        <td><?php echo $row['seller_id']; ?></td>
        <td><?php echo $row['seller_name']; ?></td>
        <td><?php echo $row['seller_email']; ?></td>
        <td><?php echo $row['seller_contact']; ?></td>
        <td><?php echo $row['seller_address']; ?></td>
        <td><img src="../Assets/Files/Seller/Photo/<?php echo $row['seller_photo']; ?>" width="80" height="80"></td>
        <td><img src="../Assets/Files/Seller/Proof/<?php echo $row['seller_proof']; ?>" width="80" height="80"></td>

        <td>
            <?php
            if ($row['seller_status'] == 0) echo "Pending";
            elseif ($row['seller_status'] == 1) echo "Accepted";
            else echo "Rejected";
            ?>
        </td>

        <td>
            <?php if ($row['seller_status'] == 0) { ?>
                <a href="SellerVerification.php?accept_id=<?php echo $row['seller_id']; ?>" class="button accept" style="margin-right:10px;">Accept</a>
                <a href="SellerVerification.php?reject_id=<?php echo $row['seller_id']; ?>" class="button reject">Reject</a>
            <?php } elseif ($row['seller_status'] == 1) { ?>
                ✅ Accepted
            <?php } else { ?>
                ❌ Rejected
            <?php } ?>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>


<?php
include("footer.php");
?>
