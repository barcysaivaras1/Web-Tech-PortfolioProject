<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="CSS_Files/reset.css">
    <link rel="stylesheet" href="CSS_Files/WebsiteStyle.css">
    <link rel="stylesheet" href="CSS_Files/Blog.css">
    <link rel="stylesheet" href="CSS_Files/WebsiteStyle_mobile.css" media="screen and (max-width:768px)">
    <link rel="stylesheet" href="CSS_Files/Blog_mobile.css" media="screen and (max-width:768px)">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Source+Code+Pro:wght@300&display=swap" rel="stylesheet">

    <title>Blog</title>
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

    <section id="MainBlock">
        <hgroup>
            <h2>Add Blog</h2>
        </hgroup>
        <form method="POST" action="addPost.php" id="blogForm">
            <fieldset id="PostBlog">
                <p>
                    <input type="text" name="title" id="title" maxlength = "50" placeholder="Title...">
                </p>
                <p>
                    <textarea name="Blog" id="blogContent" maxlength = "500" placeholder="Enter your text here..."></textarea>
                </p>
                <p>
                    <input type="submit" name="" id="Post" value="Post">
                    <input type="reset" name="" id="reset" value="Clear">
                </p>
            </fieldset>
        </form>
        <script src="addEntry.js"></script>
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

