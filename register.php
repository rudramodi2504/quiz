<?php
$con = mysqli_connect('localhost','root','','internship');

/*if(!$con){
    die("Database not connected");
}*/

if(isset($_POST['click']))
{
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = $_POST['password'];

    // IMAGE UPLOAD
    $img_name = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];
    $folder   = "uploads/".$img_name;

    if(move_uploaded_file($tmp_name, $folder))
    {
        $qry = "INSERT INTO signup (`username`,`email`,`password`,`profile_image`)
                VALUES ('$username','$email','$password','$img_name')";

        $test = mysqli_query($con,$qry);

        if($test){
            header("Location: login.php");
        }else{
            echo "Data not inserted";
        }
    }
    else{
        echo "Image upload failed";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Signup Form</title>

    <!-- ONLY CSS ADDED -->
    <style>
        body{
            font-family: Arial, sans-serif;
            background: #f2f4f8;
            text-align: center;
            padding-top: 60px;
        }

        h1{
            margin-bottom: 20px;
        }

        form{
            background: #ffffff;
            width: 350px;
            margin: auto;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            text-align: left;
        }

        input{
            width: 100%;
            padding: 8px;
            margin-top: 5px;
        }

        button{
            width: 100%;
            padding: 10px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 15px;
        }

        button:hover{
            background: #0056b3;
        }

        a{
            display: block;
            margin-top: 15px;
            text-decoration: none;
            color: #007bff;
        }

        a:hover{
            text-decoration: underline;
        }
    </style>
</head>

<body>

<h1>SIGNUP FORM</h1>

<form action="" method="POST" enctype="multipart/form-data">
    Username:- <input type="text" name="username" required><br><br>
    Email:- <input type="email" name="email" required><br><br>
    Password:- <input type="password" name="password" required><br><br>
    Profile Image:- <input type="file" name="image" required><br><br>
    <button type="submit" name="click">Submit</button>
</form>

<a href="login.php">Already Have An Account</a>

</body>
</html>
