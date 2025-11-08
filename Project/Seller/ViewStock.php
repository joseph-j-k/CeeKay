<?php
include("../Assets/Connection/Connection.php");
include('Head.php');
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>View stock</title>

<style>
    .view-stock-page {
        background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
        min-height: 100vh;
        padding: 40px 20px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .view-stock-page h1 {
        color: #ffffff;
        text-align: center;
        font-size: 32px;
        font-weight: 600;
        margin-bottom: 40px;
        text-transform: uppercase;
        letter-spacing: 2px;
    }

    .view-stock-page .table-container {
        max-width: 800px;
        margin: 0 auto;
        background: #2a2a2a;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4);
        overflow-x: auto;
    }

    .view-stock-page table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        background-color: #1a1a1a;
        border-radius: 8px;
        overflow: hidden;
    }

    .view-stock-page th,
    .view-stock-page tr:first-child td {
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

    .view-stock-page td {
        padding: 16px 12px;
        text-align: center;
        color: #e0e0e0;
        font-size: 14px;
        border-bottom: 1px solid #2d2d2d;
    }

    .view-stock-page tr:last-child td {
        border-bottom: none;
    }

    .view-stock-page tr:not(:first-child):hover td {
        background-color: #252525;
        transition: background-color 0.3s ease;
    }

    /* Responsive design */
    @media (max-width: 768px) {
        .view-stock-page table {
            font-size: 12px;
        }
        
        .view-stock-page th,
        .view-stock-page td {
            padding: 12px 8px;
        }
    }
</style>

</head>

<body>
<div class="view-stock-page">
    <form id="form1" name="form1" method="post" action="">
        <h1>View Stock</h1>
        <div class="table-container">
            <table>
                <tr>
                    <td>SLNO</td>
                    <td>Stock Count</td>
                    <td>Stock Date</td>
                </tr>
                <?php
                $i=0;
                $selectquery="select * from tbl_stock where product_id='".$_GET['oid']."'";
                $data= $conn->query($selectquery);
                while($row = $data -> fetch_assoc())
                {
                    $i++;
                ?>
                <tr>
                    <td><?php echo $i ?></td>
                    <td><?php echo $row["stock_count"] ?></td>
                    <td><?php echo $row["stock_date"] ?></td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </form>
</div>

<?php include('Foot.php');?>
