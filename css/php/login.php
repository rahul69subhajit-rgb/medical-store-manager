
<?php

session_start();

require_once __DIR__ . "/css/php/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

$username = trim($_POST["username"] ?? "");
$password = $_POST["password"] ?? "";

if (empty($username) || empty($password)) {
    die("Please enter username and password.");
}

$sql = "SELECT id, username, password, role FROM users WHERE username = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    die("Invalid username or password.");
}

$user = $result->fetch_assoc();

if (!password_verify($password, $user["password"])) {
    die("Invalid username or password.");
}

session_regenerate_id(true);

$_SESSION["user_id"] = $user["id"];
$_SESSION["username"] = $user["username"];
$_SESSION["role"] = $user["role"];

header("Location: dashboard.php");
exit();

?>