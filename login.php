<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="css/reset.css">
        <link rel="stylesheet" href="css/login.css">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Lobster+Two:ital,wght@0,400;0,700;1,400;1,700&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Oswald:wght@200..700&display=swap" rel="stylesheet">
        <title>Login</title>
    </head>
    <body>
        <?php
            $errorMessage = "";

            if (isset($_GET["error"])) {
                if ($_GET["error"] === "empty") {
                    $errorMessage = "Please enter both username and password.";
                }
                elseif ($_GET["error"] === "invalid") {
                    $errorMessage = "Invalid username or password.";
                }
                elseif ($_GET["error"] === "server") {
                    $errorMessage = "Unable to process login right now. Please try again.";
                }
            }
        ?>
        <header>
            <ul>
                <li><a href="index.php"><img src="images/logo.png" alt="Logo"></a></li>
                <li><a href="education.html">Education</a></li>
                <li><a href="projects.html">Projects</a></li>
                <li><a href="skills.html">Skills</a></li>
                <li><a href="viewBlog.php">Blog</a></li>
            </ul>
        </header>
        <article id="login-article">
            <form id="login-form" action="loginProcess.php" method="POST">
                <fieldset>
                    <legend>Login</legend>
                    <div id="enter-details">
                        <?php if ($errorMessage !== ""): ?>
                            <p style="color: #b00020; margin-bottom: 10px;"><?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?></p>
                        <?php endif; ?>
                        <p>
                            <label for="username">Username:</label><br>
                            <input type="text" id="username" name="username" required>
                        </p>
                        <p>
                            <label for="password">Password:</label><br>
                            <input type="password" id="password" name="password" required>
                        </p>
                        <button type="submit">Submit</button>
                    </div>
                </fieldset>
            </form>
        </article>
        <footer>
            <p>2026 Monawar Hussain.</p>
        </footer>
    </body>
</html>
