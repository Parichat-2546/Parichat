<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>ปาริชาติ ทัพธานี</title>
</head>

<body>
<h1>ปาริชาติ ทัพธานี</h1>

<form method="post" aciton="">
กรอกแม่สูตรคูณ<input type="number" name="a" autofocus>
<input type="submit" name="Submit" value="OK">
</form>
<hr>

<?php
if(isset($_POST['Submit'])){
	$m = $_POST['a']; // แปลงเป็นพิมพ์เล็กและตัดช่องว่าง
	for($i=1; $i<=12 ; $i++){
		$x = $m*$i ;
		echo number_format($m,0)."  x  ".$i."  =  ". number_format($x,0)."<br>";
		//echo "$m x" .$i."=$x <br>";

		}
}

?>
</body>
</html>