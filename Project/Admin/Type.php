<?php 
include("header.php");
include("../Assets/Connection/Connection.php");

if (isset($_POST['btn_submit'])) {
    $type = $_POST['txt_type'];
    $insqry = "INSERT INTO tbl_type(type_name) VALUES('" . $type . "')";
    if ($conn->query($insqry)) {
        ?>
        <script>
            alert("Inserted Successfully");
            window.location = "Type.php";
        </script>
        <?php
    }
}

if (isset($_GET['did'])) {
    $delqry = "DELETE FROM tbl_type WHERE type_id = '" . $_GET['did'] . "'";
    if ($conn->query($delqry)) {
        ?>
        <script>
            alert("Deleted Successfully");
            window.location = "Type.php";
        </script>
        <?php
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Type</title>
  
</head>

<body class="bg-light">

<div class="container mt-5 w-75">
    <h1 class="text-center mb-4">Type</h1>

    <!-- Type Form -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form id="form1" name="form1" method="post" action="">
                <div class="mb-3">
                    <label for="txt_type" class="form-label">Type</label>
                    <input type="text" name="txt_type" id="txt_type" class="form-control" required>
                </div>
                <div class="text-center">
                    <button type="submit" name="btn_submit" id="btn_submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Type List -->
    <div class="card shadow-sm">
        <div class="card-body">
            <h4 class="card-title mb-3">Type List</h4>
            <table class="table table-bordered table-striped text-center">
                <thead class="table-dark">
                    <tr>
                        <th>S.I</th>
                        <th>Type Name</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $i = 0;
                $select = "SELECT * FROM tbl_type";
                $res = $conn->query($select);
                while ($data = $res->fetch_assoc()) {
                    $i++;
                ?>
                    <tr>
                        <td><?php echo $i ?></td>
                        <td><?php echo $data['type_name'] ?></td>
                        <td>
                            <a href="Type.php?did=<?php echo $data['type_id'] ?>" 
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Are you sure you want to delete this type?');">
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
