<?php
include("../Assets/Connection/Connection.php");
include('Head.php');
if(isset($_POST["btn_submit"]))
{
	

		
  $insertQuery = "insert into tbl_stock(stock_count, stock_date, product_id ) values('".$_POST["txt_stock"]."',CURDATE(),'".$_GET['sid']."')";
	
	if($conn->query($insertQuery))
	{
	
		?>
        <script>
		alert("Inserted");
		window.location="ViewStock.php";
        </script>
        <?php
  	}
}
?>
       
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Stock</title>

<style>
    .stock-page {
        background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
        min-height: 100vh;
        padding: 40px 20px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .stock-page h1 {
        color: #ffffff;
        text-align: center;
        font-size: 32px;
        font-weight: 600;
        margin-bottom: 40px;
        text-transform: uppercase;
        letter-spacing: 2px;
    }

    .stock-page form {
        max-width: 500px;
        margin: 0 auto;
        background: #2a2a2a;
        padding: 40px;
        border-radius: 12px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4);
    }

    .stock-page table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 20px;
    }

    .stock-page td {
        padding: 12px;
        color: #e0e0e0;
        font-size: 14px;
        font-weight: 500;
    }

    .stock-page td:first-child {
        width: 40%;
        text-align: right;
        padding-right: 20px;
    }

    .stock-page input[type="text"] {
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

    .stock-page input[type="text"]:focus {
        outline: none;
        border-color: #666666;
        background: #222222;
        box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.1);
    }

    .stock-page input[type="text"]::placeholder {
        color: #888888;
    }

    .stock-page input[type="submit"] {
        background: linear-gradient(135deg, #4a4a4a 0%, #2d2d2d 100%);
        color: #ffffff;
        border: 1px solid #555555;
        padding: 14px 40px;
        font-size: 16px;
        font-weight: 600;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .stock-page input[type="submit"]:hover {
        background: linear-gradient(135deg, #5a5a5a 0%, #3d3d3d 100%);
        box-shadow: 0 4px 15px rgba(255, 255, 255, 0.1);
        transform: translateY(-2px);
    }

    .stock-page input[type="submit"]:active {
        transform: translateY(0);
    }

    .stock-page div[align="center"] {
        margin-top: 10px;
    }
</style>

</head>

<body>
<div class="stock-page">
  <br>
    <form id="form1" name="form1" method="post" action="">
        <h1>Stock</h1>
        <div align="center">
            <table width="200" border="0">
              <tr>
                <td>Stock Quantity</td>
                <td><label for="txt_stock"></label>
                <input type="text" name="txt_stock" id="txt_stock" placeholder="Enter Quantity" required="required"/></td>
              </tr>
              
              <tr>
                <td colspan="2"><div align="center">
                  <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
                </div></td>
              </tr>
            </table>
        </div>
    </form>
</div>
<?php include('Foot.php');?>
</body>
</html>