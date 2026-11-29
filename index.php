<?php
    require_once "classes/database.php";
    require_once "classes/reviews.php";

    $db = new Database();
    $conn = $db->connect();

    $review = new Review($conn);

    $reviews = $review->getReviews();

?>
<?php
    $pageTitle = "Reviews";
    include "header.php";
?>
        <h1>Post a review</h1>
        <hr>
        <form action="save_review.php" method="POST">
            <input name="user_name" type="text" placeholder="Enter name..." required>
            <br>
            <textarea name="movie_title" rows="2" cols="20" placeholder="Enter movie title that you have watched..." required></textarea>
            <br>
            <input name="rating_number" type="text" placeholder="Rate it from 1 to 5 rating..." required>
            <button type="submit">Submit</button>
        </form>

        <h2>Previous reviews</h2>
        <?php
        foreach ($reviews as $row):
        ?>
        <p>
            <strong>
                <?php
                    echo htmlspecialchars($row["user_name"]);
                ?>
            </strong>
            <?php
                echo htmlspecialchars($row["movie_title"]);
            ?>
            <?php
                    echo htmlspecialchars($row["rating_number"]);
                ?>
        </p>
        <hr>
        <?php
            endforeach;
        ?>
    



    <?php
    include "footer.php";
?>
