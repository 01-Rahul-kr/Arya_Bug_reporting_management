<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=\, initial-scale=1.0">
    <title>Tester's Dashboard</title>
</head>
<body>
    <h1>Welcome, <?= esc($name) ?>!</h1>
    <p>This is the Tester's Dashboard.</p>
    <a href="<?= base_url('logout') ?>">Logout</a>
   <div>
        <h2>Defects List</h2>
        <?php if (!empty($defects)): ?>
            <table border="1">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Severity</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Reported By</th>
                        <th>Created At</th>
                        <th>Updated At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($defects as $defect): ?>
                        <tr>
                            <td><?= esc($defect['id']) ?></td>
                            <td><?= esc($defect['title']) ?></td>
                            <td><?= esc($defect['description']) ?></td>
                            <td><?= esc($defect['severity']) ?></td>
                            <td><?= esc($defect['priority']) ?></td>
                            <td><?= esc($defect['status']) ?></td>
                            <td><?= esc($defect['reported_by']) ?></td>
                            <td><?= esc($defect['created_at']) ?></td>
                            <td><?= esc($defect['updated_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No defects reported yet.</p>
        <?php endif; ?>
        <div>
    <h4>report a defect</h4>
    <form action="<?= base_url('report-defect') ?>" method="post">
        <?= csrf_field() ?>
        <div>
            <label for="title">Title:</label>
            <input type="text" name="title" id="title" required>
        </div>
        <div>
            <label for="description">Description:</label>
            <textarea name="description" id="description" required></textarea>
        </div>
        <div>
            <label for="severity">Severity:</label>
            <select name="severity" id="severity" required>
                <option value="blocker">blocker</option>
                <option value="critical">critical</option>
                <option value="major">major</option>
                <option value="minor">minor</option>
            </select>
        </div>
        <div>
            <label for="priority">Priority:</label>
            <select name="priority" id="priority" required>
                <option value="low">Low</option>
                <option value="medium">Medium</option>
                <option value="high">High</option>
            </select>
        </div>
        <div>
            <label for="status">Status:</label>
            <select name="status" id="status" required>
                <option value="New">New</option>
                <option value="Closed">Closed</option>
                <option value="Reopened">Reopened</option>
            </select>
        </div>
        <div>
            <label for="steps_to_reproduce">Steps to Reproduce:</label>
            <textarea name="steps_to_reproduce" id="steps_to_reproduce"></textarea>
        </div>
        <div>
            <label for="reported_by">Reported By:</label>
            <select name="reported_by" id="reported_by" required>
                <?php foreach ($users as $user): ?>
                    <option value="<?= esc($user['id']) ?>"><?= esc($user['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit">Submit</button>
    </form>
</body>
</html>
            