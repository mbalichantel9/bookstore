<?php 
include 'DBConn.php';

$file = fopen("myBookstore.txt","r");

$sql = mysqli_query($conn,"Select * From book");

if($sql ==true){
  $sql = mysqli_query($conn,"DROP TABLE book");
  $sql = mysqli_query($conn,"CREATE TABLE book(Title VARCHAR(100), Author VARCHAR(80),PublishedYear  VARCHAR(10) ,Price VARCHAR(10));");

}else{
    $sql = mysqli_query($conn,"CREATE TABLE book(Title VARCHAR(100), Author VARCHAR(80),PublishedYear VARCHAR(10) ,Price VARCHAR(10));");
	echo "ERROR: Hush! Sorry table not found $sql." . mysqli_error($conn);
}

while(!feof($file))
{
    $stuff= fgets($file);
    $moreSTUFF = explode(",",$stuff);
    list($Title,$Author,$PublishedYear,$Price) = $moreSTUFF;
    $query2 = "INSERT INTO book VALUES('$Title','$Author','$PublishedYear','$Price')";
    $slql=mysqli_query($conn,$query2);
   
}
fclose($file);

if($slql ==true){
  $slql=mysqli_query($conn,$query2);
}else{
    echo "$Title";
	echo "ERROR: Hush! Sorry table not found $slql." . mysqli_error($conn);
}


?>