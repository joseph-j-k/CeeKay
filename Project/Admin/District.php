<?php
include("header.php");
include("../Assets/Connection/Connection.php");

if (isset($_POST['btn_submit'])) {
    $district = $_POST['txt_name'];

    $insqry = "INSERT INTO tbl_district(district_name) VALUES('" . $district . "')";
    if ($conn->query($insqry)) {
        ?>
        <script>
            alert("Inserted Successfully");
            window.location = "District.php";
        </script>
        <?php
    }
}

if (isset($_GET['did'])) {
    $delqry = "DELETE FROM tbl_district WHERE district_id='" . $_GET['did'] . "'";
    if ($conn->query($delqry)) {
        ?>
        <script>
            alert("Deleted Successfully");
            window.location = "District.php";
        </script>
        <?php
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>District</title>
    
</head>

<body class="bg-light">

<div class="container mt-5 w-75">
    <h2 class="text-center mb-4">District</h2>

    <!-- District Form -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="" method="post">
                <div class="mb-3">
                    <label for="txt_name" class="form-label">District Name</label>
                    <input type="text" name="txt_name" id="txt_name" class="form-control" required>
                </div>
                <div class="text-center">
                    <button type="submit" name="btn_submit" id="btn_submit" class="btn btn-primary">Submit</button>
                    <button type="reset" name="btn_clear" id="btn_clear" class="btn btn-secondary">Clear</button>
                </div>
            </form>
        </div>
    </div>

    <!-- District List -->
    <div class="card shadow-sm">
        <div class="card-body">
            <h4 class="card-title mb-3">District List</h4>
            <table class="table table-striped table-bordered text-center">
                <thead class="table-dark">
                    <tr>
                        <th>SL No</th>
                        <th>District</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $i = 0;
                $select = "SELECT * FROM tbl_district";
                $res = $conn->query($select);
                while ($data = $res->fetch_assoc()) {
                    $i++;
                    ?>
                    <tr>
                        <td><?php echo $i ?></td>
                        <td><?php echo $data['district_name'] ?></td>
                        <td>
                            <a href="District.php?did=<?php echo $data['district_id'] ?>"
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Are you sure you want to delete this district?');">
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

<?php
include("footer.php");
?>
