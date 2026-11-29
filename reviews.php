<?php
class Review
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function addReview($username, $movie_title, $rating_number)
    {
        $sql = 'INSERT INTO review (user_name, movie_title, rating_number)
                VALUES (?, ?, ?)';
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('ssd', $username, $movie_title, $rating_number);
        $stmt->execute();
        $stmt->close();
    }

    public function getReviews()
    {
        $sql = 'SELECT critic_id, user_name, movie_title, rating_number
                FROM review ORDER BY critic_id DESC';
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
