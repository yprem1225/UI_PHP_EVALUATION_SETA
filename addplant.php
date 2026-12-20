<?php
include 'db.php';
session_start();

if($_SERVER["REQUEST_METHOD"] == "POST"){
    // Get form values
    $plant_name = trim($_POST["plant_name"]);
    $botanical_name = $_POST["botanical_name"];
    $category = $_POST["category"];
    $selling_price = $_POST["selling_price"];
    $ava_quantity = trim($_POST["ava_quantity"]);
    $sunlight = trim($_POST["sunlight"]);
    $watering = trim($_POST["watering"]);
    $sup_email= trim($_POST["sup_email"]);

    if (
        empty($event_name) ||
        empty($event_date) ||
        empty($event_time) ||
        empty($category) ||
        empty($location) ||
        empty($description)
    ) {
        $message = "Please fill in all fields!";
    }else{
        $sql = $con->prepare("insert into plants(user_id,plant_name,botanical_name,category,selling_price,ava_quantity,sunlight,watering,sup_email)values(?,?,?,?,?,?,?,?,?)");
        $user_id =$_SESSION["user_id"];
        $sql->bind_param("isssiisss",$user_id,$plant_name,$botanical_name,$category,$selling_price,$sunlight,$watering,$sup_email);
        if($sql->execute()){
            header("Location: home.php");
            exit();
        }else {
                $message = "Failed to add event!";
        }
               $sql->close();
    }
}
?>
<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Title</title>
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
          <!-- Navbar -->
    <header>

        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">

            <div class="container">

                <a class="navbar-brand fw-bold" href="home.php">
                    Green Leaf
                </a>

                <button
                    class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarMenu"
                >
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarMenu">

                    <ul class="navbar-nav ms-auto">

                        <li class="nav-item">
                            <a class="nav-link active" href="home.php">
                                Home
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">
                                Gnerate Excel
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="register.php">
                                Genrate pdf
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="addplant.php">
                                Add Plant
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">
                                Logout
                            </a>
                        </li>

                    </ul>

                </div>

            </div>

        </nav>

    </header>
    <main>
            <div
                class="container mt-5"
            >
                <form action="" method="post">
                <div class="mb-3">
                    <label for="" class="form-label">Plant Name</label>
                    <input
                        type="text"
                        class="form-control"
                        name="plant_name"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                        Required
                    />
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Botanical Name</label>
                    <input
                        type="text"
                        class="form-control"
                        name="botanical_name"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                        Required
                    />
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Plant Category</label>
                    <input
                        type="text"
                        class="form-control"
                        name="category"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                        Required
                    />
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Selling Prince</label>
                    <input
                        type="text"
                        class="form-control"
                        name="selling_price"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                        Required
                    />
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Available Quantity</label>
                    <input
                        type="text"
                        class="form-control"
                        name="ava_quantity"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                        Required
                    />
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Sunlight Requirement </label>
                    <input
                        type="text"
                        class="form-control"
                        name="sunlight"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                        Required
                    />
                </div>
                 <div class="mb-3">
                    <label for="" class="form-label">Watering Frequency </label>
                    <input
                        type="text"
                        class="form-control"
                        name="watering"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                        Required
                    />
                </div>
                 <div class="mb-2">
                    <label for="" class="form-label">Supplier Email</label>
                    <input
                        type="text"
                        class="form-control"
                        name="sup_email"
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
                    Submit
                </button>
                

            </form>
            </div>
            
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
