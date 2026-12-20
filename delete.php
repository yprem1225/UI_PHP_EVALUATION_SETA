
<?php
session_start();
include 'db.php';

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST["id"];
    $user_id = $_SESSION["user_id"];

    // Delete event belonging to the logged-in user
    $sql = $con->prepare("DELETE FROM events WHERE id = ? AND user_id = ?");

    $sql->bind_param("ii", $id, $user_id);

    if ($sql->execute()) {
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Error deleting event!";
    }

    $sql->close();

} else {
    echo "Invalid request!";
}

$con->close();
?>
