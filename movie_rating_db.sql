DROP DATABASE IF EXISTS movie_rating_db;
CREATE DATABASE IF NOT EXISTS movie_rating_db;
USE movie_rating_db;

CREATE TABLE review(
  critic_id int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  user_name VARCHAR(45) NOT NULL,
  movie_title VARCHAR(45) NOT NULL,
  rating_number DECIMAL(2,1) NOT NULL
);
    
INSERT INTO review (user_name, movie_title, rating_number) VALUES
('Alex Rivera', 'Interstellar', 4.8),
('Maya Chen', 'The Batman', 4.2),
('Jordan Lee', 'Inception', 5.0),
('Sofia Martinez', 'Barbie', 4.5),
('Chris Morgan', 'Jurassic Park', 5.0),
('Taylor Brooks', 'The Matrix', 4.7),
('Sam Patel', 'Tenet', 3.3),
('Avery Johnson', 'Avatar', 4.0),
('Jamie Cruz', 'Interstellar', 4.4),
('Casey Wilson', 'The Batman', 3.6);

SELECT * FROM review;

SELECT * FROM review
ORDER BY critic_id DESC;