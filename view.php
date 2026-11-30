<?php
require 'config/db.php';
include 'includes/header.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();

if (!$student) { echo '<p>Student not found.</p></main></body></html>'; exit; }
$fullName = trim($student['first_name'].' '.$student['middle_name'].' '.$student['last_name']);
?>

<h2>Student Details</h2>

<div class="view-card">
    <div class="view-header">
        <img src="uploads/<?= htmlspecialchars($student['profile_image']) ?>" alt="Profile" class="profile-img">
        <div>
            <h3><?= htmlspecialchars($fullName) ?></h3>
            <p class="muted"><?= htmlspecialchars($student['email']) ?></p>
        </div>
    </div>
    <div class="info-grid">
        <div><strong>First Name:</strong><span><?= htmlspecialchars($student['first_name']) ?></span></div>
        <div><strong>Middle Name:</strong><span><?= htmlspecialchars($student['middle_name'] ?: '—') ?></span></div>
        <div><strong>Last Name:</strong><span><?= htmlspecialchars($student['last_name']) ?></span></div>
        <div><strong>Email:</strong><span><?= htmlspecialchars($student['email']) ?></span></div>
        <div><strong>Date of Birth:</strong><span><?= htmlspecialchars($student['date_of_birth']) ?></span></div>
        <div><strong>Gender:</strong><span><?= htmlspecialchars($student['gender']) ?></span></div>
        <div><strong>Phone Number:</strong><span><?= htmlspecialchars($student['phone_number']) ?></span></div>
        <div><strong>State of Origin:</strong><span><?= htmlspecialchars($student['state_of_origin']) ?></span></div>
        <div><strong>Local Government:</strong><span><?= htmlspecialchars($student['local_government']) ?></span></div>
        <div><strong>Next of Kin:</strong><span><?= htmlspecialchars($student['next_of_kin']) ?></span></div>
        <div><strong>JAMB Score:</strong><span><?= htmlspecialchars($student['jamb_score']) ?></span></div>
        <div class="full-width"><strong>Address:</strong><span><?= nl2br(htmlspecialchars($student['address'])) ?></span></div>
    </div>
    <div class="status-box">
        <label>
            <input type="checkbox" id="admissionCheckbox" data-id="<?= $student['id'] ?>" <?= $student['admission_status']==='Admitted' ? 'checked' : '' ?>>
            Mark as <strong>Admitted</strong>
        </label>
        <p>Current status:
            <span id="statusText" class="badge <?= $student['admission_status']==='Admitted'?'badge-green':'badge-gray' ?>">
                <?= htmlspecialchars($student['admission_status']) ?>
            </span>
        </p>
    </div>
    <a href="dashboard.php" class="btn btn-secondary">← Back to Dashboard</a>
</div>

<script>
document.getElementById('admissionCheckbox').addEventListener('change', function() {
    const id = this.dataset.id;
    const status = this.checked ? 'Admitted' : 'Undecided';
    fetch('update_status.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `id=${id}&status=${status}`
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            const s = document.getElementById('statusText');
            s.textContent = status;
            s.className = 'badge ' + (status === 'Admitted' ? 'badge-green' : 'badge-gray');
        } else {
            alert('Failed to update status');
            this.checked = !this.checked;
        }
    })
    .catch(() => alert('Network error'));
});
</script>
</main>
</body>
</html>