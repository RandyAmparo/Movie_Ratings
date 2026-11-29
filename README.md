# PHP Header and Footer Homework
Homework Title: Movie_Ratings 
By Randy Amparo

A simple movie rating website built with PHP, HTML, CSS, and MySQL that incorporates header, footer, and about page.

## Files
- `header.php`: shared page header and navigation
- `footer.php`: shared footer and copyright
- `index.php`: rating form and list of ratings
- `about.php`: second content page
- `save_review.php`: saves a submitted rating
- `classes/database.php`: MySQL connection
- `classes/reviews.php`: database queries
- `styles.css`: site appearance

## Setup
1. Start Apache in XAMPP.
2. In the htdocs folder, Create folder named `movie_ratings` and `classes` folder inside.
3. Import the `movie_ratings` homework files and `classes` files into the correspondding named folders in htdocs.
4. Check `classes/database.php` to update the MySQL username, password, host, and port for your local setup. The file has XAMPP root with an empty password on default.
5. Open `http://localhost/movie_review_app/index.php` (adjust the URL if you rename the folder).

## How to use:
Enter your name, movie title, and rating from 1 to 5, then submit. The rating will appear under Previous Ratings. The top of the web application is designed to have a header that displays the name of the imaginary corporation next to it's logo. In addition, the 'Home' and 'About' page tab buttons are on the far top right corner. When the `Home` link is clicked, it takes you to the page where users can enter their reviews and when the `About` link is clicked, it takes you to the page that has a description of the web application.
