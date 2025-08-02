Install mysql server
sudo apt install mysql-server
login in into sql console
sudo apt mysql
sudo mysql_secure_installation- security reset in sql
LOGIN INTO MYSQL CONSOLE
sudo mysql - to login into the 
ALTER USER 'root'@'localhost' IDENTIFIED WITH mysql_native_password BY 'Obed';
mysql -u root -p - test if mysql configuration  it's working

sudo systemctl enable mysql

INSTALLING PHP
sudo apt install php-cli php-mysql php-curl php-xml php-mbstring php-zip  -enable php module
sudo systemctl restart apache2
in thr root apache directory create a php file
sudo vim /var/www/html/test.php
insert:
<?php   
	echo phpinfo();
?>


 Change Apache Default Directory Index
sudo vim /etc/apache2/mods-enabled/dir.conf
 
changeDirectoryIndex index.html index.cgi index.pl index.php index.xhtml index.htm

to DirectoryIndex index.php index.html index.cgi index.pl  index.xhtml index.htm


TO CREATE A DATABASE
CREATE DATABASE user_system;
USE user_system;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);- create table

/var/www/html/db_connect.php
<?php
$servername = "localhost";
$username = "root";
$password = ""; // Enter MySQL root password if set
$dbname = "user_system";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
