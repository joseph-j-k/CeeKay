<?php
if(isset($_POST['btn_submit']))
{
	$fname=$_POST['txt_firstname'];
	$lname=$_POST['txt_lastname'];
	$email=$_POST['txt_email'];
	$class=$_POST['sel_class'];
	$gender=$_POST['rd_gender'];
	$sem=$_POST['sel_sem'];
	$mark1=$_POST['txt_mark1'];
	$mark2=$_POST['txt_mark2'];
	$mark3=$_POST['txt_mark3'];
	
 if($gender=="m")
 {
	$title="Mr";
 }
 else
 {
	$title="Mrs";
 }
 $fullname=$title." ".$fname." ".$lname;
 $tmark=$mark1+$mark2+$mark3;
 $percentage=($tmark/300)*100;
 
 
 
 
 
 if($tmark > 90)
 {
	$grade="A"; 
 }
  elseif($tmark >70)
 {
	 $grade="B";
 }
  elseif($tmark > 50)

 {
	 $grade="C";
 }
  elseif($tmark > 30)
 {
	 $grade="D";
 }
  else
 {
	 $grade="fail";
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
<table width="458" border="1">
  <tr>
    <td width="219">First name</td>
    <td width="223"><label for="txt_firstname"></label>
      <input type="text" name="txt_firstname" id="txt_firstname" /></td>
  </tr>
  <tr>
    <td>Last name</td>
    <td><label for="txt_lastname"></label>
      <input type="text" name="txt_lastname" id="txt_lastname" /></td>
  </tr>
  <tr>
    <td>Email</td>
    <td><label for="txt_email"></label>
      <input type="text" name="txt_email" id="txt_email" /></td>
  </tr>
  <tr>
    <td>Class</td>
    <td><label for="sel_class"></label>
      <select name="sel_class" id="sel_class">
        <option>select</option>
        <option>+1</option>
        <option>+2</option>
        <option>10</option>
      </select></td>
  </tr>
  <tr>
    <td>Gender</td>
    <td><input type="radio" name="rd_gender" id="rd_gender" value="m" />male
      <label for="rd_gender"></label>      <label for="txt_gender">
        <input type="radio" name="rd_gender" id="rd_gender" value="f" />female
       
      </label></td>
  </tr>
  <tr>
    <td>Sem</td>
    <td><label for="sel_sem"></label>
      <select name="sel_sem" id="sel_sem">
        <option>select</option>
        <option>1st</option>
        <option>2nd</option>
      </select></td>
  </tr>
  <tr>
    <td>Mark 1</td>
    <td><label for="txt_mark1"></label>
      <input type="text" name="txt_mark1" id="txt_mark1" /></td>
  </tr>
  <tr>
    <td>Mark 2</td>
    <td><label for="txt_mark2"></label>
      <input type="text" name="txt_mark2" id="txt_mark2" /></td>
  </tr>
  <tr>
    <td>Mark 3</td>
    <td><label for="txt_mark3"></label>
      <input type="text" name="txt_mark3" id="txt_mark3" /></td>
  </tr>
  <tr>
    <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      <input type="reset" name="btn_clear" id="btn_clear" value="Clear" /></td>
    </tr>
</table>

</form>
<table width="458" height="256" border="1">
  <tr>
    <td width="220">Full name</td>
    <td width="222"><?php echo $fullname ?></td>
  </tr>
  <tr>
    <td>Email</td>
    <td><?php echo $email ?></td>
  </tr>
  <tr>
    <td>Class</td>
    <td><?php echo $class ?> </td>
  </tr>
  <tr>
    <td>Gender</td>
    <td><?php echo $gender ?></td>
  </tr>
    <tr>
    <td>sem</td>
    <td><?php echo $sem ?></td>
  </tr>
  <tr>
    <td height="30">Total Mark</td>
    <td><?php echo $tmark ?></td>
  </tr>
  <tr>
    <td height="30">Percentage</td>
    <td><?php echo $percentage ?></td>
  </tr>
  <tr>
    <td height="26">Grade</td>
    <td><?php echo $grade; ?></td>
  </tr>
</table> 
</body>

