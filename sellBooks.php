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

        .sideMenu {
            margin-top: 2px;
            color: white;
        }

        #main {
            font-size: 45px;
            margin-top: 20px;
            cursor: pointer;
            transition: all .6s;
            font-weight: bolder;
        }

        .sidebar {
            position: fixed;
            top: 0px;
            left: 0px;
            height: 100%;
            width: 0px;
            z-index: 1.5;
            padding-top: 100px;
            overflow-x: hidden;
            transition: all .5s;
            background-color: gray;
        }

        .sidebar a {
            padding: 20px 8px 9px 64px;
            font-size: 20px;
            font-weight: bold;
            text-decoration: none;
            color: white;
            display: block;
        }

        .sidebar a:hover {
            color: #ff0000;
            padding-right: 10px;
        }

        .sidebar .closebtn {
            position: absolute;
            top: 0px;
            right: 25px;
            font-size: 36px;
            margin-left: 32px
        }

        .sidebar h3 {
            color: rgb(255, 208, 0);
            margin-left: 25px;
            letter-spacing: 5px;
        }

        .navContent {
            margin-top: 10px;
            width: 100%;
            height: 80%;
            position: relative;
        }
        .library img{
            height:350px; 
            width:450px;
            float: right;
            margin-top: 170px;
            margin-right:20px;
        }
        body {
            /* background-image: url('bookstore.png');
            background-repeat: no-repeat;
            background-attachment: cover;
            
            filter: blur(0.9px); */
            background-color: rgb(184, 179, 194);
            background-size: 100% 100%;
        }
        .bookContent{
            width:75%;
            margin-left:25%;
            margin-top: 3%;
        }
        .bookContent h3{
            margin-left: 16px;
            color: red;
            text-transform: uppercase;
            font-style: italic;

        }
        .bookContent label{
            font-weight: 600px;
            color:black;
            font-size: 25px;
        }
        .bookContent input{
            width:55%;
        }
        .bookContent .uploadImage{
            color: white;
            margin-top:5px;
            margin-bottom: 5px;
            width:15%;
            background-color: black;
            border-radius: 5px;
            border:none;
        
        }
        .bookContent .btn-danger {
            margin-top:6px;
            margin-bottom: 10px;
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
    
    <nav>
        <div class="navContent" style="background-color:transparent">
            <ul>
                <li>
                    <div class="sideMenu">
                        <div id="main" onclick="openFunction()">&#9776;</div>

                        <div id="menu" class="sidebar">
                            <h3>BOOKTHRIFT</h3>
                            <a href="buyBooks.php">BUY BOOKS</a>
                            <a href="sellBooks.php">SELL BOOKS</a>
                            <a href="#" class="closebtn" onclick="closeFunction()">&times;</a>
                        </div>
                    </div>
                </li>


            </ul>
            <ul>
                <h1 style="color: white;margin-left:30%;margin-top:-50px;"> <strong>Welcome to BookThrift Store </strong>
                    <h1>
            </ul>

        </div>
    </nav>
   
    <div class="library">
 
    <img src="images/uploadBooks.png">
    </div>
    <div class=bookContent>
           <h3>Add textbooks to sell:</h3>
    <form action="successupload.php" method="POST" enctype="multipart/form-data">
   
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
    
</body>
<script src="script.js"></script>

</html>