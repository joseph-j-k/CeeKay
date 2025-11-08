<?php 
session_start(); 
include('Head.php');   	 	 

include("../Assets/Connection/Connection.php");  

if(isset($_POST["btn_submit"])) {      
    $content=$_POST["txt_content"];      
    $insqry="insert into tbl_feedback(feedback_content, user_id, feedback_date)values('".$content."','".$_SESSION["uid"]."',curdate())";      
    if($conn -> query($insqry)) { 
    ?> 
    <script> 
    alert('Inserted'); 
    location.href='Feedback.php'; 
    </script> 
    <?php   
    } else { 
    ?> 
    <script> 
    alert('Failed'); 
    location.href='Feedback.php'; 
    </script> 
    <?php 
    } 
}  
?>   

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Feedback</title>
<style>

/* Feedback Form Styling */
form table[cellpadding="10"]:first-of-type {
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    border: 1px solid #ddd;
    overflow: hidden;
    margin: 20px auto;
    border-spacing: 0;
}

form table[cellpadding="10"]:first-of-type tr:first-child {
    background-color: #f8f9fa;
}

form table[cellpadding="10"]:first-of-type td:first-child {
    font-weight: 600;
    color: #232f3e;
    font-size: 16px;
    padding: 20px;
    background-color: #f8f9fa;
    border-right: 1px solid #eee;
    vertical-align: top;
    width: 150px;
}

form table[cellpadding="10"]:first-of-type td:last-child {
    padding: 20px;
    background-color: #fff;
}

/* Textarea Styling */
#txt_content {
    width: 100%;
    max-width: 500px;
    padding: 12px;
    border: 1px solid #d5d9d9;
    border-radius: 4px;
    font-family: inherit;
    font-size: 14px;
    resize: vertical;
    transition: border-color 0.2s ease;
}

#txt_content:focus {
    outline: none;
    border-color: #e77600;
    box-shadow: 0 0 0 2px rgba(228, 121, 17, 0.2);
}

/* Button Styling */
input[type="submit"], input[type="reset"] {
    padding: 10px 20px;
    margin: 0 5px;
    border: 1px solid;
    border-radius: 4px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
}

input[type="submit"] {
    background-color: #ff9900;
    border-color: #ff9900;
    color: #0F1111;
}

input[type="submit"]:hover {
    background-color: #e88b00;
    border-color: #e88b00;
}

input[type="reset"] {
    background-color: #fff;
    border-color: #d5d9d9;
    color: #0F1111;
}

input[type="reset"]:hover {
    background-color: #f7f8f8;
    border-color: #bababa;
}

/* Feedback History Table Styling */
table[cellpadding="10"]:last-of-type {
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    border: 1px solid #ddd;
    overflow: hidden;
    margin: 40px auto 20px;
    border-spacing: 0;
    width: 90%;
    max-width: 1000px;
}

table[cellpadding="10"]:last-of-type tr:first-child {
    background-color: white;
    color: #ffffff !important;
}

table[cellpadding="10"]:last-of-type tr:first-child td {
    font-weight: 600;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 16px 20px;
    border: none;
}

table[cellpadding="10"]:last-of-type tr:not(:first-child) {
    border-bottom: 1px solid #eee;
    transition: background-color 0.2s ease;
}

table[cellpadding="10"]:last-of-type tr:not(:first-child):hover {
    background-color: #f0f8ff;
}

table[cellpadding="10"]:last-of-type tr:not(:first-child):nth-child(even) {
    background-color: #fafafa;
}

table[cellpadding="10"]:last-of-type tr:not(:first-child):nth-child(even):hover {
    background-color: #f0f8ff;
}

table[cellpadding="10"]:last-of-type td {
    padding: 16px 20px;
    border: none;
    vertical-align: top;
}

/* Serial Number Column */
table[cellpadding="10"]:last-of-type td:nth-child(1) {
    font-weight: 600;
    color: #232f3e;
    text-align: center;
    width: 80px;
    background-color: #f8f9fa;
}

/* Name Column */
table[cellpadding="10"]:last-of-type td:nth-child(2) {
    font-weight: 500;
    color: #0066c0;
    width: 200px;
}

/* Date Column */
table[cellpadding="10"]:last-of-type td:nth-child(3) {
    color: #565959;
    font-size: 13px;
    width: 120px;
    text-align: center;
}

/* Content Column */
table[cellpadding="10"]:last-of-type td:nth-child(4) {
    color: #0F1111;
    line-height: 1.5;
    max-width: 400px;
    word-wrap: break-word;
}

/* Page Title Styling */
.feedback-header {
    text-align: center;
    background-color: #fff;
    border-radius: 8px;
    max-width: 800px;
    margin-left: auto;
    margin-right: auto;
}

.feedback-title {
    font-size: 24px;
    font-weight: 400;
    color: #232f3e;
    margin-bottom: 8px;
}

.feedback-subtitle {
    font-size: 14px;
    color: #565959;
}

/* Section Headers */
.section-header {
    text-align: center;
    margin: 40px 0 20px;
}

.section-title {
    font-size: 20px;
    font-weight: 500;
    color: #232f3e;
    border-bottom: 2px solid #ff9900;
    display: inline-block;
    padding-bottom: 8px;
}

/* Mobile Responsive */
@media (max-width: 768px) {
    table[cellpadding="10"] {
        width: 95% !important;
    }
    
    #txt_content {
        max-width: 300px;
    }
    
    table[cellpadding="10"]:last-of-type td {
        padding: 12px 10px;
        font-size: 13px;
    }
    
    table[cellpadding="10"]:last-of-type td:nth-child(4) {
        max-width: 200px;
        font-size: 12px;
    }
}
</style>
</head>

<body>
<!-- Add styled header for feedback form -->
<div class="feedback-header">
    <h1 class="feedback-title">Share Your Feedback</h1>
    <p class="feedback-subtitle">Help us improve your AgriChoice experience</p>
</div>

<form id="form1" name="form1" method="post" action="">
    <table align="center" cellpadding="10">
        <tr align="center">
            <td>Feedback</td>
            <td><label for="txt_content"></label>
                <textarea name="txt_content" id="txt_content" cols="45" rows="5" placeholder="Tell us about your experience..."></textarea></td>
        </tr>
        <tr align="center">
            <td colspan="2">
                <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
                <input type="reset" name="btn_reset" id="btn_reset" value="Cancel" />
            </td>
        </tr>
    </table>
</form>

<br />

<!-- Section header for feedback history -->
<div class="section-header">
    <h2 class="section-title">Your Previous Feedback</h2>
</div>

<table align="center" cellpadding="10">
    <tr align="center">
        <td>Sl.No</td>
        <td>Name</td>
        <td>Date</td>
        <td>Content</td>
    </tr>
    <?php  
    $selqry="select * from tbl_feedback f inner join tbl_user u on u.user_id = f.user_id where u.user_id = '".$_SESSION['uid']."'"; 
    $result = $conn -> query($selqry); 
    $i=0; 
    while($row = $result -> fetch_assoc()) {
        $i++; 
    ?>
    <tr align="center">
        <td><?php echo $i;?></td>
        <td><?php echo $row["user_name"] ?></td>
        <td><?php echo $row["feedback_date"] ?></td>
        <td><?php echo $row["feedback_content"] ?></td>
    </tr>
    <?php 
    } 
    ?>
</table>
<?php include("Foot.php"); ?>

</body>
</html>


