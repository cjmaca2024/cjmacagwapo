<script>
history.pushState(null, null, location.href);
window.onpopstate = function () {
    history.go(1);
};
</script>

<?php
include 'auth.php';
include 'db.php';

$user_id = $_SESSION['user_id'];

$stmt = $db->prepare("SELECT * FROM tasks WHERE user_id = ?");
$stmt->execute([$user_id]);
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Todo Dashboard</h2>
<a href="logout.php">Logout</a>

<form action="add_task.php" method="POST">
    <input type="text" name="task" placeholder="New task..." required>
    <button>Add</button>
</form>

<ul>
<?php foreach ($tasks as $task): ?>
    <li>
        <?= htmlspecialchars($task['task']) ?>

        <a href="edit_task.php?id=<?= $task['id'] ?>">✏️</a>
        <a href="delete_task.php?id=<?= $task['id'] ?>">❌</a>
    </li>
<?php endforeach; ?>
</ul>