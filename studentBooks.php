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
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>BookThrift</title>
    <meta name="description" content="">
    <link rel='shortcut icon' type='image/x-icon' href="" sizes="32x32">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
    <meta name="generator" content="Hugo 0.72.0">


    <!-- Global site tag (gtag.js) - Google Ads: 826386542 -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=AW-826386542"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'AW-826386542');
        gtag('config', 'UA-137532661-5');
    </script>



    <link rel="stylesheet" href="CSS/style.css">
    <link rel="canonical" href="https://v5.getbootstrap.com/docs/5.0/examples/product/">

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/5.0.0-alpha1/css/bootstrap.min.css" integrity="sha384-r4NyP46KrjDleawBgD5tp8Y7UzmLA05oM1iAEQ17CSuDqnUK2+k9luXQOfXJCJ4I" crossorigin="anonymous">
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.0.0-alpha1/js/bootstrap.min.js" integrity="sha384-oesi62hOLfzrys4LxRF63OJCXdXDipiYWBnvTl9Y9/TRlw5xlKIEHpNyvvDShgf/" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>



    <style>
        .bd-placeholder-img {
            font-size: 1.125rem;
            text-anchor: middle;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }
        
	  body{
		  background-image: url('bookstore.png');
		  background-repeat:no-repeat;
          background-attachment: fixed;
		  background-size: 100% 100%;
	   }

        @media (min-width: 768px) {
            .bd-placeholder-img-lg {
                font-size: 3.5rem;
            }
        }

        .container {
            max-width: 960px;
        }

        nav {
            top: 0;
            width: 100%;
            height: 100px;
            background-color: transparent;
        }

        nav ul li {
            list-style: none;
            display: inline-block;
            margin-left: 2%;
        }

        nav ul li a {
            display: inline-block;
            text-decoration: none;
            font-weight: bold;
            font-family: roman;
            text-decoration: none;

        }

        .navContent {
            margin-top: 10px;
            width: 100%;
            height: 80%;
            position: relative;
        }

        body {
            /* background-image: url('bookstore.png'); */
            /* background-repeat: no-repeat;
            background-attachment: fixed; */
            background-color: gray;
            background-size: 100% 100%;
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

        .flex-equal>* {
            flex: 1;
        }

        @media (min-width: 768px) {
            .flex-md-equal>* {
                flex: 1;
            }
        }
        .sellBooksBtn a{
            float: right;
        }
       .addToCart{
        background-color: white;
        font-size: 20px;
        color:red;
        margin:3px;
        width: 150px;
        text-transform: uppercase;

        border-radius: 5px;
       }
    </style>


</head>

<body>

    <!--  Clickcease.com tracking-->
    <script type='text/javascript'>
        var script = document.createElement('script');
        script.async = true;
        script.type = 'text/javascript';
        var target = 'https://www.clickcease.com/monitor/stat.js';
        script.src = target;
        var elem = document.head;
        elem.appendChild(script);
    </script>
    <noscript>
        <a href='https://www.clickcease.com' rel='nofollow'><img src='https://monitor.clickcease.com/stats/stats.aspx' alt='ClickCease' /></a>
    </noscript>
    <!--  Clickcease.com tracking-->

    <nav class="site-header sticky-top py-1">
        <div class="container d-flex flex-column flex-md-row justify-content-end">
            <a class="py-2 d-none d-md-inline-block" style="color:white;" href="studentLogin.php">Login</a> ||||||||||||||||||
            <a class="py-2 d-none d-md-inline-block" style="color:white;" href="studentBooks.php">Books</a> ||||||||||||||||||
            <a class="py-2 d-none d-md-inline-block" style="color:white;" href="cart.php">Cart</a> ||||||||||||||||||
        </div>
    </nav>
    <section class="top-header">
    <div class="container">
        <div class="col-xs-12 col-md-6 col-sm-12 top-user info-top-left">
            <div class="user-name">
                <p>
                    
        				<h1 style="color: white"> <strong>Welcome to BookThrift Store</strong><h1>
        			
                </p>
            </div>
        </div>
        
    </div>
</section>                    

    <header>
        <!-- <div id="top" class="container box-logo-menu">
            <div class="row">
                <nav class="col-md-12 navigation-menu">


                    <!-- Top Cart -->
                    <!-- <div class="col-md-1 box-shoppingCart" id="boxShoppingCart">
                        <div class="list-product dropdown content-count-cart-header" data-src="/cart/summary" id="cart-top-header">

                        </div>
                    </div>

                </nav>
            </div>
        </div> --> 

    </header>
    <section>

        <section>
            <div class="block-service block-service-opt" style="padding: 10px 0; background-color: white;">
                <div class="container" style="text-align: center; color: black; font-weight: 700; font-size: 18px;">


                    FREE COLLECTION & DELIVERY ON ANY TEXTBOOK ANYWHERE IN SOUTH AFRICA


                </div>
               
            </div><br><br>
            <div class="sellBooksBtn">
                                <!-- <input tabindex="1" type="search" class="form-control search_input search_box" placeholder="Enter the book title to search..." id="searchMainSell" onchange="search('searchMainSell')" style="width: 95%;"> -->
                                <a href="sellBooks.php" class="option-btn">sell books</a>                   
                            </div>
        </section>



 <Section class="bookProducts">
  
  <div class="box-containerBooks">
  <?php  
  include('DBConn.php');
        $select_books = mysqli_query($conn, "SELECT * FROM `sellingtextbooks`") or die('query failed');
        if(mysqli_num_rows($select_books) > 0){
           while($fetch_books = mysqli_fetch_assoc($select_books)){
     ?>
    <form action="" method="post" class="box">
     <img class="image" src="images/<?php echo $fetch_books['bookImage']; ?>" alt="">
     <div class="name"><?php echo $fetch_books['title']; ?></div>
     <div class="name">Author: <?php echo $fetch_books['author']; ?></div>
     <div class="name">Year: <?php echo $fetch_books['publishedYear']; ?></div>
     <div class="name">Condition: <?php echo $fetch_books['bookCondition']; ?></div>
     <div class="price">R<?php echo $fetch_books['price']; ?></div>
     <input type="number" min="1" name="book_quantity" value="1" class="qty">
     <input type="hidden" name="book_name" value="<?php echo $fetch_books['title']; ?>">
     <input type="hidden" name="book_author" value="<?php echo $fetch_books['author']; ?>">
     <input type="hidden" name="book_price" value="<?php echo $fetch_books['price']; ?>">
     <input type="hidden" name="book_image" value="<?php echo $fetch_books['bookCondition']; ?>">
     <input type="submit" value="add to cart" name="add_to_cart" class="addToCart">
    </form>
   <?php
        }
     }else{
        echo '<p class="empty">no products added yet!</p>';
     }
     ?>
       </Section>	
 




</body>

</html>