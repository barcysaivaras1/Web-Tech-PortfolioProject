<?php  
    session_start();
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="CSS_Files/reset.css">
    <link rel="stylesheet" href="CSS_Files/WebsiteStyle.css">
    <link rel="stylesheet" href="CSS_Files/MainPage.css">
    <link rel="stylesheet" href="CSS_Files/WebsiteStyle_mobile.css" media="screen and (max-width:768px)">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Source+Code+Pro:wght@300&display=swap" rel="stylesheet">
    <title>My Portfolio</title>
</head>
<body>
    <!-- This will be the code for the banner which will be present in every page -->
    <section id="PageBanner">
        <hgroup>
            <h2><a href="MainPage.php">Aivaras Barcys</a></h2>
        </hgroup>
        <nav>
            <ul>
                <li><a href="AboutMe.html">About Me</a></li>
                <li><a href="Experience.html">Experience/Education</a></li>
                <li><a href="Projects.html">Projects</a></li>
                <li><a href="viewBlog.php">Blog</a></li>
            </ul>
        </nav>
    </section>


    <!-- This will be the code for the main page -->
    <section id="MainPage">
        <hgroup>
            <h1 id="name">AB</h1>
            <h2 id="welcome">Welcome to my Portfolio</h2>
        </hgroup>
        <article id="login">
            <?php 
                if(isset($_SESSION["UserID"])){
                    echo"<a href='logout.php' id='logBox'>LOG OUT</a>";
                }
                else{
                    echo"<a href='login.php' id='logBox'>Log in</a>";
                }
            ?>
        </article>
    </section>

    <!-- This will be the code for the footer that will appear on every page -->
    <footer>
            <p id="copyright">Aivaras Barcys @Copyright 2023</p>
            <ul id="details">
                <li>Contact Details</li>
                <li>Email Address : ec22409@qmul.ac.uk</li>
                <li>Phone Number : 074973612</li>
            </ul>
    </footer>

</body>
</html>