<script>
history.pushState(null, null, location.href);
window.onpopstate = function () {
    history.go(1);
};
</script>

<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    if ($username && $password) {
        try {
            $stmt = $db->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $stmt->execute([$username, $password]);
            header("Location: login.php");
        } catch (PDOException $e) {
            echo "Username already exists!";
        }
    }
}
?>

<h2>Register</h2>
<form method="POST">
    <input type="text" name="username" required>
    <input type="password" name="password" required>
    <button>Register</button>
</form>
<a href="login.php">Login</a>