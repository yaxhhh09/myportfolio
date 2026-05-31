<?php

include "db.php";

if(isset($_POST['submit'])){

    $username = $_POST['username'];

    $message = $_POST['message'];

    $sql = "INSERT INTO users(username,message)
            VALUES('$username','$message')";

    mysqli_query($conn,$sql);

}

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cyber Portfolio</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="style.css">

</head>

<body>

    <!-- Navbar -->

    <nav class="navbar navbar-expand-lg navbar-dark">

        <div class="container">

            <a class="navbar-brand glow" href="#">
                YASH.exe
            </a>

            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#menu">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="menu">

                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="#">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#">Skills</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#">Projects</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#">Contact</a>
                    </li>

                </ul>

            </div>

        </div>

    </nav>

    <!-- Hero -->

    <section class="hero">

        <div class="container">

            <div class="row align-items-center">

                <div class="col-md-6">

                    <h1 class="main-title">
   			 CODE THE FUTURE
		    </h1>

                    <p>
                        Building futuristic websites using PHP, Bootstrap and creativity.
                    </p>

                    <?php

                        $name = "Yash";

                        echo "<h3 class='text-info'>ACCESS GRANTED : $name</h3>";

                    ?>

                    <button class="btn btn-neon" onclick="startPrank()">
    			ENTER SYSTEM
			</button>

                </div>

                <div class="col-md-6 text-center">

                    <img src="https://cdn-icons-png.flaticon.com/512/924/924915.png"
                         class="hero-img img-fluid">

                </div>

            </div>

        </div>

    </section>

    <!-- Skills -->

    <section class="container py-5">

        <div class="row g-4">

            <div class="col-md-4">

                <div class="cyber-card">

                    <h2>⚡ HTML/CSS</h2>

                    <p>
                        Designing responsive futuristic interfaces.
                    </p>

                </div>

            </div>
            <div class="container py-5">

    <div class="cyber-card">

        <h2 class="mb-4">
            Send Secret Message
        </h2>

        <form method="POST">

            <input type="text"
                   name="username"
                   placeholder="Enter username"
                   class="form-control mb-3"
                   required>

            <input type="text"
                   name="message"
                   placeholder="Enter message"
                   class="form-control mb-3"
                   required>

            <button type="submit"
                    name="submit"
                    class="btn btn-neon">

                SAVE DATA

            </button>

        </form>

    </div>

</div>

            <div class="col-md-4">

                <div class="cyber-card">

                    <h2>🚀 PHP</h2>

                    <p>
                        Backend development with XAMPP.
                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="cyber-card">

                    <h2>💻 C++</h2>

                    <p>
                        Logic building and programming skills.
                    </p>

                </div>

            </div>

        </div>

    </section>

    <!-- Footer -->

    <footer class="text-center py-4">

        <p>
            SYSTEM STATUS : ONLINE ⚡
        </p>

    </footer>

    <!-- Bootstrap JS -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
	<script>

function startPrank(){

    // Full Screen Warning

    document.body.innerHTML = `

        <div class="hack-screen">

            <h1>⚠ SYSTEM BREACH DETECTED ⚠</h1>

            <h2 id="loading"></h2>

            <p class="small-text">
                Tracking device...
            </p>

        </div>

    `;

    // Typing Effect

    let text = "ACCESSING PERSONAL FILES...";
    let i = 0;

    let interval = setInterval(() => {

        document.getElementById("loading").innerHTML += text.charAt(i);

        i++;

        if(i >= text.length){

            clearInterval(interval);

        }

    },100);

    // Flashing Background

    let colors = ["#050816", "#200000", "#000"];

    let index = 0;

    setInterval(()=>{

        document.body.style.background = colors[index];

        index = (index + 1) % colors.length;

    },300);

setTimeout(()=>{

    document.body.innerHTML = `

        <div class="hack-screen">

            <h1 style="color:#00ff99;">
                GOT HACKED!!
            </h1>

            <h2 id="jk-text"></h2>

            <button onclick="location.reload()" class="btn-reload">
                Restart System
            </button>

        </div>

    `;

    // Delay Just Kidding Text

    setTimeout(()=>{

        document.getElementById("jk-text").innerHTML =
        "Just kidding HUHH 😎";

    },3000);

},6000);

}

</script>

</body>

</html>