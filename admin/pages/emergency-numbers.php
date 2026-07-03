<?php
$pageTitle = 'Emergency Numbers Management';
require_once '../includes/auth.php';
$auth = new Auth();
$auth->requireLogin();

$db = new Database();
$conn = $db->getConnection();

// Handle CRUD operations (Must be before header inclusion for redirects)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $service_name = $_POST['service_name'] ?? '';
                $phone_number = $_POST['phone_number'] ?? '';
                $description = $_POST['description'] ?? '';
                $category = $_POST['category'] ?? '';
                $status = $_POST['status'] ?? 'active';
                
                $stmt = $conn->prepare("INSERT INTO emergency_numbers (service_name, phone_number, description, category, status) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("sssss", $service_name, $phone_number, $description, $category, $status);
                
                if ($stmt->execute()) {
                    $_SESSION['success_message'] = "Emergency number added successfully!";
                } else {
                    $_SESSION['error_message'] = "Error adding emergency number.";
                }
                header("Location: emergency-numbers.php");
                exit();
                break;
                
            case 'edit':
                $id = $_POST['id'] ?? 0;
                $service_name = $_POST['service_name'] ?? '';
                $phone_number = $_POST['phone_number'] ?? '';
                $description = $_POST['description'] ?? '';
                $category = $_POST['category'] ?? '';
                $status = $_POST['status'] ?? 'active';
                
                $stmt = $conn->prepare("UPDATE emergency_numbers SET service_name = ?, phone_number = ?, description = ?, category = ?, status = ? WHERE id = ?");
                $stmt->bind_param("sssssi", $service_name, $phone_number, $description, $category, $status, $id);
                
                if ($stmt->execute()) {
                    $_SESSION['success_message'] = "Emergency number updated successfully!";
                } else {
                    $_SESSION['error_message'] = "Error updating emergency number.";
                }
                header("Location: emergency-numbers.php");
                exit();
                break;
                
            case 'delete':
                $id = $_POST['id'] ?? 0;
                $stmt = $conn->prepare("DELETE FROM emergency_numbers WHERE id = ?");
                $stmt->bind_param("i", $id);
                
                if ($stmt->execute()) {
                    $_SESSION['success_message'] = "Emergency number deleted successfully!";
                } else {
                    $_SESSION['error_message'] = "Error deleting emergency number.";
                }
                header("Location: emergency-numbers.php");
                exit();
                break;
        }
    }
}

require_once '../includes/header.php';

// Get emergency numbers
$emergency_numbers = [];
$result = $conn->query("SELECT * FROM emergency_numbers ORDER BY category, service_name");
while ($row = $result->fetch_assoc()) {
    $emergency_numbers[] = $row;
}

// Group by category
$grouped_numbers = [];
foreach ($emergency_numbers as $number) {
    $category = $number['category'] ?: 'Other';
    $grouped_numbers[$category][] = $number;
}
?>

<div class="page-header">
    <div class="header-content">
        <h1 class="page-title">Emergency Numbers</h1>
        <p class="page-subtitle">Manage emergency contact numbers and services</p>
    </div>
    <div class="header-actions">
        <button class="btn btn-primary" onclick="document.getElementById('modalTitle').textContent = 'Add Emergency Number'; document.getElementById('formAction').value = 'add'; document.getElementById('emergencyForm').reset(); openModal('emergencyModal')">
            <i class="fas fa-plus"></i> Add Emergency Number
        </button>
    </div>
</div>

<!-- Emergency Numbers Grid -->
<div class="emergency-grid">
    <?php if (empty($grouped_numbers)): ?>
        <div class="empty-state">
            <i class="fas fa-phone-alt"></i>
            <p>No emergency numbers found</p>
            <button class="btn btn-primary" onclick="openModal('addEmergencyModal')">Add First Emergency Number</button>
        </div>
    <?php else: ?>
        <?php foreach ($grouped_numbers as $category => $numbers): ?>
            <div class="category-section">
                <h3 class="category-title">
                    <i class="fas fa-folder"></i>
                    <?php echo htmlspecialchars($category); ?>
                    <span class="count-badge"><?php echo count($numbers); ?></span>
                </h3>
                <div class="emergency-cards">
                    <?php foreach ($numbers as $number): ?>
                        <div class="emergency-card">
                            <div class="emergency-header">
                                <div class="emergency-icon">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="emergency-status">
                                    <span class="status-badge status-<?php echo $number['status']; ?>">
                                        <?php echo ucfirst($number['status']); ?>
                                    </span>
                                </div>
                            </div>
                            <div class="emergency-content">
                                <h4><?php echo htmlspecialchars($number['service_name']); ?></h4>
                                <p class="phone-number">
                                    <i class="fas fa-phone"></i>
                                    <?php echo htmlspecialchars($number['phone_number']); ?>
                                </p>
                                <p class="description"><?php echo htmlspecialchars($number['description']); ?></p>
                            </div>
                            <div class="emergency-actions">
                                <button class="btn btn-sm btn-secondary" onclick="editEmergency(<?php echo htmlspecialchars(json_encode($number)); ?>)">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="deleteEmergency(<?php echo $number['id']; ?>)">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Add/Edit Emergency Number Modal -->
<div class="modal" id="emergencyModal">
    <div class="modal-overlay" onclick="closeModal('emergencyModal')"></div>
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title" id="modalTitle">Add Emergency Number</h3>
            <button class="modal-close" onclick="closeModal('emergencyModal')">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="modal-body">
            <form id="emergencyForm" method="POST">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="id" id="emergencyId">
                
                <div class="form-group">
                    <label class="form-label">Service Name *</label>
                    <input type="text" name="service_name" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Phone Number *</label>
                    <input type="tel" name="phone_number" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3"></textarea>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-control">
                        <option value="">Select Category</option>
                        <option value="Medical">Medical</option>
                        <option value="Fire">Fire</option>
                        <option value="Police">Police</option>
                        <option value="Ambulance">Ambulance</option>
                        <option value="Poison Control">Poison Control</option>
                        <option value="Mental Health">Mental Health</option>
                        <option value="Disaster">Disaster</option>
                        <option value="Child Protection">Child Protection</option>
                        <option value="Women Helpline">Women Helpline</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeModal('emergencyModal')">Cancel</button>
            <button type="submit" form="emergencyForm" class="btn btn-primary">Save Emergency Number</button>
        </div>
    </div>
</div>

<style>
.emergency-grid {
    display: flex;
    flex-direction: column;
    gap: 2rem;
}

.category-section {
    background: var(--card-bg);
    border: 1px solid var(--border-color);
    border-radius: 16px;
    padding: 1.5rem;
}

.category-title {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin: 0 0 1.5rem 0;
    color: var(--text-primary);
    font-size: 1.2rem;
    font-weight: 600;
}

.category-title i {
    color: var(--primary-color);
}

.count-badge {
    background: var(--primary-color);
    color: white;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    margin-left: auto;
}

.emergency-cards {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 1rem;
}

.emergency-card {
    background: rgba(15, 23, 42, 0.6);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 1.5rem;
    transition: all 0.3s ease;
}

.emergency-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
}

.emergency-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 1rem;
}

.emergency-icon {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #ef4444, #dc2626);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.2rem;
}

.emergency-content h4 {
    margin: 0 0 0.75rem 0;
    color: var(--text-primary);
    font-size: 1.1rem;
    font-weight: 600;
}

.phone-number {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--primary-color);
    font-weight: 600;
    font-size: 1rem;
    margin: 0 0 0.75rem 0;
}

.description {
    color: var(--text-muted);
    font-size: 0.9rem;
    line-height: 1.5;
    margin: 0 0 1rem 0;
}

.emergency-actions {
    display: flex;
    gap: 0.5rem;
}

.empty-state {
    text-align: center;
    padding: 4rem 2rem;
    color: var(--text-muted);
}

.empty-state i {
    font-size: 4rem;
    margin-bottom: 1rem;
    opacity: 0.5;
}

.empty-state p {
    font-size: 1.2rem;
    margin-bottom: 2rem;
}

/* Modal Styles */
.modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 1000;
    align-items: center;
    justify-content: center;
}

.modal.show {
    display: flex;
}

.modal-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.7);
    backdrop-filter: blur(5px);
}

.modal-content {
    position: relative;
    background: var(--card-bg);
    border: 1px solid var(--border-color);
    border-radius: 20px;
    width: 90%;
    max-width: 500px;
    max-height: 90vh;
    overflow-y: auto;
    z-index: 1001;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
}

.modal-header {
    padding: 1.5rem;
    border-bottom: 1px solid var(--border-color);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-title {
    margin: 0;
    font-size: 1.25rem;
    font-weight: 600;
    color: var(--text-primary);
}

.modal-close {
    background: none;
    border: none;
    color: var(--text-muted);
    font-size: 1.25rem;
    cursor: pointer;
    transition: color 0.3s ease;
}

.modal-close:hover {
    color: var(--primary-color);
}

.modal-body {
    padding: 1.5rem;
}

.modal-footer {
    padding: 1.5rem;
    border-top: 1px solid var(--border-color);
    display: flex;
    justify-content: flex-end;
    gap: 1rem;
}

.form-group {
    margin-bottom: 1.25rem;
}

.form-label {
    display: block;
    margin-bottom: 0.5rem;
    color: var(--text-secondary);
    font-weight: 500;
}

.form-control {
    width: 100%;
    background: rgba(0, 0, 0, 0.2);
    border: 1px solid var(--border-color);
    border-radius: 10px;
    padding: 0.75rem 1rem;
    color: var(--text-primary);
    transition: border-color 0.3s ease;
}

.form-control:focus {
    outline: none;
    border-color: var(--primary-color);
}

@media (max-width: 768px) {
    .emergency-cards {
        grid-template-columns: 1fr;
    }
    
    .category-title {
        flex-wrap: wrap;
        gap: 0.5rem;
    }
    
    .count-badge {
        margin-left: 0;
    }
}
</style>

<script>
function openModal(modalId) {
    document.getElementById(modalId).classList.add('show');
    document.body.style.overflow = 'hidden';
}

function closeModal(modalId) {
    document.getElementById(modalId).classList.remove('show');
    document.body.style.overflow = 'auto';
    document.getElementById('emergencyForm').reset();
}

function editEmergency(emergency) {
    document.getElementById('modalTitle').textContent = 'Edit Emergency Number';
    document.getElementById('formAction').value = 'edit';
    document.getElementById('emergencyId').value = emergency.id;
    document.querySelector('input[name="service_name"]').value = emergency.service_name;
    document.querySelector('input[name="phone_number"]').value = emergency.phone_number;
    document.querySelector('textarea[name="description"]').value = emergency.description;
    document.querySelector('select[name="category"]').value = emergency.category || '';
    document.querySelector('select[name="status"]').value = emergency.status;
    
    openModal('emergencyModal');
}

function deleteEmergency(id) {
    if (confirm('Are you sure you want to delete this emergency number?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="${id}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

<?php require_once '../includes/footer.php'; ?>
