<?php
$result="";
if(isset($_POST['btn_check']))
{
	$number1=$_POST['txt_number1'];
	$number2=$_POST['txt_number2'];
	if($number1>$number2)
	{
		$result=$number1;
	}
	  else
	{
		$result=$number2;
	}
}
		
		
		
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<form action="" method="post">
<table width="365" border="1">
  <tr>
    <td width="166">Number1</td>
    <td width="183"><label for="btn_number1"></label>
      <input type="text" name="btn_number1" id="btn_number1" /></td>
  </tr>
  <tr>
    <td height="42">Number2</td>
    <td><label for="btn_number2"></label>
      <input type="text" name="btn_number2" id="btn_number2" /></td>
  </tr>
  <tr>
    <td colspan="2" align="center"><input name="btn_check" type="submit" value="CHECK" />&nbsp;</td>
    </tr>
  <tr>
    <td height="26">Result</td>
    <td><?php echo $result?></td>
  </tr>
</table>
</form>
</body>
</html>