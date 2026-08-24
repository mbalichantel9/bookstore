<?php
if(isset($_POST['add_to_cart']))
{
session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:studentLogin.php');
}
addItem($user_id,$_POST['book_name'],$_POST['book_price'], $_POST['book_image'],$_POST['book_quantity'],$_POST['book_author']);
}
function  addItem($user_id,$product_name,$product_price,$product_image,$product_quantity,$product_author)
{
    
    include 'DBConn.php';
    $book_name =$product_name;
    $book_price = $product_price;
    $book_image = $product_image;
    $book_quantity =$product_quantity;
    $book_author=$product_author;
    $check_cart_numbers = mysqli_query($conn, "SELECT * FROM `cart` WHERE name = '$book_name' AND userID = '$user_id'") or die('query failed');
 
    if(mysqli_num_rows($check_cart_numbers) > 0){
       $message[] = 'already added to cart!';
    }else{
       mysqli_query($conn, "INSERT INTO `cart`(userID, name, price, quantity, image,author) VALUES('$user_id', '$book_name', '$book_price', '$book_quantity', '$book_image','$book_author')") or die('query failed');
       $message[] = 'product added to cart!';
    }

}
?>







<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
    <meta name="generator" content="Hugo 0.72.0">
    <title>Welcome page</title>

    <link rel="canonical" href="https://v5.getbootstrap.com/docs/5.0/examples/product/">
    <link rel=" Stylesheet" href="css/style">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/5.0.0-alpha1/css/bootstrap.min.css"
        integrity="sha384-r4NyP46KrjDleawBgD5tp8Y7UzmLA05oM1iAEQ17CSuDqnUK2+k9luXQOfXJCJ4I" crossorigin="anonymous">
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.0.0-alpha1/js/bootstrap.min.js"
        integrity="sha384-oesi62hOLfzrys4LxRF63OJCXdXDipiYWBnvTl9Y9/TRlw5xlKIEHpNyvvDShgf/"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"
        integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo"
        crossorigin="anonymous"></script>
        <link rel="stylesheet" href="CSS/style.css">




    <style>
        .bd-placeholder-img {
            font-size: 1.125rem;
            text-anchor: middle;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }

        @media (min-width: 768px) {
            .bd-placeholder-img-lg {
                font-size: 3.5rem;
            }
        }
    
        .container {
            max-width: 960px;
        }

        .site-header {
            background-color: rgba(0, 0, 0, .85);
            -webkit-backdrop-filter: saturate(180%) blur(20px);
            backdrop-filter: saturate(180%) blur(20px);
        }

        .site-header a {
            color: #727272;
            transition: color .15s ease-in-out;
        }

        .site-header a:hover {
            color: #fff;
            text-decoration: none;
        }

		.background {
				background-image: url(library-book-bookshelf-read.jpg);
		}
		.image{
			background-image: url(InfoTech.jpg);
		}
		.image2{
			background-image: url(Humanities-Faculty_MARKETING-MANAGEMENT-N4-N6-1-300x300.jpg);
		}
		.image3{
			background-image: url(effective-business-communication.jpg);
		}

        .flex-equal>* {
            flex: 1;
        }

        @media (min-width: 768px) {
            .flex-md-equal>* {
                flex: 1;
            }
        }
        .main{
            background-image: url(images/library-book-bookshelf-read.jpg);
        }
        
        .bookContent{
            width: 100%;
        }


.containerBooks {
    display: inline-block;
    margin-left:10%;
    width:80%;

}

.containerBooks .box
{
    display: inline-block;
    width: 25%;
    margin-left: 5%;
    padding-left: 65px;
    padding-top: 10px;
}

.containerBooks .box .addToCart{
    color:white;
    background-color: red;
    border-radius: 5px;
    text-transform: uppercase;
    width: 150px;
    margin:3px;
}
.qty{
    border: 2px solid black;
}
.footer a{
    color:red;
    width:100%;
    font-size: large;
    font-style: italic;
    margin: 2px;
}
      
        </style>
</head>

<body>
	
    <nav class="site-header sticky-top py-1">
        <div class="container d-flex flex-column flex-md-row justify-content-end">
            <a class="py-2 d-none d-md-inline-block" style="color:white;" href="studentLogin.php">Login</a> ||||||||||||||||||
            <a class="py-2 d-none d-md-inline-block" style="color:white;" href="studentBooks.php">Books</a> ||||||||||||||||||
            <a class="py-2 d-none d-md-inline-block" style="color:white;" href="cart.php">Cart</a> ||||||||||||||||||
            <a class="py-2 d-none d-md-inline-block" style="color:white;" href="Orders.php">Orders</a> ||||||||||||||||||
        </div>
    </nav>
<div class="main">
<div class="position-relative overflow-hidden p-3 p-md-5 m-md-3 text-center " >
        
		<div class="col-md-5 p-lg-5 mx-auto my-5">
            <h1 class="display-4 font-weight-normal" style="color:white" >Welcome to the Book Thrift Store</h1>
            <h5 class="lead font-weight-normal" style="color:white">Shop any book of your choice as they come in different categories and styles</h5>
            <a class="btn btn-outline-secondary" style="background-color:white; color:grey" href="studentBooks.php">EXPLORE</a>
        </div>
        </div>
	
</div>
   
	<center>
	<div class="d-md-flex flex-md-equal w-100 my-md-3 pl-md-3">
	<h1>Most trusted used books seller and buyer</h1>
	</div>
	</center>
	
    <div class="d-md-flex flex-md-equal w-100 my-md-3 pl-md-3">
        <div class="bg-dark mr-md-3 pt-3 px-3 pt-md-5 px-md-5 text-center text-white overflow-hidden">
            <div class="my-3 py-3">   
                <p class="lead">As a student, you are able to buy used books from the store at any given time and you can access the site using any device 
				that has internet connection. You buy a buy when you see it available, there is no ordering of books because books are available per seller.</p>	
            </div>
        </div>
        <div class="bg-light mr-md-3 pt-3 px-3 pt-md-5 px-md-5 text-center overflow-hidden">
            <div class="my-3 p-3">
                <p class="lead">As a student, you are able to sell your books to the store at any given time and you can access the site using any device that has internet 
				connection. Selling a book gives you the right to charge the amount you see fit and if the buyer agrees with the amount they can go on to 
				purchase the book. Until there is a buyer for the book, the book will remain in store until someone buys it.</p>
            </div>
        </div>
    </div>
	
	<center>
	<div>
	<div class="d-md-flex flex-md-equal w-100 my-md-3 pl-md-3">
	<h1>Featured Books</h1>
	</div>
	<div>
	<h2 class="lead">Check out available and on the market books</h2>
	</div>
	</div>
	</center>
    
   
   <div class="bookContent">

    <Section class="bookProducts">
  
   <div class="containerBooks">
   <?php  
   include('DBConn.php');
         $select_books = mysqli_query($conn, "SELECT * FROM `sellingtextbooks` LIMIT 3") or die('query failed');
         if(mysqli_num_rows($select_books) > 0){
            while($fetch_books = mysqli_fetch_assoc($select_books)){
      ?>
     <form action="" method="post" class="box">
      <img class="image" src="images/<?php echo $fetch_books['bookImage']; ?>" alt="">
      <div class="name"><?php echo $fetch_books['title']; ?></div>
      <div class="name"><?php echo $fetch_books['author']; ?></div>
      <div class="price">R<?php echo $fetch_books['price']; ?></div>
      <input type="number" min="1" name="book_quantity" value="1" class="qty">
      <input type="hidden" name="book_name" value="<?php echo $fetch_books['title']; ?>">
      <input type="hidden" name="book_author" value="<?php echo $fetch_books['author']; ?>">
      <input type="hidden" name="book_price" value="<?php echo $fetch_books['price']; ?>">
      <input type="hidden" name="book_image" value="<?php echo $fetch_books['bookImage']; ?>">
      <input type="submit" value="add to cart" name="add_to_cart" class="addToCart">
     </form>
    <?php
         }
      }else{
         echo '<p class="empty">no products added yet!</p>';
      }
      ?>

        </Section>	
   </div>
    <footer class="footer bg-light" style="color:black">
        <div class="row">
            <div class="col-12 col-md">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor"
                    stroke-linecap="round" stroke-linejoin="round" stroke-width="2" class="d-block mb-2" role="img"
                    viewBox="0 0 24 24">
                    <title>Product</title>
                    <circle cx="12" cy="12" r="10" />
                    <path
                        d="M14.31 8l5.74 9.94M9.69 8h11.48M7.38 12l5.74-9.94M9.69 16L3.95 6.06M14.31 16H2.83m13.79-4l-5.74 9.94" />
                </svg>
                <small class="d-block mb-3 text-muted">&copy; 2017-2020</small>
            </div>
            <div class="col-6 col-md">
                <div class="footer">
                <h5>Features</h5>
                <ul class="list-unstyled text-small">
                    <li><a class="link-secondary" href="welcomePage.php">HOME</a></li>
                    <li><a class="link-secondary" href="studentLogin.php">LOGIN</a></li>
                    <li><a class="link-secondary" href="studentLogin.php">ADMIN</a></li>
                    <li><a class="link-secondary" href="studentBooks">STUDENT BOOKS</a></li>
                    <li><a class="link-secondary" href="sellBooks">SELL BOOKS</a></li>
                    <li><a class="link-secondary" href="cart.php">CART</a></li>
                </ul>
                </div>
            </div>
        
        </div>
    </footer>

</body>

</html>