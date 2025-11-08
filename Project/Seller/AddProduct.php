<?php  
include("../Assets/Connection/Connection.php"); 
include('Head.php');
session_start();

if(isset($_POST["btn_submit"])) { 
    $fid = $_SESSION['sid']; 
    $name = $_POST["txt_name"]; 
    $details = $_POST["txt_details"]; 
    $photo = $_FILES["file_photo"]["name"]; 
    $temp = $_FILES["file_photo"]["tmp_name"]; 
    move_uploaded_file($temp, '../Assets/Files/Product/'.$photo); 
    $price = $_POST["txt_price"]; 
    $type = $_POST["txt_type"]; 
    $brand = $_POST["txt_brand"]; 
    $subcategory = $_POST["sel_subcategory"]; 
    
    if ($subcategory == "NULL" || empty($subcategory)) {
        ?>
        <script>
            alert("Select a subcategory before submitting!!");
            exit();
        </script>
        <?php 
    } else {
        $insertQuery = "INSERT INTO tbl_product(product_name, product_details, product_photos, product_price, subcategory_id, seller_id, brand_id, type_id)
        VALUES ('$name', '$details', '$photo', '$price', '$subcategory', '$fid', '$brand', '$type')"; 
        
        if($conn->query($insertQuery)) { 
            echo '<script> 
                alert("Inserted"); 
                window.location="ViewProducts.php";         
            </script>';     
        }   
    } 
}

if(isset($_GET['did'])) { 
    $delQuery = "DELETE FROM tbl_product WHERE product_id='".$_GET['did']."'"; 
    if($conn->query($delQuery)) { 
        echo '<script> 
            alert("Deleted"); 
            window.location="ViewProducts.php"; 
        </script>';     
    } 
}
?> 

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml"> 
<head> 
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" /> 
    <title>AgriProduct</title>
    <style>
        .product-form-page {
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            min-height: 100vh;
            padding: 20px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .product-form-container {
            width: 100%;
            max-width: 600px;
            background: #2a2a2a;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
            padding: 40px;
            animation: fadeInUp 0.5s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .product-form-container h1 {
            text-align: center;
            color: #ffffff;
            font-size: 32px;
            text-transform: uppercase;
            margin-bottom: 30px;
            border-bottom: 2px solid #404040;
            padding-bottom: 10px;
            letter-spacing: 2px;
        }

        .product-form-container table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 15px;
        }

        .product-form-container td {
            color: #e0e0e0;
            font-size: 14px;
            font-weight: 500;
            padding: 5px;
        }

        .product-form-container td:first-child {
            width: 30%;
            text-align: right;
            padding-right: 20px;
            color: #ffffff;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 12px;
        }

        .product-form-container input[type="text"],
        .product-form-container input[type="file"],
        .product-form-container textarea,
        .product-form-container select {
            width: 100%;
            padding: 12px 15px;
            background: #1a1a1a;
            border: 1px solid #404040;
            border-radius: 6px;
            color: #ffffff;
            font-size: 14px;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }

        .product-form-container input[type="text"]:focus,
        .product-form-container textarea:focus,
        .product-form-container select:focus {
            outline: none;
            border-color: #666666;
            background: #222222;
            box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.1);
        }

        .product-form-container input[type="file"] {
            padding: 10px;
            cursor: pointer;
        }

        .product-form-container input[type="file"]::file-selector-button {
            background: #404040;
            color: #ffffff;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
            margin-right: 10px;
            transition: background 0.3s ease;
        }

        .product-form-container input[type="file"]::file-selector-button:hover {
            background: #505050;
        }

        .product-form-container input[type="submit"] {
            background: linear-gradient(135deg, #4a4a4a 0%, #2d2d2d 100%);
            color: #ffffff;
            border: 1px solid #555555;
            padding: 14px 40px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: block;
            margin: 20px auto 0;
            transition: all 0.3s ease;
        }

        .product-form-container input[type="submit"]:hover {
            background: linear-gradient(135deg, #5a5a5a 0%, #3d3d3d 100%);
            box-shadow: 0 4px 15px rgba(255,255,255,0.1);
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .product-form-container td:first-child {
                text-align: left;
                display: block;
                padding-bottom: 6px;
            }
            .product-form-container td {
                display: block;
                width: 100%;
            }
            .product-form-container input[type="submit"] {
                width: 100%;
            }
        }
    </style>
</head>  

<body> 
<div class="product-form-page">
    <div class="product-form-container">
        <form id="form1" name="form1" method="post" action="" enctype="multipart/form-data">   
            <h1>Product</h1>   
            <table border="0">       
                <tr>
                    <td>Name</td>
                    <td><input type="text" name="txt_name" id="txt_name" required /></td>
                </tr>
                <tr>
                    <td>Details</td>
                    <td><textarea name="txt_details" id="txt_details" required rows="5"></textarea></td>
                </tr>
                <tr>
                    <td>Photo</td>
                    <td><input type="file" name="file_photo" id="file_photo" required/></td>
                </tr>
                <tr>
                    <td>Price</td>
                    <td><input type="text" name="txt_price" id="txt_price" required /></td>
                </tr>
                <tr>
                    <td>Category</td>
                    <td>
                        <select name="sel_category" id="txt_category" onChange="AjaxProduct(this.value)" required>
                            <option value="">Select Category</option>
                            <?php  
                            $selectcategory = "SELECT * FROM tbl_category"; 
                            $row = $conn->query($selectcategory); 
                            while($data = $row->fetch_assoc()) { 
                            ?>
                            <option value="<?php echo $data["category_id"] ?>"><?php echo $data["category_name"] ?></option>
                            <?php } ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>SubCategory</td>
                    <td>
                        <select name="sel_subcategory" id="txt_subcategory" required>
                            <option value="">Select SubCategory</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Type</td>
                    <td>
                        <select name="txt_type" id="txt_type" required>
                            <option value="">Select Type</option>
                            <?php  
                            $selecttype = "SELECT * FROM tbl_type"; 
                            $row = $conn->query($selecttype); 
                            while($data = $row->fetch_assoc()) { 
                            ?>
                            <option value="<?php echo $data["type_id"] ?>"><?php echo $data["type_name"] ?></option>
                            <?php } ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Brand</td>
                    <td>
                        <select name="txt_brand" id="txt_brand" required>
                            <option value="">Select Brand</option>
                            <?php  
                            $selectbrand = "SELECT * FROM tbl_brand"; 
                            $row = $conn->query($selectbrand); 
                            while($data = $row->fetch_assoc()) { 
                            ?>
                            <option value="<?php echo $data["brand_id"] ?>"><?php echo $data["brand_name"] ?></option>
                            <?php } ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" align="center">
                        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
                    </td>
                </tr>
            </table> 
        </form> 
    </div>
</div>

<script src="../Assets/JQ/jQuery.js"></script>    
<script>     
function AjaxProduct(cid) {        
    $.ajax({         
        url: "../Assets/AjaxPages/AjaxSubcategory.php?cid=" + cid,         
        success: function(html) {             
            $("#txt_subcategory").html(html);         
        }         
    }); 
} 
</script> 

<?php include('Foot.php'); ?>

