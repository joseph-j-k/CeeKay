<?php
session_start();
include("../Assets/Connection/Connection.php");
include('Head.php');
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"> 
<html xmlns="http://www.w3.org/1999/xhtml"> 
<head> 
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" /> 
<title>View Products</title>

<style>
    .view-products-page {
        background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
        min-height: 100vh;
        padding: 40px 20px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .view-products-page h1 {
        color: #ffffff;
        text-align: center;
        font-size: 32px;
        font-weight: 600;
        margin-bottom: 40px;
        text-transform: uppercase;
        letter-spacing: 2px;
    }

    .view-products-page .table-container {
        max-width: 1400px;
        margin: 0 auto;
        background: #2a2a2a;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4);
        overflow-x: auto;
    }

    .view-products-page table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        background-color: #1a1a1a;
        border-radius: 8px;
        overflow: hidden;
    }

    .view-products-page th {
        background: linear-gradient(135deg, #3a3a3a 0%, #2d2d2d 100%);
        color: #ffffff;
        padding: 16px 12px;
        text-align: center;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 13px;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #404040;
    }

    .view-products-page td {
        padding: 16px 12px;
        text-align: center;
        color: #e0e0e0;
        font-size: 16px;
        border-bottom: 1px solid #2d2d2d;
    }

    .view-products-page tr:last-child td {
        border-bottom: none;
    }

    .view-products-page tr:hover td {
        background-color: #252525;
        transition: background-color 0.3s ease;
    }

    .view-products-page img {
        border-radius: 6px;
        object-fit: cover;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
        transition: transform 0.3s ease;
    }

    .view-products-page img:hover {
        transform: scale(1.05);
    }

    .view-products-page a {
        color: #ffffff;
        text-decoration: none;
        padding: 8px 16px;
        margin: 4px 2px;
        display: inline-block;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 500;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .view-products-page a[href*="did"] {
        background: linear-gradient(135deg, #d32f2f 0%, #b71c1c 100%);
        border: 1px solid #d32f2f;
    }

    .view-products-page a[href*="did"]:hover {
        background: linear-gradient(135deg, #e53935 0%, #c62828 100%);
        box-shadow: 0 4px 12px rgba(211, 47, 47, 0.3);
        transform: translateY(-2px);
    }

    .view-products-page a[href*="sid"] {
        background: linear-gradient(135deg, #388e3c 0%, #2e7d32 100%);
        border: 1px solid #388e3c;
    }

    .view-products-page a[href*="sid"]:hover {
        background: linear-gradient(135deg, #43a047 0%, #388e3c 100%);
        box-shadow: 0 4px 12px rgba(56, 142, 60, 0.3);
        transform: translateY(-2px);
    }

    .view-products-page a[href*="oid"] {
        background: linear-gradient(135deg, #1976d2 0%, #1565c0 100%);
        border: 1px solid #1976d2;
    }

    .view-products-page a[href*="oid"]:hover {
        background: linear-gradient(135deg, #2196f3 0%, #1976d2 100%);
        box-shadow: 0 4px 12px rgba(25, 118, 210, 0.3);
        transform: translateY(-2px);
    }

    .view-products-page a:active {
        transform: translateY(0);
    }

    /* Responsive design */
    @media (max-width: 1200px) {
        .view-products-page table {
            font-size: 12px;
        }
        
        .view-products-page th,
        .view-products-page td {
            padding: 12px 8px;
        }
        
        .view-products-page a {
            padding: 6px 12px;
            font-size: 12px;
        }
    }

    /* Action buttons container */
    .view-products-page td:last-child {
        white-space: nowrap;
    }
</style>

</head>  

<body> 
<div class="view-products-page">
    <form id="form1" name="form1" method="post" action=""> 
        <h1>View Products</h1>         
        <div class="table-container">       
            <table>         
                <tr>           
                    <th>SLNO</th>           
                    <th>Photo</th>           
                    <th>Product</th>           
                    <th>Details</th>           
                    <th>Price</th>           
                    <th>Category</th>           
                    <th>Subcategory</th> 
                    <th>Type</th>    
                    <th>Brand</th>        
                    <th>Action</th>           
                </tr>                  
                <?php      
                $i=0; 
                $selectQuery = "SELECT * from tbl_product p inner join tbl_subcategory s on p.subcategory_id = s.subcategory_id 
                inner join tbl_category c on s.category_id = c.category_id  inner join tbl_type t on t.type_id=p.type_id inner join tbl_brand b on b.brand_id=p.brand_id where seller_id='".$_SESSION['sid']."'"; 
                $data = $conn -> query($selectQuery); 
                while($row = $data -> fetch_assoc()) 
                { 
                    $i++; 
                ?>           
                <tr>           
                    <td><?php echo $i ?></td>           
                    <td><img src='../Assets/Files/Product/<?php echo $row["product_photos"]?>' height="100" width="100" /></td>           
                    <td><?php echo $row["product_name"] ?></td>           
                    <td><?php echo $row["product_details"] ?></td>           
                    <td><?php echo $row["product_price"] ?></td>           
                    <td><?php echo $row["category_name"] ?></td>           
                    <td><?php echo $row["subcategory_name"] ?></td>   
                    <td><?php echo $row["type_name"] ?></td> 
                    <td><?php echo $row["brand_name"] ?></td>                    
                    <td>              
                        <a href="AddProduct.php?did=<?php echo $row['product_id']?>" onclick="return confirm('Are you sure you want to delete this product?')">Delete</a>             
                        <a href="stock.php?sid=<?php echo $row['product_id']?>">Add Stock</a>              
                        <a href="ViewStock.php?oid=<?php echo $row['product_id']?>">View Stock</a>             
                    </td>           
                </tr>         
                <?php } ?>                  
            </table>     
        </div> 
    </form>
</div>

<?php include('Foot.php');?>
</body>
</html>