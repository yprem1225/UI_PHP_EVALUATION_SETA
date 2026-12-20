<?php
include 'db.php';
session_start();
$full_name = $_SESSION["full_name"];
?>

<!doctype html>
<html lang="en" data-bs-theme="light">

<head>
    <title> - Home</title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="bg-light">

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

        <!-- Carousel Section -->
        <div class="container mt-4 mb-4">
              <h1 class = "text-center">Welcome <?php echo $full_name; ?></h1>

            <div id="eventCarousel" class="carousel slide" data-bs-ride="carousel">

                <!-- Carousel Indicators -->
                <div class="carousel-indicators">

                    <button type="button" data-bs-target="#eventCarousel"
                        data-bs-slide-to="0" class="active"></button>

                    <button type="button" data-bs-target="#eventCarousel"
                        data-bs-slide-to="1"></button>

                    <button type="button" data-bs-target="#eventCarousel"
                        data-bs-slide-to="2"></button>

                </div>


                <!-- Carousel Images -->
                <div class="carousel-inner rounded">

                    <!-- Slide 1 -->
                    <div class="carousel-item active">

                        <img
                            src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTMdEXxLn20TeeNuVja7CF6m_pCcC_o5FB48NG2bM3VSH8-E2zm9ayQd_7f&s=10"
                            class="d-block w-100"
                            style="height: 450px; object-fit: cover;"
                            alt="Music Concert"
                        >

                        <div class="carousel-caption">
                            <h2>Indoor Plant</h2>
                            <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Totam itaque cum odio consequatur expedita ipsam aut reiciendis quas inventore ipsum?</p>
                        </div>

                    </div>


                    <!-- Slide 2 -->
                    <div class="carousel-item">

                        <img
                            src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS_XTRrbI6Qza02jE2Ia-81tHQ7bhbQ6dbiNxy2vx6adTbUEl4rujPA-OM&s=10"
                            class="d-block w-100"
                            style="height: 450px; object-fit: cover;"
                            alt="Technology Workshop"
                        >

                        <div class="carousel-caption">
                            <h2>Flowering Plants</h2>
                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Magni rerum, corrupti repellat aperiam dignissimos quos sed cumque nisi eligendi reprehenderit!</p>
                        </div>

                    </div>


                    <!-- Slide 3 -->
                    <div class="carousel-item">

                        <img
                            src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQRCCq2nPclJ8FrSDtHCVy7kORLc_MNxTVlKUOUKviDVA&s=10"
                            class="d-block w-100"
                            style="height: 450px; object-fit: cover;"
                            alt="Business Conference"
                        >

                        <div class="carousel-caption">
                            <h2>Outdoor  Plants</h2>
                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Numquam facilis non quis voluptates. Sequi, ut quam corporis provident cumque asperiores?</p>
                        </div>

                    </div>

                </div>


                <!-- Previous Button -->
                <button class="carousel-control-prev"
                    type="button"
                    data-bs-target="#eventCarousel"
                    data-bs-slide="prev">

                    <span class="carousel-control-prev-icon"></span>

                </button>


                <!-- Next Button -->
                <button class="carousel-control-next"
                    type="button"
                    data-bs-target="#eventCarousel"
                    data-bs-slide="next">

                    <span class="carousel-control-next-icon"></span>

                </button>

            </div>

        </div>




    </main>


    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3">

        <p class="mb-0">
            © 2026 Event Management System. All Rights Reserved.
        </p>

    </footer>


    <!-- Bootstrap JavaScript -->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
    </script>

</body>
</html>
