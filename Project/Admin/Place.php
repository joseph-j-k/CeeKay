<?php  
include("header.php");
include("../Assets/Connection/Connection.php");

if (isset($_POST['btn_submit'])) {
    $place = $_POST['txt_place'];
    $district = $_POST['sel_district'];
    
    $insqry = "INSERT INTO tbl_place(place_name, district_id) VALUES('" . $place . "', '" . $district . "')";
    if ($conn->query($insqry)) {
        ?>
        <script>
            alert("Inserted Successfully");
            window.location = "Place.php";
        </script>
        <?php
    }
}

if (isset($_GET['did'])) {
    $delqry = "DELETE FROM tbl_place WHERE place_id ='" . $_GET['did'] . "'";
    if ($conn->query($delqry)) {
        ?>
        <script>
            alert("Deleted Successfully");
            window.location = "Place.php";
        </script>
        <?php
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Place</title>
 
</head>

<body class="bg-light">

<div class="container mt-5 w-75">
    <h1 class="text-center mb-4">Place</h1>

    <!-- Place Form -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="" method="post">
                <div class="mb-3">
                    <label for="sel_district" class="form-label">District</label>
                    <select name="sel_district" id="sel_district" class="form-select" required>
                        <option value="">Select District</option>
                        <?php 
                        $district = "SELECT * FROM tbl_district";
                        $row = $conn -> query($district);
                        while ($data = $row -> fetch_assoc()) {
                        ?>
                        <option value="<?php echo $data["district_id"] ?>">
                            <?php echo $data["district_name"] ?>
                        </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="txt_place" class="form-label">Place</label>
                    <input type="text" name="txt_place" id="txt_place" class="form-control" required>
                </div>
                <div class="text-center">
                    <button type="submit" name="btn_submit" id="btn_submit" class="btn btn-primary">Submit</button>
                    <button type="reset" class="btn btn-secondary">Clear</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Place List -->
    <div class="card shadow-sm">
        <div class="card-body">
            <h4 class="card-title mb-3">Place List</h4>
            <table class="table table-bordered table-striped text-center">
                <thead class="table-dark">
                    <tr>
                        <th>Sl No</th>
                        <th>District</th>
                        <th>Place</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php 
                $i = 0;
                $selectQry = "SELECT * FROM tbl_place p INNER JOIN tbl_district d ON d.district_id = p.district_id";
                $row = $conn -> query($selectQry);
                while ($data = $row -> fetch_assoc()) {
                    $i++;
                ?>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $data["district_name"]; ?></td>
                        <td><?php echo $data["place_name"]; ?></td>
                        <td>
                            <a href="Place.php?did=<?php echo $data["place_id"]; ?>" 
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Are you sure you want to delete this place?');">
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
