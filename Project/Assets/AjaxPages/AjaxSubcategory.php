<option>--Select Subcategory--</option>
<?php 
 include("../Connection/Connection.php");
 
			$selectsubcategory = "select * from tbl_subcategory where category_id='".$_GET['cid']."'";
			$row = $conn -> query($selectsubcategory);
			while($data = $row -> fetch_assoc())
			{
		?>
         <option 
       
         value="<?php echo $data["subcategory_id"] ?>"><?php echo $data["subcategory_name"] ?></option>
         <?php } ?>