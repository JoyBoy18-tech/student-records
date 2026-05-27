<?php
// ── Helper: load XML safely ──────────────────────────────────────
function loadXML() {
    $file = 'students.xml';
    if (!file_exists($file)) {
        // Create an empty XML file if it doesn't exist yet
        $empty = '<?xml version="1.0" encoding="UTF-8"?><students></students>';
        file_put_contents($file, $empty);
    }
    return simplexml_load_file($file);
}

// ── Read status messages passed via URL ─────────────────────────
$message = '';
$msgType = '';
if (isset($_GET['msg'])) {
    $messages = [
        'added'   => ['Student added successfully!',   'success'],
        'deleted' => ['Student deleted successfully!', 'success'],
        'error'   => ['Something went wrong. Please try again.', 'error'],
        'exists'  => ['A student with that email already exists.', 'error'],
    ];
    if (array_key_exists($_GET['msg'], $messages)) {
        [$message, $msgType] = $messages[$_GET['msg']];
    }
}

// ── Load students from XML ───────────────────────────────────────
$xml = loadXML();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Records Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>🎓 Student Records Manager</h1>
    <p>Powered by PHP &amp; XML</p>
</header>

<div class="container">

    <?php if ($message): ?>
        <div class="alert alert-<?= $msgType ?>">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <!-- ── ADD STUDENT FORM ── -->
    <div class="card">
        <h2>Add New Student</h2>
        <form action="add.php" method="POST">
            <div class="form-grid">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" placeholder="e.g. Alice Nakamura" required>
                </div>
                <div class="form-group">
                    <label for="age">Age</label>
                    <input type="number" id="age" name="age" placeholder="e.g. 21" min="15" max="60" required>
                </div>
                <div class="form-group">
                    <label for="course">Course</label>
                    <input type="text" id="course" name="course" placeholder="e.g. Computer Science" required>
                </div>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="e.g. alice@example.com" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">+ Add Student</button>
        </form>
    </div>

    <!-- ── STUDENT RECORDS TABLE ── -->
    <div class="card">
        <h2>Student Records (<?= count($xml->student) ?> total)</h2>

        <?php if (count($xml->student) === 0): ?>
            <p class="empty-state">No students found. Add one above!</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Age</th>
                        <th>Course</th>
                        <th>Email</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
    <?php $counter = 1; ?>
    <?php foreach ($xml->student as $student): ?>
        <tr>
            <td><?= $counter++ ?></td>
            <td><?= htmlspecialchars($student->name) ?></td>
            <td><?= htmlspecialchars($student->age) ?></td>
            <td>
                <span class="badge">
                    <?= htmlspecialchars($student->course) ?>
                </span>
            </td>
            <td><?= htmlspecialchars($student->email) ?></td>
            <td>
                <a href="delete.php?id=<?= htmlspecialchars($student['id']) ?>"
                   class="btn btn-danger"
                   onclick="return confirm('Delete this student?')">
                    Delete
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
</tbody>
            </table>
        <?php endif; ?>
    </div>

</div>
</body>
</html>