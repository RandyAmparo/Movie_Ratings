<?php
    require_once "classes/database.php";
    require_once "classes/reviews.php";

    $db = new Database();
    $conn = $db->connect();

    $review = new Review($conn);

    $username = $_POST["user_name"];
    $movie_title = $_POST["movie_title"];
    $rating_number = $_POST["rating_number"];
    
    $review->addReview($username, $movie_title, $rating_number);

    header("Location: index.php");
    exit;
    
?>