<?php
include("header.php");
include("../Assets/Connection/Connection.php");

if (isset($_POST['btn_submit'])) {
    $name = $_POST['txt_brand'];

    $insertQuery = "INSERT INTO tbl_brand(brand_name) VALUES('" . $name . "')";
    if ($conn->query($insertQuery)) {
        ?>
        <script>
            alert("Inserted Successfully");
            window.location = "Brand.php";
        </script>
        <?php
    }
}

if (isset($_GET['did'])) {
    $delqry = "DELETE FROM tbl_brand WHERE brand_id='" . $_GET['did'] . "'";
    if ($conn->query($delqry)) {
        ?>
        <script>
            alert("Deleted Successfully");
            window.location = "Brand.php";
        </script>
        <?php
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Brand</title>

</head>
<body class="bg-light">

<div class="container mt-5 w-75">
    <h1 class="text-center mb-4">Brand</h1>

    <!-- Brand Form -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="post" action="">
                <div class="mb-3">
                    <label for="txt_brand" class="form-label">Brand Name</label>
                    <input type="text" class="form-control" name="txt_brand" id="txt_brand" required>
                </div>
                <div class="text-center">
                    <button type="submit" name="btn_submit" class="btn btn-primary">Submit</button>
                    <button type="reset" name="btn_cancel" class="btn btn-secondary">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Brand List -->
    <div class="card shadow-sm">
        <div class="card-body">
            <h4 class="card-title mb-3">Brand List</h4>
            <table class="table table-striped table-bordered text-center">
                <thead class="table-dark">
                    <tr>
                        <th>S.I</th>
                        <th>Brand Name</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $i = 0;
                $select = "SELECT * FROM tbl_brand";
                $res = $conn->query($select);
                while ($data = $res->fetch_assoc()) {
                    $i++;
                    ?>
                    <tr>
                        <td><?php echo $i ?></td>
                        <td><?php echo $data['brand_name'] ?></td>
                        <td>
                            <a href="Brand.php?did=<?php echo $data['brand_id'] ?>" 
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Are you sure you want to delete this brand?');">
                               Delete
                            </a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>

<?php include("footer.php"); ?>
