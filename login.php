<?php

$secret_user = "yash";
$secret_pass = "1234";

$error = "";

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    if($username == $secret_user && $password == $secret_pass){

        header("Location: index.php");

    }else{

        $error = "ACCESS DENIED ⚠";

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Secret Login</title>

    <!-- Font -->

    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;700&display=swap" rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{

            height:100vh;
            background:#050816;
            display:flex;
            justify-content:center;
            align-items:center;
            font-family:'Orbitron', sans-serif;
            overflow:hidden;
            color:white;

        }

        .login-box{

            width:400px;
            background:#0d1326;
            padding:40px;
            border-radius:20px;
            border:1px solid #00ffff;
            box-shadow:0 0 25px rgba(0,255,255,0.3);
            text-align:center;

        }

        h1{

            color:#00ffff;
            margin-bottom:10px;

        }

        .secret{

            color:#999;
            margin-bottom:30px;
            font-size:14px;

        }

        input{

            width:100%;
            padding:15px;
            margin-top:15px;
            background:#111827;
            border:1px solid #00ffff;
            color:white;
            border-radius:10px;
            outline:none;

        }

        button{

            width:100%;
            padding:15px;
            margin-top:25px;
            background:#00ffff;
            color:black;
            border:none;
            border-radius:30px;
            font-weight:bold;
            cursor:pointer;
            transition:0.3s;

        }

        button:hover{

            transform:scale(1.05);
            box-shadow:0 0 20px #00ffff;

        }

        .error{

            color:red;
            margin-top:20px;

        }

        .typing{

            position:absolute;
            top:20px;
            left:20px;
            color:#00ff99;
            font-size:14px;

        }

    </style>

</head>

<body>

    <div class="typing">

        Initializing secure server...

    </div>

    <div class="login-box">

        <h1>SECRET ACCESS</h1>

        <p class="secret">
            Login with secret account to enter the system
        </p>

        <form method="POST">

            <input type="text"
                   name="username"
                   placeholder="Secret Username"
                   required>

            <input type="password"
                   name="password"
                   placeholder="Secret Password"
                   required>

            <button type="submit"
                    name="login">

                ENTER SYSTEM

            </button>

        </form>

        <div class="error">

            <?php echo $error; ?>

        </div>

    </div>

</body>

</html>