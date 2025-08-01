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
    <link rel="stylesheet" href="CSS_Files/blogView.css">
    <link rel="stylesheet" href="CSS_Files/WebsiteStyle_mobile.css" media="screen and (max-width:768px)">
    <link rel="stylesheet" href="CSS_Files/blogView_mobile.css" media="screen and (max-width:768px)">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Source+Code+Pro:wght@300&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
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
    <!-- This will be the code for the View Blog Page -->
    <section id="viewBlog">
        <form action="viewBlog.php" method="GET" id="blogFilter">
            <fieldset id="filter">
                <select name="month" id="Month">
                    <option value="-1">Choose a month</option>
                    <option value="0">All Months</option>
                    <option value="1">Jan</option>
                    <option value="2">Feb</option>
                    <option value="3">Mar</option>
                    <option value="4">Apr</option>
                    <option value="5">May</option>
                    <option value="6">Jun</option>
                    <option value="7">Jul</option>
                    <option value="8">Aug</option>
                    <option value="9">Sep</option>
                    <option value="10">Oct</option>
                    <option value="11">Nov</option>
                    <option value="12">Dec</option>
                </select>
                <input type="submit" name="submit" id="submit" value="Apply Filter">
            </fieldset>
        </form>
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
            if(isset($_SESSION["UserID"])){
                echo"<a href='addEntry.php'>";
                echo"<button type='button' name='addPost' id='addpost'>Add Post</button></a>";
            }
            
            
            $sql = "SELECT * FROM blogposts";
            //FILTERING SECTION
            if($_SERVER['REQUEST_METHOD'] == 'GET'){
                if(isset($_GET["month"])){
                    $filter = $_GET["month"];
                    if($filter <=0){
                        $sql = "SELECT * FROM blogposts";
                    }
                    else{
                        $sql = "SELECT * FROM blogposts WHERE MONTH(blogDate)='$filter'";
                    }
                }
            }

            $result = mysqli_query($conn,$sql);
            $counter = 0;
            $blogArray = array();
            if(mysqli_num_rows($result)>0){
                while($row = mysqli_fetch_assoc($result)){
                    $orgDate = $row["blogDate"];
                    $blogArray[$counter] =  $orgDate;
                    $counter++;
                }
                for($i=0;$i<(count($blogArray)-1);$i++){
                    for($j=0;$j<((count($blogArray)-1)-$i);$j++){
                        if($blogArray[$j]>$blogArray[$j+1]){
                            $swap = $blogArray[$j];
                            $blogArray[$j] = $blogArray[$j+1];
                            $blogArray[$j+1] = $swap;
                        }
                    }
                }
                $counter = 0;
                for($i=(count($blogArray)-1);$i>=0;$i--){
                    $sql = "SELECT * FROM blogposts WHERE blogDate='$blogArray[$i]'";
                    $result = mysqli_query($conn,$sql);
                    if(mysqli_num_rows($result)>0){
                        while($row = mysqli_fetch_assoc($result)){
                            $orderID = $row["orderID"];
                            $title = $row["blogTitle"];
                            $content = $row["blogContent"];
                            $orgDate = $blogArray[$i];
                            $date = date("jS F Y, H:i",strtotime($orgDate));
                            echo"<section id='blogPost'>";
                            echo"<hgroup id='blogTop'>";
                            echo"<h1 class='blogTitle'>{$title}</h1>";
                            echo"<h2 class='blogDate'><i class='fa fa-clock-o'></i> {$date} UTC</h2>"; 
                            echo"</hgroup>";
                            echo"<p class='blogContent'>{$content}</p>";

                            $sql2 = "SELECT * FROM blogcomments WHERE orderID='$orderID'";
                            $result2 = mysqli_query($conn,$sql2);
                            if(mysqli_num_rows($result2)>0){
                                echo'<section id="CommentSection">';
                                echo'<h2 id="commentHead">Comment Section</h2>';
                                while($row2 = mysqli_fetch_assoc($result2)){
                                    $commentID = $row2["comment_id"];
                                    $comment = $row2["comment_content"];
                                    echo"<p id='comment'>$comment<p>";
                                    if(isset($_SESSION["UserID"])){
                                        if($_SESSION["UserID"] == 4){
                                            echo"<form method='POST' action='commentRemove.php'>";
                                            echo"<input type='submit' name='$commentID' id='Delete' value='Delete Comment'></form>";
                                        }
                                    }
                                }
                                echo'</section>';
                            }


                            if(isset($_SESSION["UserID"])){
                                echo'<form action="commentAdd.php" method="POST" id="blogComment">';
                                echo'<fieldset id="commentField">';
                                echo"<textarea name='comment{$row["orderID"]}' id='blogComment' maxlength = '255' placeholder='Write a Comment...'></textarea>";
                                echo"<input type='submit' name='submit{$row["orderID"]}' id='submitComment' value='Submit Comment' >";
                                echo"</fieldset>";
                                echo"</form>";
                                $counter++;
                            }
                            if(isset($_SESSION["UserID"])){
                                if($_SESSION["UserID"] == 4){
                                    echo"<form method='POST' action='removePost.php'>";
                                    echo"<input type='submit' name='$orderID' id='DeletePost' value='Delete Post'></form>";
                                }
                            }
                            echo"<hr></section>"; 
                        }
                    }
                    else{
                        echo "Error: " . $sql . "<br>" . $conn->error;
                    }
                }
            }
            else{
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
            $conn->close();
        ?>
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