<meta charset="utf-8">
<?php
if(isset($_GET['fid'])){
	include("connectdb.php");
	$sql = "DELETE FEOM faculty WHERE f_id='{$_GET['fid']}' " ;
	mysqli_query($conn,$sql) or die ("ลบข้อมูลไม่ได้");
    echo "<script>";
    echo "window.locsation =' insert_faculty.php';";
    echo "</script>";
	
	
	}
?>
<table border="1">
  <tr>
    <td>meta charset="utf-8></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td><?php</td></tr><tr><td>&nbsp;</td><td>host = "localhost;</td></tr><tr><td>&nbsp;</td><td>user = "root;</td></tr><tr><td>&nbsp;</td><td>pwd = " ;</td></tr><tr><td>&nbsp;</td><td>dbname = "msu ;</td></tr><tr><td>&nbsp;</td><td>$conn = mysqli_connect($host,$user,$pwd,$dbname );</td></tr><tr><td>&nbsp;</td><td>ysqli_query($conn,"SET NAMES utf8);</td></tr><tr><td>?></td>
  </tr>
</table>
