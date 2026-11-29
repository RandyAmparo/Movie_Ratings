<?php
    #Connection Class
    class Database{
        private $host = "localhost";
        private $username = "root";
        private $password = "Bestbulldog9835!";
        private $database = "movie_rating_db";

        public function connect(){
            $conn = new mysqli(
                $this->host,
                $this->username,
                $this->password,
                $this->database
            );

            if($conn->connect_error){
                throw new Exception("Database connection failed");
            }
            $conn->set_charset("utf8mb4");
            return $conn;
        }
    }



?>
