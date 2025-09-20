<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>ปาริชาติ ทัพธานี</title>
</head>

<body>
<h1>ปาริชาติ ทัพธานี</h1>

<form method="post" aciton="">
รหัสนิสิต<input type="number" name="a" autofocus>
<input type="submit" name="Submit" value="OK">
</form>
<hr>

<?php
if(isset($_POST['Submit'])){
	$id = $_POST['a']; // แปลงเป็นพิมพ์เล็กและตัดช่องว่าง
	echo"รหัสนิสิต:".$id."<br>";
	$y = substr($id,0,2);
	echo "<img src='http://202.28.32.211/picture/student/{$y}/{$id}.jpg' width='300'>";
}

?>
</body>
</html>