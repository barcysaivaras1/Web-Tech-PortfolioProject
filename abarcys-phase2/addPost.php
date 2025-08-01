<?php 
    session_start();
?>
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
        $blog_title = $_POST["title"];
        $blog_content = $_POST["Blog"];
        $blog_date = date("Y-m-d H:i:s");
        $blog_id = $_SESSION["UserID"];

        $sql = "INSERT INTO blogposts (blogTitle, blogContent, blogDate, ID)
        VALUES ('$blog_title', '$blog_content', '$blog_date', '$blog_id')";
        if($conn->query($sql) === TRUE){
            header("Location: viewBlog.php");
        }
        else{
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
        $conn->close();
        }
?>