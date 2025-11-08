<?php
include("../Assets/Connection/Connection.php");
include("header.php");
if(isset($_POST['btn_submit']))
{
	$name=$_POST['txt_name'];
	$email=$_POST['txt_email'];
	$password=$_POST['txt_password'];
	$hid = $_POST["hidden_id"];
	
	if($hid == "")
	{
	
	$insqry="insert into tbl_admin(admin_name,admin_email,admin_password)values('".$name."', '".$email."', '".$password."')";
	if($conn -> query($insqry))
	{
		?>
		<script>
			alert("Inserted");
			window.location="AdminRegistration.php";
		</script>
        <?php
	}
	}else{
		
		$updateQuery = "update tbl_admin set admin_name = '".$name."', admin_email = '".$email."', admin_password='".$password."' where admin_id = '".$hid."'";
		if($conn -> query($updateQuery))
	{
		?>
		<script>
			alert("Updated");
			window.location="AdminRegistration.php";
		</script>
        <?php
	}
		
		}
}

$id="";
$name="";
$email="";
$password="";
if(isset($_GET["eid"]))
{
	
	$selectQuery = "select * from tbl_admin where admin_id = '".$_GET["eid"]."'";
	$data = $conn ->query($selectQuery);
	if($row = $data -> fetch_assoc())
	{
		$id = $row["admin_id"];
		$name = $row["admin_name"];
		$email = $row["admin_email"];
		$password = $row["admin_password"];
		}
	
	
	}
	
	
	if(isset($_GET['did']))
{
	$delqry="delete from tbl_admin where admin_id='".$_GET['did']."'";
	if($conn->query($delqry))
	{
		?>
		<script>
			alert("Deleted");
			window.location="AdminRegistration.php";
		</script>
        <?php
	}
}


?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Admin Registration</title>




<style>
  /* ====== DARK THEME FOR ADMIN REGISTRATION PAGE ====== */

  body {
    background-color: #121212;
    color: #ffffff;
    font-family: Arial, sans-serif;
  }

  h1, h2 {
    color: #90ee90;
  }

  table {
    background-color: #1e1e1e;
    color: #fff;
    border-collapse: collapse;
    box-shadow: 0 0 10px rgba(255,255,255,0.05);
  }

  table, th, td {
    border: 1px solid #333;
  }

  td {
    padding: 12px;
  }

  input[type="text"],
  input[type="password"],
  input[type="email"] {
    width: 100%;
    padding: 8px;
    background-color: #2c2c2c;
    color: #ffffff;
    border: 1px solid #444;
    border-radius: 4px;
  }

  input[type="submit"] {
    background-color: #90ee90;
    color: #121212;
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    margin: 4px;
    font-weight: bold;
    cursor: pointer;
    transition: background-color 0.3s ease;
  }

  input[type="submit"]:hover {
    background-color: #76c676;
  }

  a {
    color: #40c4ff;
    text-decoration: none;
    margin: 0 8px;
  }

  a:hover {
    color: #82d4ff;
    text-decoration: underline;
  }

  tr:nth-child(even) {
    background-color: #1a1a1a;
  }

  tr:nth-child(odd) {
    background-color: #161616;
  }

  td[colspan="2"] {
    text-align: center;
  }
</style>








</head>

<body>
<h1 align="center">Admin Registration</h1>
<form id="form1" name="form1" method="post" action="">
  <table border="1" align="center">
    <tr>
      <td>Name</td>
      <td><label for="txt_name"></label>
      <input type="hidden" name="hidden_id" id="hidden_id" value="<?php echo $id ?>" />
      <input type="text" name="txt_name" id="txt_name" value="<?php echo $name ?>" /></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><label for="txt_email"></label>
      <input type="text" name="txt_email" id="txt_email" value="<?php echo $email ?>" /></td>
    </tr>
    <tr>
      <td>Password</td>
      <td><label for="txt_password"></label>
      <input type="text" name="txt_password" id="txt_password"  value="<?php echo $password ?>" /></td>
    </tr>
    <tr>
      
      <td colspan="2" align="center">
      <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      <input type="submit" name="btn_cancel" id="btn_cancel" value="Cancel" /></td>
    </tr>
  </table>
  <h2 align="center">Admin Details</h2>
<table  border="1" align="center">
  <tr>
    <td>SL NO</td>
    <td>Name</td>
    <td>Email</td>
    <td>Password</td>
    <td align="center">Action</td>
  </tr>
      <?php
	$i=0;
	$select="select * from tbl_admin";
	$res=$conn->query($select);
	while($data=$res->fetch_assoc())
	{
		$i++;
	?>

  <tr>
    <td><?php echo $i ?></td>
    <td><?php echo $data['admin_name']?></td>
    <td><?php echo $data['admin_email']?></td>
    <td><?php echo $data['admin_password']?></td>
    <td colspan="2" align="center">
    <a href="AdminRegistration.php?eid=<?php echo $data['admin_id'] ?>">Edit</a>
    <a href="AdminRegistration.php?did=<?php echo $data['admin_id'] ?>">Delete</a>
    </td>
  </tr>
  <?php 
  }
  
  ?>
</table>
</form><?php
include("footer.php");?>