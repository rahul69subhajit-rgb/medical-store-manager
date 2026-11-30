
<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit();
}

$username = $_SESSION["username"] ?? "User";
$role = $_SESSION["role"] ?? "Staff";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Medical Store Dashboard</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Segoe UI", Arial, sans-serif;
}

body {
    min-height: 100vh;
    background: linear-gradient(135deg, #0f172a, #0f766e, #2563eb);
    background-size: 200% 200%;
    animation: gradientMove 10s ease infinite;
}

.dashboard {
    display: flex;
    min-height: 100vh;
}

.sidebar {
    width: 250px;
    padding: 25px 18px;
    background: #0f172a;
    color: white;
    animation: slideLeft 0.8s ease;
}

.sidebar h2 {
    text-align: center;
    color: #5eead4;
    margin-bottom: 35px;
}

.sidebar a {
    display: block;
    padding: 14px;
    margin: 10px 0;
    border-radius: 10px;
    color: #cbd5e1;
    text-decoration: none;
    transition: 0.3s;
}

.sidebar a:hover {
    background: #0f766e;
    color: white;
    transform: translateX(6px);
}

.main-content {
    flex: 1;
    padding: 30px;
}

.topbar {
    background: white;
    padding: 25px;
    border-radius: 18px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    animation: fadeIn 1s ease;
}

.topbar h1 {
    color: #0f766e;
}

.user-info {
    color: #475569;
    font-size: 14px;
}

.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
    gap: 20px;
    margin-top: 25px;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 18px;
    box-shadow: 0 12px 25px rgba(0,0,0,0.18);
    transition: 0.3s;
    animation: slideUp 0.8s ease;
}

.card:hover {
    transform: translateY(-8px);
    box-shadow: 0 18px 35px rgba(0,0,0,0.25);
}

.card h3 {
    color: #64748b;
    font-size: 15px;
    margin-bottom: 12px;
}

.card h2 {
    color: #0f766e;
    font-size: 28px;
}

.welcome {
    margin-top: 25px;
    padding: 30px;
    border-radius: 18px;
    background: white;
    animation: fadeIn 1.5s ease;
}

.logout {
    display: inline-block;
    margin-top: 15px;
    padding: 10px 18px;
    background: #dc2626;
    color: white;
    border-radius: 8px;
    text-decoration: none;
}

.logout:hover {
    background: #b91c1c;
}

@keyframes gradientMove {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

@keyframes slideLeft {
    from { transform: translateX(-100%); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
}

@keyframes slideUp {
    from { transform: translateY(40px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@media (max-width: 700px) {
    .dashboard {
        flex-direction: column;
    }

    .sidebar {
        width: 100%;
    }

    .main-content {
        padding: 15px;
    }
}
</style>
</head>

<body>

<div class="dashboard">

    <aside class="sidebar">
        <h2>MEDICAL STORE</h2>

        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="#">💊 Medicines</a>
        <a href="#">🚚 Suppliers</a>
        <a href="#">👥 Customers</a>
        <a href="#">🧾 Sales</a>
        <a href="#">📊 Reports</a>
        <a href="logout.php">🚪 Logout</a>
    </aside>

    <main class="main-content">

        <div class="topbar">
            <h1>Dashboard</h1>

            <div class="user-info">
                Welcome, <strong><?php echo htmlspecialchars($username); ?></strong>
                <br>
                Role: <?php echo htmlspecialchars($role); ?>
            </div>
        </div>

        <div class="cards">

            <div class="card">
                <h3>Daily Sales</h3>
                <h2>₹0</h2>
            </div>

            <div class="card">
                <h3>Total Profit</h3>
                <h2>₹0</h2>
            </div>

            <div class="card">
                <h3>Total Medicines</h3>
                <h2>0</h2>
            </div>

            <div class="card">
                <h3>Low Stock</h3>
                <h2>0</h2>
            </div>

        </div>

        <div class="welcome">
            <h2>Welcome to Medical Store Management System</h2>
            <p>Your professional management dashboard is ready.</p>

            <a class="logout" href="logout.php">Logout</a>
        </div>

    </main>

</div>

</body>
</html>