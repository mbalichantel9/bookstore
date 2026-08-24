<?php 
include 'DBConn.php';

$file = fopen("userData.txt","r");

$sql = mysqli_query($conn,"Select * From student");

if($sql ==true){
  $sql = mysqli_query($conn,"DROP TABLE student");
  $sql = mysqli_query($conn,"CREATE TABLE student(studentID VARCHAR(10), studName VARCHAR(20),studEmail VARCHAR(30),studPassword VARCHAR(50));");

}else{
	echo "ERROR: Hush! Sorry table not found $sql." . mysqli_error($conn);
}

while(!feof($file))
{
    $stuff= fgets($file);
    $moreSTUFF = explode(" ",$stuff);
    list($studID,$studName,$email,$password) = $moreSTUFF;
    $query2 = "INSERT INTO student(studentID,studNAme,studEmail,studPassword) VALUES('$studID','$studName','$email','$password')";
    $slql=mysqli_query($conn,$query2);
   
}
fclose($file);

if($slql ==true){
  $slql=mysqli_query($conn,$query2);
}else{
	echo "ERROR: Hush! Sorry table not found $slql." . mysqli_error($conn);
}


?>