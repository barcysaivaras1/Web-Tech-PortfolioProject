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
     //COMMENTING SECTION
     if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $sql = "SELECT * FROM blogposts";
        $result = mysqli_query($conn,$sql);
        if(mysqli_num_rows($result)>0){
           while($row = mysqli_fetch_assoc($result)){
                if(isset($_POST["{$row["orderID"]}"])){
                    $Post_id = $row["orderID"];
                }
            }
            
        }
        $sql = "DELETE FROM blogposts WHERE orderID='{$Post_id}'";
        if($conn->query($sql) === TRUE){
            header("Location: viewBlog.php");
        }
        else{
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }
    $conn->close();
?>