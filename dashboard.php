
<?php
session_start();
include 'db.php';

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

$sql = $con->prepare("SELECT * FROM events WHERE user_id = ?");
$sql->bind_param("i", $user_id);
$sql->execute();

$result = $sql->get_result();
?>

<!doctype html>
<html lang="en" data-bs-theme="light">

<head>
    <title>Event Dashboard</title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="bg-light">

    <main>
        <div class="container mt-5">

            <h2 class="text-center mb-4">Event Dashboard</h2>

            <!-- Add Event Button -->
            <a href="addevent.php" class="btn btn-primary mb-3">
                Add New Event
            </a>

            <div class="table-responsive">

                <table class="table table-bordered table-striped table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>Event ID</th>
                            <th>Event Name</th>
                            <th>Date</th>
                            <th>Category</th>
                            <th>Location</th>
                            <th>Description</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                

                </table>

            </div>

        </div>
    </main>

    <!-- Bootstrap JS -->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
    </script>

</body>
</html>

<?php
$sql->close();
?>
