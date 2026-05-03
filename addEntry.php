<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="css/reset.css">
        <link rel="stylesheet" href="css/addEntry.css">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Lobster+Two:ital,wght@0,400;0,700;1,400;1,700&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Oswald:wght@200..700&display=swap" rel="stylesheet">
        <title>Add Entry</title>
    </head>
    <body>
        <header>
            <ul>
                <li><a href="index.php"><img src="images/logo.png" alt="Logo"></a></li>
                <li><a href="education.html">Education</a></li>
                <li><a href="projects.html">Projects</a></li>
                <li><a href="skills.html">Skills</a></li>
                <li><a href="viewBlog.php">Blog</a></li>
            </ul>
        </header>

        <article id="add-post-article">
            <section id="add-post-header">
                <h1>Create a New Entry</h1>
                <p>Add a title and write the body of your blog entry.</p>
            </section>

            <section id="add-post-form-section">
                <form action="addPost.php" method="POST">
                    <fieldset>
                        <legend>Entry Details</legend>

                        <div class="form-row">
                            <label for="post-title">Title</label>
                            <input type="text" id="post-title" name="post-title" placeholder="Enter the entry title">
                        </div>

                        <div class="form-row">
                            <label for="post-content">Body</label>
                            <textarea id="post-content" name="post-content" rows="14" placeholder="Write your blog entry here"></textarea>
                        </div>

                        <div id="button-row">
                            <button type="button" id="clear-btn" class="secondary">Clear</button>
                            <button type="submit" id="submit-btn" class="primary">Publish Entry</button>
                        </div>
                    </fieldset>
                </form>
            </section>
        </article>

        <footer>
            <p>2026 Monawar Hussain.</p>
        </footer>
        <script src="js/addEntry.js"></script>
    </body>
</html>
