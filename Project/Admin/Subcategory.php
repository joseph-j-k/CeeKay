<?php 
include("header.php");
include("../Assets/Connection/Connection.php");
 
if(isset($_POST["btn_submit"])) {
    $category = $_POST["sel_category"];
    $subcategory = $_POST["txt_subcategory"];
    $hid = $_POST["txthidden"];
    
    if ($hid == "") {
        $insertquery = "insert into tbl_subcategory(category_id,subcategory_name) values('". $category ."','".$subcategory."')";
        
        if($conn->query($insertquery)) {
            ?>
            <script>
            alert("Inserted");
            window.location="Subcategory.php";
            </script>
            <?php
        }
    } else {
        $UpQry = " update tbl_subcategory set category_id='".$category."',subcategory_name='".$subcategory."'
         where subcategory_id='".$hid."'";
        if($conn->query($UpQry)) {
            ?>
            <script>
            alert("Updated");
            window.location="Subcategory.php";
            </script>
            <?php
        }
    }
}

if(isset($_GET['did'])) {
    $delQuery = "delete from tbl_subcategory where subcategory_id='".$_GET['did']."'";
    if($conn->query($delQuery)) {
        ?>
        <script>
        alert("Deleted");
        window.location="Subcategory.php";
        </script>
        <?php
    }
}

$subcategory_id = "";
$subcategory_name = "";
$category_id = "";

if(isset($_GET['eid'])) {
    $selQry = "select * from tbl_subcategory where subcategory_id='".$_GET["eid"]."'";
    $row = $conn->query($selQry);
    $data = $row->fetch_assoc();
    $subcategory_id = $data['subcategory_id'];
    $category_id = $data["category_id"];
    $subcategory_name = $data["subcategory_name"];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subcategory Management</title>
    
</head>

<body>
    <div class="container mt-5">
        <h1 class="text-center mb-4">Subcategory Management</h1>
        
        <!-- Subcategory Form -->
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0"><?php echo $subcategory_id ? 'Edit Subcategory' : 'Add New Subcategory'; ?></h5>
                    </div>
                    <div class="card-body">
                        <form id="form1" name="form1" method="post" action="">
                            <input type="hidden" name="txthidden" value="<?php echo $subcategory_id ?>"/>
                            
                            <div class="mb-3">
                                <label for="sel_category" class="form-label">Category</label>
                                <select name="sel_category" id="sel_category" class="form-select" required>
                                    <option value="">Select Category</option>
                                    <?php 
                                    $selectCategory = "select * from tbl_category";
                                    $row = $conn -> query($selectCategory);
                                    while($data = $row -> fetch_assoc()) {
                                        ?>
                                        <option <?php if($category_id == $data["category_id"]) { echo "selected"; } ?> 
                                                value="<?php echo $data["category_id"] ?>">
                                            <?php echo $data["category_name"] ?>
                                        </option>
                                        <?php 
                                    } 
                                    ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="txt_subcategory" class="form-label">Subcategory Name</label>
                                <input type="text" class="form-control" name="txt_subcategory" id="txt_subcategory" 
                                       required placeholder="Enter Subcategory Name" value="<?php echo $subcategory_name ?>"/>
                            </div>
                            
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <input type="submit" name="btn_submit" id="btn_submit" 
                                       value="<?php echo $subcategory_id ? 'Update' : 'Submit'; ?>" 
                                       class="btn btn-primary me-md-2"/>
                                <input type="button" name="btn_cancel" id="btn_cancel" 
                                       value="Cancel" class="btn btn-secondary" 
                                       onclick="window.location='Subcategory.php'"/>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Subcategory List -->
        <div class="row justify-content-center mt-5">
            <div class="col-md-10">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Subcategory List</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Sl No</th>
                                        <th>Category</th>
                                        <th>Subcategory</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $i = 0;
                                    $selectQuery = "select * from tbl_subcategory s
                                     inner join tbl_category c
                                     on s.category_id = c.category_id ";
                                    $data = $conn -> query($selectQuery);
                                    
                                    if($data->num_rows > 0) {
                                        while($row = $data -> fetch_assoc()) {
                                            $i++;
                                            ?>
                                            <tr>
                                                <td><?php echo $i ?></td>
                                                <td><?php echo $row["category_name"] ?></td>
                                                <td><?php echo $row["subcategory_name"] ?></td>
                                                <td>
                                                    <a href="Subcategory.php?eid=<?php echo $row['subcategory_id']?>" 
                                                       class="btn btn-sm btn-warning me-2">
                                                        Edit
                                                    </a>
                                                    <a href="Subcategory.php?did=<?php echo $row['subcategory_id']?>" 
                                                       class="btn btn-sm btn-danger"
                                                       onclick="return confirm('Are you sure you want to delete this subcategory?')">
                                                        Delete
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php 
                                        } 
                                    } else {
                                        ?>
                                        <tr>
                                            <td colspan="4" class="text-center text-muted">No subcategories found</td>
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

    
</body>
</html>
<?php

include("footer.php");
?>
