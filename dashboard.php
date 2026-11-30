<?php
require 'config/db.php';
include 'includes/header.php';

$filterName   = trim($_GET['name'] ?? '');
$filterStatus = $_GET['status'] ?? '';
$filterGender = $_GET['gender'] ?? '';
$filterJamb   = $_GET['jamb'] ?? '';

$sql = "SELECT * FROM students WHERE 1=1";
$params = []; $types = "";

if ($filterName !== '') {
    $sql .= " AND (first_name LIKE ? OR middle_name LIKE ? OR last_name LIKE ?)";
    $like = "%$filterName%";
    $params[] = $like; $params[] = $like; $params[] = $like;
    $types .= "sss";
}
if ($filterStatus !== '') {
    $sql .= " AND admission_status = ?";
    $params[] = $filterStatus; $types .= "s";
}
if ($filterGender !== '') {
    $sql .= " AND gender = ?";
    $params[] = $filterGender; $types .= "s";
}
if ($filterJamb !== '' && is_numeric($filterJamb)) {
    $sql .= " AND jamb_score >= ?";
    $params[] = (int)$filterJamb; $types .= "i";
}
$sql .= " ORDER BY id DESC";

$stmt = $conn->prepare($sql);
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
?>

<h2>Student Dashboard</h2>

<form method="GET" class="filter-bar">
    <input type="text" name="name" placeholder="Filter by name" value="<?= htmlspecialchars($filterName) ?>">
    <select name="status">
        <option value="">-- Admission Status --</option>
        <option value="Admitted"  <?= $filterStatus==='Admitted'?'selected':'' ?>>Admitted</option>
        <option value="Undecided" <?= $filterStatus==='Undecided'?'selected':'' ?>>Undecided</option>
    </select>
    <select name="gender">
        <option value="">-- Gender --</option>
        <option value="Male"   <?= $filterGender==='Male'?'selected':'' ?>>Male</option>
        <option value="Female" <?= $filterGender==='Female'?'selected':'' ?>>Female</option>
        <option value="Other"  <?= $filterGender==='Other'?'selected':'' ?>>Other</option>
    </select>
    <input type="number" name="jamb" placeholder="Min JAMB score" value="<?= htmlspecialchars($filterJamb) ?>">
    <button type="submit" class="btn btn-primary">Filter</button>
    <a href="dashboard.php" class="btn btn-secondary">Reset</a>
</form>

<div class="table-wrapper">
<table>
    <thead>
        <tr>
            <th>#</th><th>Name</th><th>Gender</th>
            <th>JAMB Score</th><th>Admission Status</th><th>Action</th>
        </tr>
    </thead>
    <tbody>
    <?php if ($result->num_rows === 0): ?>
        <tr><td colspan="6" class="empty">No records found.</td></tr>
    <?php else: $i=1; while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $i++ ?></td>
            <td><?= htmlspecialchars(trim($row['first_name'].' '.$row['middle_name'].' '.$row['last_name'])) ?></td>
            <td><?= htmlspecialchars($row['gender']) ?></td>
            <td><?= htmlspecialchars($row['jamb_score']) ?></td>
            <td><span class="badge <?= $row['admission_status']==='Admitted'?'badge-green':'badge-gray' ?>"><?= htmlspecialchars($row['admission_status']) ?></span></td>
            <td><a href="view.php?id=<?= $row['id'] ?>" class="btn btn-sm">View</a></td>
        </tr>
    <?php endwhile; endif; ?>
    </tbody>
</table>
</div>
</main>
</body>
</html>