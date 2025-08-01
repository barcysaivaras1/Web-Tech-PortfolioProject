<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link rel="stylesheet" href="CSS_Files/reset.css">
    <link rel="stylesheet" href="CSS_Files/WebsiteStyle.css">
    <link rel="stylesheet" href="CSS_Files/LogIn.css">
    <link rel="stylesheet" href="CSS_Files/WebsiteStyle_mobile.css" media="screen and (max-width:768px)">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Source+Code+Pro:wght@300&display=swap" rel="stylesheet">

    <title>Log In</title>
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



     <!-- This will be the code for the Log in page -->
    <section id="MainBlock">
        <hgroup>
            <h2>Log In</h2>
        </hgroup>
        <form method="POST" action="login.php">
            <fieldset id="loginDetails">
                <p>
                    <label for="Email">Email : </label><br>
                    <input type="email" name="email" id="email" placeholder="Enter your email..." required>
                </p>
                <p>
                    <label for="Password">Password : </label><br>
                    <input type="password" name="Pass" id="password" placeholder="Enter your password..." required>
                </p>
                <p>
                    <input type="submit" name="" id="submit">
                    <input type="reset" name="" id="reset">
                </p>
            </fieldset>
        </form>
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

<?php 
    $servername = "127.0.0.1";
    $username = "root";
    $password = "";
    $dbname = "ecs417";
    // Creates connection
    $conn = new mysqli($servername, $username, $password, $dbname);
    // Checks connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    if ($_SERVER['REQUEST_METHOD'] == 'POST'){
        $email = $_POST["email"];
        $user_password = $_POST["Pass"];


        $sql = "SELECT * FROM users WHERE email='$email' AND password='$user_password'" ;
        $result = mysqli_query($conn,$sql);
        if(mysqli_num_rows($result)){
            $row = mysqli_fetch_assoc($result);
            session_start();
            $_SESSION['UserID'] = $row["ID"];
            header("Location: addEntry.php");
        }
        else{
            echo"<script>alert('Invalid Log In details. Please try again')</script>";
        }
        $conn->close();
        }
    if(isset($_SESSION['UserID']))
    {
        echo"<h1>Welcome</h1>";
        echo"Hello User#{$_SESSION['UserID']}<br>";
        echo"<a href=\"logout.php\">Log Out</a>";
    }

?>