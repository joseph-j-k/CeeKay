<?php 

session_start(); 
include('Head.php');
include("../Assets/Connection/Connection.php"); 
if(isset($_GET["status"])) {
    $updateQury = "UPDATE tbl_cart SET cart_status = '".$_GET["status"]."' WHERE cart_id = '".$_GET["tid"]."'";
    if($conn->query($updateQury)) {
        ?>
        <script>
            alert("Status updated successfully");
            window.location = "ViewBooking.php";
        </script>
        <?php
    }
}
	$selQry="select * from tbl_booking b inner join tbl_cart c on c.booking_id = b.booking_id inner join  tbl_product p on p.product_id = c.product_id inner join tbl_seller s on s.seller_id=p.seller_id where booking_status>0 and cart_status>0";  
	$res=$conn->query($selQry); 
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>AgriChoice::MyBooking</title>
<style>

body {
    font-family: "Amazon Ember", Arial, sans-serif;
    background-color: #f3f3f3;
    color: #0F1111;
    line-height: 1.4;
    margin: 0;
}

#tab {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 20px;
}

/* Page Title */
#tab:before {
    content: "Your Orders";
    display: block;
    font-size: 28px;
    font-weight: 400;
    color: #232f3e;
    text-align: left;
    margin: 20px 0;
    padding: 20px;
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

/* Table Container */
table[border="1"] {
    width: 100%;
    border-collapse: collapse;
    background-color: #fff;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    border: none !important;
    margin: 20px 0;
}

/* Header Row */
table[border="1"] tr:first-child {
    background-color: #232f3e;
    color: #fff;
}

table[border="1"] tr:first-child td {
    font-weight: 600;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 16px 12px;
    border: none;
    text-align: center;
}

/* Data Rows */
table[border="1"] tr:not(:first-child) {
    border-bottom: 1px solid #eee;
    transition: background-color 0.2s ease;
}

table[border="1"] tr:not(:first-child):hover {
    background-color: #f0f8ff;
}

table[border="1"] tr:not(:first-child):nth-child(even) {
    background-color: #fafafa;
}

table[border="1"] tr:not(:first-child):nth-child(even):hover {
    background-color: #f0f8ff;
}

table[border="1"] td {
    padding: 16px 12px;
    border: none;
    vertical-align: middle;
    font-size: 14px;
    text-align: center;
}

/* Serial Number Column */
table[border="1"] td:nth-child(1) {
    font-weight: 600;
    color: #fafcfdff;
    background-color: #272727;
    width: 80px;
}

/* Product Name Column */
table[border="1"] td:nth-child(2) {
    font-weight: 500;
    color: #0066c0;
    text-align: left;
    max-width: 250px;
    word-wrap: break-word;
}

table[border="1"] td:nth-child(2):hover {
    color: #e47911;
    cursor: pointer;
}

/* Image Column */
table[border="1"] td:nth-child(3) {
    width: 100px;
}

table[border="1"] td:nth-child(3) img {
    width: 70px !important;
    height: 70px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid #ddd;
    transition: transform 0.2s ease;
}

table[border="1"] td:nth-child(3) img:hover {
    transform: scale(1.1);
}

/* Quantity Column */
table[border="1"] td:nth-child(4) {
    font-weight: 600;
    color: #0F1111;
    width: 100px;
}

/* Seller Column */
table[border="1"] td:nth-child(5) {
    color: #565959;
    font-style: italic;
    width: 150px;
}

/* Amount Column */
table[border="1"] td:nth-child(6) {
    color: #B12704;
    font-weight: 700;
    font-size: 16px;
    width: 120px;
}

table[border="1"] td:nth-child(6):before {
    content: "₹";
    color: #565959;
    font-weight: 400;
}

/* Status Column */
table[border="1"] td:nth-child(7) {
    width: 180px;
    text-align: center;
}

/* Status Text Styling */
table[border="1"] td:nth-child(7):has-text("payment Pending"),
table[border="1"] td:contains("payment Pending") {
    color: #856404;
}

/* Action Column */
table[border="1"] td:nth-child(8) {
    width: 150px;
}

table[border="1"] td:nth-child(8) a {
    display: inline-block;
    padding: 6px 12px;
    margin: 2px;
    border-radius: 4px;
    text-decoration: none;
    font-size: 12px;
    font-weight: 500;
    transition: all 0.2s ease;
    border: 1px solid;
}

table[border="1"] td:nth-child(8) a:first-child {
    background-color: #ff9900;
    border-color: #ff9900;
    color: #0F1111;
}

table[border="1"] td:nth-child(8) a:first-child:hover {
    background-color: #e88b00;
    border-color: #e88b00;
}

table[border="1"] td:nth-child(8) a:last-child {
    background-color: #fff;
    border-color: #d5d9d9;
    color: #0F1111;
}

table[border="1"] td:nth-child(8) a:last-child:hover {
    background-color: #f7f8f8;
    border-color: #bababa;
}

/* Status Badge Styling */
.status-pending {
    background-color: #fff3cd;
    color: #856404;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    border: 1px solid #ffeaa7;
    display: inline-block;
}

.status-completed {
    background-color: #d4edda;
    color: #155724;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    border: 1px solid #c3e6cb;
    display: inline-block;
}

.status-packed {
    background-color: #cce5ff;
    color: #0066cc;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    border: 1px solid #99d6ff;
    display: inline-block;
}

.status-shipped {
    background-color: #e6f3ff;
    color: #0052cc;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    border: 1px solid #b3d9ff;
    display: inline-block;
}

/* Action buttons in status column */
table[border="1"] td:nth-child(7) a {
    display: inline-block;
    padding: 4px 8px;
    margin: 1px;
    border-radius: 4px;
    text-decoration: none;
    font-size: 10px;
    font-weight: 500;
    transition: all 0.2s ease;
    border: 1px solid;
    background-color: #ff9900;
    border-color: #ff9900;
    color: #0F1111;
}

table[border="1"] td:nth-child(7) a:hover {
    background-color: #e88b00;
    border-color: #e88b00;
}

/* Mobile Responsive */
@media (max-width: 1024px) {
    #tab {
        padding: 0 10px;
    }
    
    table[border="1"] {
        font-size: 12px;
    }
    
    table[border="1"] td {
        padding: 12px 8px;
    }
    
    table[border="1"] td:nth-child(3) img {
        width: 50px !important;
        height: 50px;
    }
}

@media (max-width: 768px) {
    table[border="1"] {
        display: block;
        overflow-x: auto;
        white-space: nowrap;
    }
    
    table[border="1"] tr {
        display: table-row;
    }
    
    table[border="1"] td {
        display: table-cell;
        min-width: 100px;
        font-size: 11px;
        padding: 8px 6px;
    }
    
    table[border="1"] td:nth-child(2) {
        min-width: 150px;
    }
    
    table[border="1"] td:nth-child(7),
    table[border="1"] td:nth-child(8) {
        min-width: 120px;
    }
}

/* Empty state styling */
.empty-orders {
    text-align: center;
    padding: 60px 20px;
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    color: #565959;
}

.empty-orders h3 {
    font-size: 18px;
    margin-bottom: 8px;
    color: #0F1111;
}




/* ======= Dark Theme Overrides ======= */

body {
    background-color: #121212 !important;
    color: #ffffff !important;
}

#tab:before {
    background-color: #1e1e1e !important;
    color: #ffffff !important;
    box-shadow: 0 2px 6px rgba(255, 255, 255, 0.05) !important;
}

/* Table container */
table[border="1"] {
    background-color: #1e1e1e !important;
    color: #ffffff !important;
    box-shadow: 0 2px 8px rgba(255, 255, 255, 0.05) !important;
}

/* Header Row */
table[border="1"] tr:first-child {
    background-color: #272727 !important;
    color: #ffffff !important;
}

/* Header Cells */
table[border="1"] tr:first-child td {
    background-color: #272727 !important;
    color: #ffffff !important;
}

/* Data Rows */
table[border="1"] tr:not(:first-child) {
    background-color: #1e1e1e !important;
    border-bottom: 1px solid #2c2c2c !important;
}

table[border="1"] tr:not(:first-child):hover {
    background-color: #2a2a2a !important;
}

/* Alternate Row Coloring */
table[border="1"] tr:nth-child(even):not(:first-child) {
    background-color: #1a1a1a !important;
}

/* Text and Data Cells */
table[border="1"] td:nth-child(1):before {
    color: #070707ff !important;
}

/* Product Name Column */
table[border="1"] td:nth-child(2) {
    color: #00bfff !important;
}

table[border="1"] td:nth-child(2) {
    color: #eeedeaff !important;
}

/* Image Border */
table[border="1"] td:nth-child(3) img {
    border: 1px solid #555 !important;
}

/* Total amount column */
table[border="1"] td:nth-child(6):before {
    color: #999 !important;
}

/* Status badges */
.status-pending {
    background-color: #4e4400 !important;
    color: #ffcc00 !important;
    border-color: #665500 !important;
}

.status-completed {
    background-color: #144d2a !important;
    color: #7fffd4 !important;
    border-color: #28a745 !important;
}

.status-packed {
    background-color: #003366 !important;
    color: #66ccff !important;
    border-color: #3399ff !important;
}

.status-shipped {
    background-color: #001f3f !important;
    color: #5dade2 !important;
    border-color: #4a90e2 !important;
}

/* Buttons and Actions */
table[border="1"] td:nth-child(8) a,
table[border="1"] td:nth-child(7) a {
    background-color: #444 !important;
    color: #fff !important;
    border-color: #666 !important;
}

table[border="1"] td:nth-child(8) a:hover,
table[border="1"] td:nth-child(7) a:hover {
    background-color: #666 !important;
    border-color: #888 !important;
}

/* Empty State */
.empty-orders {
    background-color: #1e1e1e !important;
    color: #cccccc !important;
    box-shadow: 0 2px 6px rgba(255, 255, 255, 0.05) !important;
}

.empty-orders h3 {
    color: #ffffff !important;
}






</style>
</head>

<body>
<br><br><br><br><br>
<div id="tab" align="center" margin-top: 20px>
    <form id="form1" name="form1" method="post" action="">
        <table border="1">
            <tr>
                <td>SlNo</td>
                <td>Name</td>
                <td>Photo</td>
                <td>Quantity</td>
                <td>Sold By</td>
                <td>Total amount</td>
                <td>Payment Status</td>
                <td>Action</td>
            </tr>
            <?php 
            $i=0;
            $selQry = "
            SELECT *
            FROM tbl_booking b
            INNER JOIN tbl_cart c ON c.booking_id = b.booking_id
            INNER JOIN tbl_product p ON p.product_id = c.product_id
            INNER JOIN tbl_seller s ON s.seller_id = p.seller_id
            WHERE s.seller_id = '".$_SESSION['sid']."'
            AND b.booking_status > 0
            AND c.cart_status > 0
            ";
	         $res=$conn->query($selQry); 
            while($row=$res->fetch_assoc()) 
                {
                $quantity=$row["cart_qty"];
                $price=$row["product_price"];
                $totalamount=$quantity*$price;
                $i++;
            ?>
            <tr>
                <td><?php echo $i ?></td>
                <td><?php echo $row["product_name"];?></td>
                <td><img src="../Assets/Files/Product/<?php echo $row["product_photos"];?>" width="47" /></td>
                <td><?php echo $row["cart_qty"];?></td>
                <td><?php echo $row["seller_name"];?></td>
                <td><?php echo $totalamount;?></td>
                <td>
                    <?php  
                    if($row["booking_status"]==1 && $row["cart_status"]==1) {
                    ?>
                        <span class="status-pending">Payment Pending</span>
                        <a href="ViewBooking.php?tid=<?php echo $row["cart_id"] ?>&status=2" class='btn btn-sm btn-success mt-2'>Packed</a>
                    <?php  
                    } else if($row["booking_status"]==2 && $row["cart_status"]==1) {
                    ?>
                        <span class="status-completed">Payment Completed</span>
                        <a href="ViewBooking.php?tid=<?php echo $row["cart_id"] ?>&status=2" class='btn btn-sm btn-success mt-2'>Packed</a> 
                    <?php  
                    } else if( $row["cart_status"]==2) {
                    ?>
                        <span class="status-packed">Product Packed</span>
                        <a href="ViewBooking.php?tid=<?php echo $row["cart_id"] ?>&status=3" class='btn btn-sm btn-success mt-2'>Shipped</a>
                        
                    <?php  
                    } else if($row["cart_status"]==3) {
                    ?>
                        <span class="status-shipped">Product Shipped</span>
                        <a href="ViewBooking.php?tid=<?php echo $row["cart_id"] ?>&status=4" class='btn btn-sm btn-success mt-2'>Delivered</a>
                    <?php  
                    } else if($row["cart_status"]==4) {
                    ?>
                        <span class="status-completed">Order Completed</span>
                        <br>
                        <a href="ProductRating.php?pid=<?php echo $row["product_id"]; ?>">Review</a>
                        <a href="bill.php?id=<?php echo $row["cart_id"]; ?>">Bill</a>
                    <?php  
                    }
                    ?>
                </td>                      
                <td>
                    <a href="ProductRating.php?pid=<?php echo $row['product_id']; ?>">Review</a> 
                    <a href="Feedback.php">Feedback</a>
                </td>        
            </tr>
            <?php 
            }
             
            ?>
        </table>
    </form>
</div>
<?php include("Foot.php"); ?>
</body>
</html>
