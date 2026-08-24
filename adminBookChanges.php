<?php

include 'DBConn.php';
include 'successupload.php';
session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:studentLogin.php');
};

if(isset($_POST['add_books'])){
uploadBook();
}

if(isset($_GET['delete'])){
   $delete_id = $_GET['delete'];
   $delete_image_query = mysqli_query($conn, "SELECT bookImage FROM `sellingtextbooks` WHERE bookID = '$delete_id'") or die('query failed');
   $fetch_delete_image = mysqli_fetch_assoc($delete_image_query);
   unlink('Images/'.$fetch_delete_image['bookImage']);
   mysqli_query($conn, "DELETE FROM `sellingtextbooks` WHERE bookID = '$delete_id'") or die('query failed');
   header('location:adminBookChanges.php');
}

if(isset($_POST['update_product'])){

   $update_p_id = $_POST['update_b_id'];
   $update_name = $_POST['update_name'];
   $update_Year = $_POST['update_Year'];
   $update_author = $_POST['update_author'];
   $update_Condition = $_POST['update_Condition'];
   $update_description = $_POST['updateupdate_Description'];
   $update_price = $_POST['update_price'];

   mysqli_query($conn, "UPDATE `sellingtextbooks` SET title = '$update_name', price = '$update_price' WHERE bookID = '$update_b_id'") or die('query failed');

   $update_image = $_FILES['update_image']['name'];
   $update_image_tmp_name = $_FILES['update_image']['tmp_name'];
   $update_image_size = $_FILES['update_image']['size'];
   $update_folder = 'Images/'.$update_image;
   $update_old_image = $_POST['update_old_image'];

   if(!empty($update_image)){
      if($update_image_size > 2000000){
         $message[] = 'image file size is too large';
      }else{
         mysqli_query($conn, "UPDATE `books` SET image = '$update_image' WHERE id = '$update_p_id'") or die('query failed');
         move_uploaded_file($update_image_tmp_name, $update_folder);
         unlink('Images/'.$update_old_image);
      }
   }

   header('location:adminBookChanges.php');

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>books</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <link rel="stylesheet" href="css/admin_style.css">

</head>
<body>
   
<?php include 'adminPage.php'; ?>

<!-- product CRUD section starts  -->

<section class="add-books">

   <h1 class="title">shop books</h1>

   <form  method="POST" enctype="multipart/form-data">
   
   <div class="form-group">
           <label>Title</label>
           <input type="text" 
               class="form-control" 
               placeholder="Title" 
               name="title" 
               required/>
              
       </div>
       <div class="form-group">
           <label>Author</label>
           <input type="text" 
               class="form-control" 
               placeholder="Author" 
               name="author"
               required />
       </div>
       
       <div class="form-group">
           <label>Published Year</label>
           <input type="text" 
               class="form-control" 
               placeholder="Year published" 
               name="publishedYear"
               required />
       </div>
       
       <div class="form-group">
           <label>Price</label>
           <input type="text" 
               class="form-control" 
               placeholder="Book price" 
               name="price" 
               required />
       </div>

       <div class="form-group">
           <label>Book Condition</label>
           <input type="text" 
               class="form-control" 
               placeholder="Book condition" 
               name="bookCondition" 
               required/>
       </div>
       <div class="form-group">
           <label>Description</label>
           <input type="text" 
               class="form-control" 
               placeholder="Book description" 
               name="bookDescription" 
               required/>
       </div>
       <div class="form-group">
       <label>Image</label>
           <input type="file"
           class="form-control" 
           placeholder="Upload textbook image" 
           name="bookImage"
           required>
       </div>

      <div class="form-group">
           <input type="submit" 
               value="UPLOAD TEXTBOOK" 
               class="btn btn-danger" 
               name="btnUploadTextbook">
               
         
       </div>
   </form>
   

</section>

<!-- bookd CRUD section ends -->

<!-- show books  -->

<section class="show-books">

   <div class="box-container">

      <?php
         $select_books = mysqli_query($conn, "SELECT * FROM `sellingtextbooks`") or die('query failed');
         if(mysqli_num_rows($select_books) > 0){
            while($fetch_books = mysqli_fetch_assoc($select_books)){
      ?>
      <div class="box">
         <img src="Images/<?php echo $fetch_books['bookImage']; ?>" alt="">
         <div class="name"><?php echo $fetch_books['title']; ?></div>
         <div class="name"><?php echo $fetch_books['author']; ?></div>
         <div class="name"><?php echo $fetch_books['publishedYear']; ?></div>
         <div class="name"><?php echo $fetch_books['bookCondition']; ?></div>
         <div class="price">R<?php echo $fetch_books['price']; ?></div>
         <a href="admiBookChanges.php?update=<?php echo $fetch_books['bookID']; ?>" class="option-btn">update</a>
         <a href="adminBookChanges.php?delete=<?php echo $fetch_books['bookID']; ?>" class="delete-btn" onclick="return confirm('delete this product?');">delete</a>
      </div>
      <?php
         }
      }else{
         echo '<p class="empty">no books added yet!</p>';
      }
      ?>
   </div>

</section>

<section class="edit-product-form">

   <?php
      if(isset($_GET['update'])){
         $update_id = $_GET['update'];
         $update_query = mysqli_query($conn, "SELECT * FROM `sellingtextbooks` WHERE bookID = '$update_id'") or die('query failed');
         if(mysqli_num_rows($update_query) > 0){
            while($fetch_update = mysqli_fetch_assoc($update_query)){
   ?>
   <form action="" method="post" enctype="multipart/form-data">
      <input type="hidden" name="update_p_id" value="<?php echo $fetch_update['bookID']; ?>">
      <input type="hidden" name="update_old_image" value="<?php echo $fetch_update['bookImage']; ?>">
      <img src="Images/<?php echo $fetch_update['bookImage']; ?>" alt="">
      <input type="text" name="update_name" value="<?php echo $fetch_update['title']; ?>" class="box" required placeholder="enter book title">
      <input type="text" name="update_author" value="<?php echo $fetch_update['author']; ?>" class="box" required placeholder="enter Author">
      <input type="text" name="update_year" value="<?php echo $fetch_update['publishedYear']; ?>" class="box" required placeholder="enter Year">
      <input type="text" name="update_Condition" value="<?php echo $fetch_update['bookCondition']; ?>" class="box" required placeholder="enter Condition">
      <input type="text" name="update_Description" value="<?php echo $fetch_update['bookDescription']; ?>" class="box" required placeholder="enter Description">
      <input type="number" name="update_price" value="<?php echo $fetch_update['price']; ?>" min="0" class="box" required placeholder="enter book price">
      <input type="file" class="box" name="update_image" accept="image/jpg, image/jpeg, image/png">
      <input type="submit" value="update" name="update_product" class="btn">
      <input type="reset" value="cancel" id="close-update" class="option-btn">
   </form>
   <?php
         }
      }
      }else{
         echo '<script>document.querySelector(".edit-product-form").style.display = "none";</script>';
      }
   ?>

</section>







<!-- custom admin js file link  -->
<script src="js/admin_script.js"></script>

</body>
</html>