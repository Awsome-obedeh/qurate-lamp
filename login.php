<?php
session_start();
    // establlish database connection
       // establish a connection with the database
    define('HOST','localhost');
    define('DB_USER','root');
    define('PASSWORD','');
    define('DB_NAME','qurateproject');
 
 //    create database connection
 $conn=new mysqli(HOST,DB_USER,PASSWORD,DB_NAME);
     if($conn->connect_error){
         die('Could not Connect ' . mysqli_connect_errno());
         
     }

     if(isset($_POST['login'])){
        // take form data
         $email=$_POST['email'];
         $password=$_POST['password'];

        $login_sql="SELECT * FROM students WHERE email='$email' AND password='$password'";
        $login_query=mysqli_query($conn, $login_sql);

        // var_dump($login_query);

        if(mysqli_num_rows($login_query)> 0){
            // store user details on a session variable
            $user=mysqli_fetch_assoc($login_query);

            $_SESSION['name']= $user['firstname']. ' ' . $user['lastname']; 
           header("location:dashboard.php");
        }
        else{
            echo "Invalid credentials";
        }
     }

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
</head>

<body>


    <form class="max-w-sm mx-auto" method="post" action="login.php">
        <div class="mb-5">
            <label for="email" class="block mb-2 text-sm font-medium text-black ">Your email</label>
            <input name="email" type="email" id="email"
                class="bg-gray-50 border border-gray-300 text-black text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400  dark:focus:ring-blue-500 dark:focus:border-blue-500"
                placeholder="name@flowbite.com" required />
        </div>
        <div class="mb-5">
            <label for="password" class="block mb-2 text-sm font-medium text-black ">Your password</label>
            <input name="password" type="password" id="password"
                class="bg-gray-50 border border-gray-300 text-black text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400  dark:focus:ring-blue-500 dark:focus:border-blue-500"
                required />
        </div>

        </div>
        <button name="login" type="submit"
            class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Submit</button>
    </form>

</body>

</html>