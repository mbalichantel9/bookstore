


<html>  
<head>
    <meta http-equiv="Content-Type" 
        content="text/html; charset=UTF-8">
  
    <title>Student Login</title>
  
    <link rel="stylesheet" href=
"https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">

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
<div class="content">
        <!-- <div class="container " style="background-color:black">
            <a href="adminLogin.php">Login as administrator</a> || <a href="studentRegister.php">Register new student</a>
        </div> -->
    

    <div class="container mt-5">
        <h1>Enter Login Details</h1>
        <form action="studentLogin.php" method="POST">
		
            <div class="form-group">
                <label>User Number</label>
                <input type="text" 
                    class="form-control" 
                    placeholder="UserID" 
                    name="userID" />
            </div>
			
			<div class="form-group">
                <label>Username</label>
                <input type="text" 
                    class="form-control" 
                    placeholder="Username" 
                    name="userName" />
            </div>
			
            <div class="form-group">
                <label>Password</label>
                <input type="password" 
                    class="form-control" 
                    placeholder="Password" 
                    name="password" />
            </div>
  
            <div class="form-group">
                <input type="submit" 
                    value="Login" 
                    class="btn btn-danger" 
                    name="btnLogin">
					
				<input type="submit" 
					
                    value="Register" 
                    class="btn btn-danger" 
                    name="btnRegister">
            </div>
			
        </form>
    </div>
<?php
include 'DBConn.php';

session_start();
	if(isset($_POST['btnLogin']))
   {
        $ID = mysqli_real_escape_string($conn, $_POST['userID']);
        $pass = mysqli_real_escape_string($conn, md5($_POST['password']));
     
        $select_users = mysqli_query($conn, "SELECT * FROM `users` WHERE userID = '$ID' AND password = '$pass'") or die('query failed');
     
        if(mysqli_num_rows($select_users) > 0){
     
           $row = mysqli_fetch_assoc($select_users);
     
           if($row['userType'] == 'admin'){
     
              $_SESSION['admin_name'] = $row['name'];
              $_SESSION['admin_id'] = $row['id'];
              header('location:adminBookChanges.php');
     
           }elseif($row['userType'] == 'user'){
     
              $_SESSION['user_name'] = $row['name'];
              $_SESSION['user_id'] = $row['id'];
              header('location:WelcomePage.php');
     
           }
     
        }else{
           $message[] = 'incorrect email or password!';
        }
    }elseif(isset($_POST['btnRegister'])) {
        
        header("Location:studentRegister.php");
    }
     ?>

</div>
</body> 
</html>