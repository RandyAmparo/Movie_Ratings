<?php // Shared header used by every page. ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($pageTitle ?? 'Movie Ratings'); ?> | Randy Cinema</title>
   <link rel="stylesheet" href="/movie_review_app/styles.css">
</head>
<body>
<header class="site-header">
    <div class="container">
        <h1>🎬 Randy Cinema</h1>
        <nav><a href="/movie_review_app/index.php">Home</a> <a href="/movie_review_app/about.php">About</a></nav>
    </div>
</header>
