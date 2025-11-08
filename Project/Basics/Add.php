<?php
$result="";
if(isset($_POST['btn_add']))
{
	$num1=$_POST['txt_number1'];
	$num2=$_POST['txt_number2'];
	$result=$num1+$num2;
}
if(isset($_POST['btn_sub']))
{
	$num1=$_POST['txt_number1'];
	$num2=$_POST['txt_number2'];
	$result=$num1-$num2;
}
if(isset($_POST['btn_mul']))
{
	$num1=$_POST['txt_number1'];
	$num2=$_POST['txt_number2'];
	$result=$num1*$num2;
}
if(isset($_POST['btn_div']))
{
	$num1=$_POST['txt_number1'];
	$num2=$_POST['txt_number2'];
	$result=$num1/$num2;
}

?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>ADD</title>
</head>

<body>
<form action="" method="post">
<table width="273" border="1" align="center">
  <tr>
    <td width="89" align="center">Number 1</td>
    <td width="168" align="center"><label for="txt_number1"></label>
      <input type="text" name="txt_number1" id="txt_number1" /></td>
  </tr>
  <tr>
    <td align="center">Number 2</td>
    <td align="center"><label for="txt_number2"></label>
      <input type="text" name="txt_number2" id="txt_number2" /></td>
  </tr>
  <tr>
    <td colspan="2" align="center"><input name="btn_add" type="submit" value="+" /><input name="btn_sub" type="submit" value="-" /><input name="btn_mul" type="submit" value="*"/><input name="btn_div" type="submit" value="/" /></td>
   <tr>
    <td align="center">Result</td>
    <td align="center"><?php echo $result; ?></td>
  </tr>
</table>

</form>
</body>
</html>