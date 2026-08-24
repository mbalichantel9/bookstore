<html>  
<head>
    <meta http-equiv="Content-Type" 
        content="text/html; charset=UTF-8">
  
    <title>Register</title>
  
    <link rel="stylesheet" href=
"https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">

    <style>

body{
    background-color: lightgray;
}

 .content{
margin:10% 25% 10% 30%;
background-color: lightslategrey;
border:3px solid grey;
width: 40%;
height:70%;
 }
 .box{
    width:50%;
    margin:2px;
 }
 .content a{
    color:white;
    text-transform: uppercase;
 }
 .content a:hover{
    color: red;
 }
 .btn-danger{
    width:25%;
    margin: 2% 0 0 12%;
 }

</style>
</head> 
<body>
    <div class=content>
    <div class="container mt-5">
        <h1>User Registration</h1>
        <form action="studentRegister.php" method="POST">
            <div class="form-group">
                <label>Name</label>
                <input type="text" 
                    class="form-control" 
                    placeholder="Name" 
                    name="name" />
            </div>
  
			<div class="form-group">
                <label>User Number</label>
                <input type="text" 
                    class="form-control" 
                    placeholder="UserID" 
                    name="userID" />
            </div>
            <div class="form-group">
              <select name="userType" class="box">
                <option value="user">user</option>
                <option value="admin">admin</option>
              </select>
              </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" 
                    class="form-control" 
                    placeholder="Password" 
                    name="studPassword" />
            </div>
  
            <div class="form-group">
                <input type="submit" 
                    value="Back" 
                    class="btn btn-danger" 
                    name="btnBack">
					
				<input type="submit" 
                    value="Register" 
                    class="btn btn-danger" 
                    name="btnRegister">
            </div>			
        </form>
    </div>
  
<?php
include('DBConn.php');
	if(isset($_POST['btnRegister'])){
 

	//checking connectivity
	if($conn === false){
	die("Error: Could not connect. " . mysqli_connect_error());
	}

	//Taking all 5 values from the form data(input)
	$name = $_POST['name'];
	$userID = $_POST['userID'];
    $userType = $_POST['userType'];
	$studPassword = md5($_POST['studPassword']);

      
	//Inserting queries

	$sql = "Insert Into users(name,userID,password,userType) Values('$name', '$userID', '$studPassword', '$userType')";
	if(mysqli_query($conn, $sql)){
		echo "<h3>New user registered successfully.<a href=studentLogin.php>LOGIN</a></h3>";
	}else{
		echo "ERROR: Student not registered" . $sql . mysqli_error($conn);
	}

	//close connection

	mysqli_close($conn);
	}	
	
	else if(isset($_POST['btnBack'])){
		header("Location:studentLogin.php");
		
	}
?>
</div>
</body> 
</html>