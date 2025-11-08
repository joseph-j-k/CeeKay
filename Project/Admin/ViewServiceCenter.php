<?php
include("header.php");
include("../Assets/Connection/Connection.php");

// 🗑 Delete Service Center
if (isset($_GET['del_id'])) {
    $id = $_GET['del_id'];
    $delQry = "DELETE FROM tbl_servicecenter WHERE center_id = $id";
    mysqli_query($conn, $delQry);
    header("Location: ViewServiceCenter.php");
}

// 📋 Fetch All Service Centers with Brand and Place
$qry = "SELECT c.*, b.brand_name, p.place_name 
        FROM tbl_servicecenter c
        INNER JOIN tbl_brand b ON c.brand_id = b.brand_id
        INNER JOIN tbl_place p ON c.place_id = p.place_id";
$result = mysqli_query($conn, $qry);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Service Centers</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }
        h2 {
            color: #333;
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
        .delete {
            background: red;
        }
    </style>
</head>
<body>

<h2>🏢 View Service Centers</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Center Name</th>
        <th>Brand</th>
        <th>Place</th>
        <th>Email</th>
        <th>Password</th>
        <th>Action</th>
    </tr>

    <?php while ($row = mysqli_fetch_array($result)) { ?>
    <tr>
        <td><?php echo $row['center_id']; ?></td>
        <td><?php echo $row['center_name']; ?></td>
        <td><?php echo $row['brand_name']; ?></td>
        <td><?php echo $row['place_name']; ?></td>
        <td><?php echo $row['center_email']; ?></td>
        <td><?php echo $row['center_password']; ?></td>
        <td>
            <a href="ViewServiceCenter.php?del_id=<?php echo $row['center_id']; ?>" class="button delete" onclick="return confirm('Are you sure you want to delete this service center?')">Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>

<?php
include("footer.php");
?>
