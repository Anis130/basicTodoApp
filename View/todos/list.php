<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Todo List</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 20px auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background: #f4f4f4; }
        .finished { text-decoration: line-through; color: #888; }
    </style>
</head>
<body>
    <h1>My Todo List</h1>

    <!-- Add new todo form -->
    <form method="post" action="index.php?action=add-todo">
        <input type="text" name="todo" placeholder="What needs to be done?" required style="width:60%; padding:8px;">
        <input type="date" name="date" value="<?= date('Y-m-d') ?>">
        <button type="submit">Add</button>
    </form>

    <br>

    <?php if (empty($todos)): ?>
        <p>No todos yet.</p>
    <?php else: ?>
        <table>
            <tr>
                <th>Todo</th>
                <th>Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($todos as $todo): ?>
                <tr>
                    <td class="<?= $todo['finished'] ? 'finished' : '' ?>">
                        <?= htmlspecialchars($todo['todo']) ?>
                    </td>
                    <td><?= htmlspecialchars($todo['date']) ?></td>
                    <td><?= $todo['finished'] ? 'Done' : 'Pending' ?></td>
                    <td>
                        <a href="index.php?action=toggle&id=<?= $todo['id'] ?>" style="color:blue; margin-right:10px;">
                            <?= $todo['finished'] ? 'Undo' : 'Finish' ?>
                        </a>
                        <a href="index.php?action=delete&id=<?= $todo['id'] ?>" 
                           onclick="return confirm('Really delete this todo?');"
                           style="color:red;">
                            Delete
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>