<?php include 'includes/header.php'; ?>

<?php if (isset($_SESSION['message'])): ?>
    <div class="alert alert-success"><?= $_SESSION['message']; unset($_SESSION['message']); ?></div>
<?php endif; ?>
<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
<?php endif; ?>

<h2>Student Registration Form</h2>

<form action="submit.php" method="POST" enctype="multipart/form-data" class="form-grid">
    <div class="form-group">
        <label>Profile Image *</label>
        <input type="file" name="profile_image" accept="image/*" required>
    </div>
    <div class="form-group">
        <label>First Name *</label>
        <input type="text" name="first_name" required>
    </div>
    <div class="form-group">
        <label>Middle Name</label>
        <input type="text" name="middle_name">
    </div>
    <div class="form-group">
        <label>Last Name *</label>
        <input type="text" name="last_name" required>
    </div>
    <div class="form-group">
        <label>Email *</label>
        <input type="email" name="email" required>
    </div>
    <div class="form-group">
        <label>Date of Birth *</label>
        <input type="date" name="date_of_birth" required>
    </div>
    <div class="form-group">
        <label>Gender *</label>
        <select name="gender" required>
            <option value="">-- Select --</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
        </select>
    </div>
    <div class="form-group">
        <label>Phone Number *</label>
        <input type="tel" name="phone_number" required>
    </div>
    <div class="form-group full-width">
        <label>Address *</label>
        <textarea name="address" rows="3" required></textarea>
    </div>
    <div class="form-group">
        <label>State of Origin *</label>
        <select name="state_of_origin" id="stateSelect" required>
            <option value="">-- Select State --</option>
        </select>
    </div>
    <div class="form-group">
        <label>Local Government *</label>
        <select name="local_government" id="lgaSelect" required>
            <option value="">-- Select LGA --</option>
        </select>
    </div>
    <div class="form-group">
        <label>Next of Kin *</label>
        <input type="text" name="next_of_kin" required>
    </div>
    <div class="form-group">
        <label>JAMB Score *</label>
        <input type="number" name="jamb_score" min="0" max="400" required>
    </div>
    <div class="form-group full-width">
        <button type="submit" class="btn btn-primary">Submit Registration</button>
        <a href="dashboard.php" class="btn btn-secondary">Go to Dashboard</a>
    </div>
</form>

<script>
let statesData = [];
function dedupeStates(list) {
    const seen = new Set();
    return list.filter(s => {
        if (seen.has(s.state)) return false;
        seen.add(s.state);
        return true;
    });
}
fetch('states-localgovts.json')
    .then(r => r.json())
    .then(data => {
        statesData = dedupeStates(data.states).sort((a,b)=>a.state.localeCompare(b.state));
        const stateSelect = document.getElementById('stateSelect');
        statesData.forEach(s => {
            const opt = document.createElement('option');
            opt.value = s.state;
            opt.textContent = s.state;
            stateSelect.appendChild(opt);
        });
    })
    .catch(err => console.error('Failed to load states:', err));

document.getElementById('stateSelect').addEventListener('change', function() {
    const lgaSelect = document.getElementById('lgaSelect');
    lgaSelect.innerHTML = '<option value="">-- Select LGA --</option>';
    const chosen = statesData.find(s => s.state === this.value);
    if (chosen) {
        chosen.local.forEach(l => {
            const opt = document.createElement('option');
            opt.value = l;
            opt.textContent = l;
            lgaSelect.appendChild(opt);
        });
    }
});
</script>
</main>
</body>
</html>