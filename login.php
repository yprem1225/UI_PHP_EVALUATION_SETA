<?php
include 'db.php';
session_start();

if($_SERVER["REQUEST_METHOD"]=='POST'){
    $email = $_POST["email"];
    $password = $_POST["password"];

    $sql = $con->prepare("select id,full_name,email,password from user where email=?");
    $sql->bind_param("s",$email);
    $sql->execute();
    $sql->bind_result($id,$full_name,$db_email,$hash_password);
    $sql->fetch();

    if(password_verify($password,$hash_password)){
        $_SESSION["user_id"]=$id;
        $_SESSION["full_name"]=$full_name;
        $_SESSION["username"]=$db_email;
        header("location:home.php");
        exit();
    }

}
?>


<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Login</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            <!-- place navbar here -->
             <h1 class="text-center"> Login Here</h1>
        </header>
        <main>
           <div
            class="container ml-4 mr-4"
           >
             <form action="" method="post">
                <div class="mb-2">
                    <label for="" class="form-label">Email</label>
                    <input
                        type="text"
                        class="form-control"
                        name="email"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                        Required
                    />
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Password</label>
                    <input
                        type="password"
                        class="form-control"
                        name="password"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                        Required
                    />
                </div>

                
                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    Login
                </button>
                
                
            </form>
           </div>
           
            <p class="text-center">Don't have an Account? <a href="register.php">Register</a></p>
        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
