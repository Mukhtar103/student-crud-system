<?php
require 'bootstrap.php';
$q = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
$students = $repo->all($q);
pageStart('Student Management System');
?>
<nav><a class="btn" href="create.php">Add student</a></nav>
<form method="get"><label>Search by name or email<input name="q" value="<?= e($q) ?>"></label><button>Search</button> <a href="index.php">Clear</a></form>
<div class="table-wrap"><table><thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Department</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($students as $s): ?>
<tr><td><?= (int)$s['id'] ?></td><td><?= e($s['name']) ?></td><td><?= e($s['email']) ?></td><td><?= e($s['department']) ?></td><td class="actions">
<a href="show.php?id=<?= (int)$s['id'] ?>">View</a> | <a href="edit.php?id=<?= (int)$s['id'] ?>">Edit</a> |
<form method="post" action="delete.php" onsubmit="return confirm('Delete this student?')"><?php csrfField(); ?><input type="hidden" name="id" value="<?= (int)$s['id'] ?>"><button class="danger">Delete</button></form></td></tr>
<?php endforeach; ?>
</tbody></table></div>
<?php if (!$students) echo '<p>No matching students found.</p>'; pageEnd(); ?>
