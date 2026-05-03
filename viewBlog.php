<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="css/reset.css">
        <link rel="stylesheet" href="css/blog.css">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Lobster+Two:ital,wght@0,400;0,700;1,400;1,700&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Oswald:wght@200..700&display=swap" rel="stylesheet">
        <title>My Blog</title>
    </head>
    <body>
        <header id="header">
            <ul>
                <li><a href="index.php"><img src="images/logo.png" alt="Logo"></a></li>
                <li><a href="education.html">Education</a></li>
                <li><a href="projects.html">Projects</a></li>
                <li><a href="skills.html">Skills</a></li>
                <li><a href="viewBlog.php">Blog</a></li>
            </ul>
        </header>
        <article id="blog-article">
            <section id="blog-header">
                <h1>My Blog</h1>
            </section>
            <section id="blog-body">
                <p>This is my blog. I will be posting updates about my projects and skills here.</p>
            </section>
            <aside id="logout-aside">
                <?php
                    if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
                        echo "<p>Welcome, " . $_SESSION["username"] . "!<br><a href=\"logout.php\">Logout</a></p>";
                    }
                    else {
                        echo "<a href=\"login.php\">Login</a>";
                    }
                ?>
            </aside>
            <section id="blog-entries">
                <?php
                    // Bubble sort function to sort entries by TIME_CREATED (newest first)
                    function bubbleSortByDate(&$entries) {
                        $n = count($entries);
                        // Outer loop - number of passes
                        for ($i = 0; $i < $n - 1; $i++) {
                            // Inner loop - comparisons and swaps
                            for ($j = 0; $j < $n - $i - 1; $j++) {
                                // Convert TIME_CREATED to timestamps for comparison
                                $time1 = strtotime($entries[$j]["TIME_CREATED"]);
                                $time2 = strtotime($entries[$j + 1]["TIME_CREATED"]);
                                
                                // If current entry is older than next, swap them
                                // (we want newest first, so older times should move down)
                                if ($time1 < $time2) {
                                    // Swap entries
                                    $temp = $entries[$j];
                                    $entries[$j] = $entries[$j + 1];
                                    $entries[$j + 1] = $temp;
                                }
                            }
                        }
                    }

                    $servername = "127.0.0.1";
                    $dbUsername = "root";
                    $dbPassword = "";
                    $dbname = "blogs";

                    $conn = new mysqli($servername, $dbUsername, $dbPassword, $dbname);

                    if ($conn->connect_error) {
                        die("Connection failed: " . $conn->connect_error);
                    }

                    $sql = "SELECT * FROM blogs";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        // Fetch all entries into an array
                        $entries = array();
                        while($row = $result->fetch_assoc()) {
                            $entries[] = $row;
                        }
                        
                        // Sort entries using bubble sort
                        bubbleSortByDate($entries);
                        
                        // Display sorted entries
                        foreach($entries as $row) {
                            echo '<div class="blog-entry">';
                            echo '<h2>' . $row["TITLE"] . '</h2>';
                            echo '<p>' . $row["POST"] . '</p>';
                            echo '<p class="entry-date">Posted on ' . $row["TIME_CREATED"] . '</p>';
                            echo '</div>';
                        }
                    } else {
                        echo "<p>No blog entries found.</p>";
                    }

                    $conn->close();
                ?>
            </section>
            <section id="blog-form">
                <?php
                    if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
                        echo "<a href=\"addEntry.php\">Add Entry</a>";
                    }
                ?>
            </section>
        </article>
        
        <footer>
            <p>2026 Monawar Hussain.</p>
        </footer>
    </body>
</html>
