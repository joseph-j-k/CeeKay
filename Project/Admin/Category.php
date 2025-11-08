<?php
include("header.php");
include("../Assets/Connection/Connection.php");

if(isset($_POST['btn_submit'])) {
    $category = $_POST['txt_category'];
    $hid = $_POST["hidden_id"];

    if($hid == "") {
        $insqry = "INSERT INTO tbl_category(category_name) VALUES('" . $category . "')";
        if($conn->query($insqry)) {
            ?>
            <script>
                alert("Inserted Successfully");
                window.location = "Category.php";
            </script>
            <?php
        }
    } else {
        $updateQuery = "UPDATE tbl_category SET category_name = '" . $category . "' WHERE category_id = '" . $hid . "'";
        if($conn->query($updateQuery)) {
            ?>
            <script>
                alert("Updated Successfully");
                window.location = "Category.php";
            </script>
            <?php
        }
    }
}

if(isset($_GET['did'])) {
    $delqry = "DELETE FROM tbl_category WHERE category_id='" . $_GET['did'] . "'";
    if($conn->query($delqry)) {
        ?>
        <script>
            alert("Deleted Successfully");
            window.location = "Category.php";
        </script>
        <?php
    }
}

$id = "";
$name = "";
if(isset($_GET["eid"])) {
    $selectQuery = "SELECT * FROM tbl_category WHERE category_id = '" . $_GET["eid"] . "'";
    $data = $conn->query($selectQuery);
    if($row = $data->fetch_assoc()) {
        $id = $row["category_id"];
        $name = $row["category_name"];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Category</title>

</head>
<body class="bg-light">

<div class="container mt-5 w-75">
    <h2 class="text-center mb-4">Category</h2>

    <!-- Category Form -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="" method="post">
                <input type="hidden" name="hidden_id" value="<?php echo $id; ?>">
                <div class="mb-3">
                    <label for="txt_category" class="form-label">Category Name</label>
                    <input type="text" name="txt_category" id="txt_category" class="form-control" value="<?php echo $name; ?>" required>
                </div>
                <div class="text-center">
                    <button type="submit" name="btn_submit" class="btn btn-primary">
                        <?php echo $id == "" ? "Submit" : "Update"; ?>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Category List -->
    <div class="card shadow-sm">
        <div class="card-body">
            <h4 class="card-title mb-3">Category Details</h4>
            <table class="table table-bordered table-striped text-center">
                <thead class="table-dark">
                    <tr>
                        <th>SL No</th>
                        <th>Category</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $i = 0;
                $select = "SELECT * FROM tbl_category";
                $res = $conn->query($select);
                while($data = $res->fetch_assoc()) {
                    $i++;
                ?>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $data['category_name']; ?></td>
                        <td>
                            <a href="Category.php?eid=<?php echo $data['category_id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="Category.php?did=<?php echo $data['category_id']; ?>" 
                               class="btn btn-sm btn-danger" 
                               onclick="return confirm('Are you sure you want to delete this category?');">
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
