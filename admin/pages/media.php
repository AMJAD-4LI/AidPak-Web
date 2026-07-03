<?php
$pageTitle = 'Media Manager';
require_once '../includes/header.php';

require_once __DIR__ . '/../../config/database.php';
$db = new Database();
$conn = $db->getConnection();

// Handle file upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['media_file'])) {
    $uploadDir = '../uploads/';
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'video/mp4', 'video/webm', 'application/pdf'];
    
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    if (in_array($_FILES['media_file']['type'], $allowedTypes)) {
        $fileName = time() . '_' . basename($_FILES['media_file']['name']);
        $uploadFile = $uploadDir . $fileName;
        
        if (move_uploaded_file($_FILES['media_file']['tmp_name'], $uploadFile)) {
            $fileType = explode('/', $_FILES['media_file']['type'])[0];
            $fileSize = $_FILES['media_file']['size'];
            $filePath = 'uploads/' . $fileName;
            
            $stmt = $conn->prepare("INSERT INTO media (filename, file_path, file_type, file_size) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("sssi", $fileName, $filePath, $fileType, $fileSize);
            
            if ($stmt->execute()) {
                $_SESSION['success_message'] = "File uploaded successfully!";
            } else {
                $_SESSION['error_message'] = "Error saving file information to database.";
                unlink($uploadFile);
            }
        } else {
            $_SESSION['error_message'] = "Error uploading file.";
        }
    } else {
        $_SESSION['error_message'] = "File type not allowed. Only images, videos, and PDFs are allowed.";
    }
    
    header("Location: media.php");
    exit();
}

// Handle file deletion
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    
    $stmt = $conn->prepare("SELECT filename FROM media WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $file = $stmt->get_result()->fetch_assoc();
    
    if ($file) {
        $filePath = '../uploads/' . $file['filename'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }
        
        $stmt = $conn->prepare("DELETE FROM media WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            $_SESSION['success_message'] = "File deleted successfully!";
        } else {
            $_SESSION['error_message'] = "Error deleting file.";
        }
    }
    
    header("Location: media.php");
    exit();
}

// Get media files with pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 12;
$offset = ($page - 1) * $perPage;

$search = $_GET['search'] ?? '';
$typeFilter = $_GET['type'] ?? '';

$whereClause = "WHERE 1=1";
$params = [];
$types = "";

if (!empty($search)) {
    $whereClause .= " AND filename LIKE ?";
    $searchParam = "%$search%";
    $params[] = $searchParam;
    $types .= "s";
}

if (!empty($typeFilter)) {
    $whereClause .= " AND file_type = ?";
    $params[] = $typeFilter;
    $types .= "s";
}

// Get total count
$countQuery = "SELECT COUNT(*) as total FROM media $whereClause";
$stmt = $conn->prepare($countQuery);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$totalRecords = $stmt->get_result()->fetch_assoc()['total'];
$totalPages = ceil($totalRecords / $perPage);

// Get media files
$query = "SELECT * FROM media $whereClause ORDER BY created_at DESC LIMIT $perPage OFFSET $offset";
$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$mediaFiles = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>

<div class="page-header">
    <div class="header-content">
        <h1 class="page-title">Media Manager</h1>
        <p class="page-subtitle">Upload and manage media files</p>
    </div>
    <div class="header-actions">
        <button class="btn btn-primary" onclick="openModal('uploadModal')">
            <i class="fas fa-upload"></i> Upload Media
        </button>
    </div>
</div>

<!-- Stats Cards -->
<div class="stats-grid mb-4">
    <div class="stat-card">
        <div class="stat-icon primary">
            <i class="fas fa-image"></i>
        </div>
        <div class="stat-value"><?php 
            $stmt = $conn->prepare("SELECT COUNT(*) as count FROM media WHERE file_type = 'image'");
            $stmt->execute();
            echo $stmt->get_result()->fetch_assoc()['count']; 
        ?></div>
        <div class="stat-label">Images</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon success">
            <i class="fas fa-video"></i>
        </div>
        <div class="stat-value"><?php 
            $stmt = $conn->prepare("SELECT COUNT(*) as count FROM media WHERE file_type = 'video'");
            $stmt->execute();
            echo $stmt->get_result()->fetch_assoc()['count']; 
        ?></div>
        <div class="stat-label">Videos</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon warning">
            <i class="fas fa-file-pdf"></i>
        </div>
        <div class="stat-value"><?php 
            $stmt = $conn->prepare("SELECT COUNT(*) as count FROM media WHERE file_type = 'application'");
            $stmt->execute();
            echo $stmt->get_result()->fetch_assoc()['count']; 
        ?></div>
        <div class="stat-label">Documents</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon danger">
            <i class="fas fa-hdd"></i>
        </div>
        <div class="stat-value"><?php 
            $stmt = $conn->prepare("SELECT SUM(file_size) as total FROM media");
            $stmt->execute();
            $totalBytes = $stmt->get_result()->fetch_assoc()['total'] ?: 0;
            echo number_format($totalBytes / 1024 / 1024, 1) . ' MB';
        ?></div>
        <div class="stat-label">Total Storage</div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="filter-form">
            <div class="filter-row">
                <div class="filter-group">
                    <input type="text" name="search" placeholder="Search files..." value="<?php echo htmlspecialchars($search); ?>" class="form-control">
                </div>
                <div class="filter-group">
                    <select name="type" class="form-control">
                        <option value="">All Types</option>
                        <option value="image" <?php echo $typeFilter == 'image' ? 'selected' : ''; ?>>Images</option>
                        <option value="video" <?php echo $typeFilter == 'video' ? 'selected' : ''; ?>>Videos</option>
                        <option value="application" <?php echo $typeFilter == 'application' ? 'selected' : ''; ?>>Documents</option>
                    </select>
                </div>
                <div class="filter-group">
                    <button type="submit" class="btn btn-secondary">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                    <a href="media.php" class="btn btn-outline-secondary">
                        <i class="fas fa-times"></i> Clear
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Media Grid -->
<div class="media-grid">
    <?php if (empty($mediaFiles)): ?>
        <div class="empty-state">
            <i class="fas fa-photo-video"></i>
            <p>No media files found</p>
            <button class="btn btn-primary" onclick="openModal('uploadModal')">Upload First File</button>
        </div>
    <?php else: ?>
        <?php foreach ($mediaFiles as $file): ?>
            <?php $displayName = preg_replace('/^[0-9]+_/', '', $file['filename']); ?>
            <div class="media-item">
                <div class="media-preview">
                    <?php if ($file['file_type'] === 'image'): ?>
                        <img src="../uploads/<?php echo htmlspecialchars($file['filename']); ?>" alt="<?php echo htmlspecialchars($displayName); ?>">
                    <?php elseif ($file['file_type'] === 'video'): ?>
                        <video controls>
                            <source src="../uploads/<?php echo htmlspecialchars($file['filename']); ?>" type="video/mp4">
                            <i class="fas fa-video"></i>
                        </video>
                    <?php else: ?>
                        <div class="file-icon">
                            <i class="fas fa-file-pdf"></i>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="media-info">
                    <h4><?php echo htmlspecialchars($displayName); ?></h4>
                    <div class="media-meta">
                        <span class="file-size"><?php echo number_format($file['file_size'] / 1024, 1); ?> KB</span>
                        <span class="file-type"><?php echo ucfirst($file['file_type']); ?></span>
                        <span class="upload-date"><?php echo date('M j, Y', strtotime($file['created_at'])); ?></span>
                    </div>
                </div>
                <div class="media-actions">
                    <button class="btn btn-sm btn-secondary" onclick="viewFile('../uploads/<?php echo htmlspecialchars($file['filename']); ?>', '<?php echo htmlspecialchars($file['file_type']); ?>')">
                        <i class="fas fa-eye"></i> View
                    </button>
                    <button class="btn btn-sm btn-success" onclick="copyFileUrl('<?php echo htmlspecialchars($file['filename']); ?>')">
                        <i class="fas fa-copy"></i> Copy URL
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="deleteFile(<?php echo $file['id']; ?>)">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Pagination -->
<?php if ($totalPages > 1): ?>
    <div class="pagination">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&type=<?php echo urlencode($typeFilter); ?>" 
               class="pagination-link <?php echo $i == $page ? 'active' : ''; ?>">
                <?php echo $i; ?>
            </a>
        <?php endfor; ?>
    </div>
<?php endif; ?>

<!-- Upload Modal -->
<div class="modal" id="uploadModal">
    <div class="modal-overlay" onclick="closeModal('uploadModal')"></div>
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Upload Media File</h3>
            <button class="modal-close" onclick="closeModal('uploadModal')">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="modal-body">
            <form id="uploadForm" method="POST" enctype="multipart/form-data">
                <div class="upload-area" id="uploadArea">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <h4>Drag & Drop File Here</h4>
                    <p>or click to browse</p>
                    <input type="file" name="media_file" id="mediaFile" accept="image/*,video/*,.pdf" required>
                    <div class="file-info" id="fileInfo" style="display: none;">
                        <span id="fileName"></span>
                        <button type="button" class="btn btn-sm btn-danger" onclick="clearFile()">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                
                <div class="allowed-types">
                    <h5>Allowed File Types:</h5>
                    <div class="type-list">
                        <span><i class="fas fa-image"></i> Images (JPG, PNG, GIF, WebP)</span>
                        <span><i class="fas fa-video"></i> Videos (MP4, WebM)</span>
                        <span><i class="fas fa-file-pdf"></i> Documents (PDF)</span>
                    </div>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeModal('uploadModal')">Cancel</button>
            <button type="submit" form="uploadForm" class="btn btn-primary">Upload File</button>
        </div>
    </div>
</div>

<!-- File Viewer Modal -->
<div class="modal" id="viewerModal">
    <div class="modal-overlay" onclick="closeModal('viewerModal')"></div>
    <div class="modal-content modal-large">
        <div class="modal-header">
            <h3 class="modal-title">File Viewer</h3>
            <button class="modal-close" onclick="closeModal('viewerModal')">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="modal-body">
            <div id="viewerContent"></div>
        </div>
    </div>
</div>

<style>
.media-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 1.5rem;
}

.media-item {
    background: var(--card-bg);
    border: 1px solid var(--border-color);
    border-radius: 16px;
    overflow: hidden;
    transition: all 0.3s ease;
}

.media-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
}

.media-preview {
    height: 200px;
    background: rgba(15, 23, 42, 0.6);
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
}

.media-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.media-preview video {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.file-icon {
    font-size: 3rem;
    color: var(--text-muted);
}

.media-info {
    padding: 1rem;
}

.media-info h4 {
    margin: 0 0 0.5rem 0;
    color: var(--text-primary);
    font-weight: 600;
    font-size: 0.9rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.media-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-bottom: 1rem;
}

.media-meta span {
    background: rgba(59, 130, 246, 0.1);
    color: var(--primary-color);
    padding: 0.25rem 0.5rem;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 500;
}

.media-actions {
    display: flex;
    gap: 0.5rem;
    padding: 0 1rem 1rem;
}

.upload-area {
    border: 2px dashed var(--border-color);
    border-radius: 12px;
    padding: 3rem 2rem;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
    position: relative;
}

.upload-area:hover {
    border-color: var(--primary-color);
    background: rgba(59, 130, 246, 0.05);
}

.upload-area i {
    font-size: 3rem;
    color: var(--primary-color);
    margin-bottom: 1rem;
}

.upload-area h4 {
    margin: 0 0 0.5rem 0;
    color: var(--text-primary);
}

.upload-area p {
    margin: 0;
    color: var(--text-muted);
}

#mediaFile {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    cursor: pointer;
}

.file-info {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    margin-top: 1rem;
    padding: 0.5rem;
    background: rgba(59, 130, 246, 0.1);
    border-radius: 8px;
}

.allowed-types {
    margin-top: 2rem;
}

.allowed-types h5 {
    margin: 0 0 0.75rem 0;
    color: var(--text-primary);
}

.type-list {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.type-list span {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--text-muted);
    font-size: 0.9rem;
}

.modal-large {
    max-width: 90vw;
    max-height: 90vh;
}

#viewerContent {
    text-align: center;
}

#viewerContent img {
    max-width: 100%;
    max-height: 70vh;
    border-radius: 8px;
}

#viewerContent video {
    max-width: 100%;
    max-height: 70vh;
    border-radius: 8px;
}

.empty-state {
    grid-column: 1 / -1;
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

.filter-row {
    display: grid;
    grid-template-columns: 2fr 1fr auto;
    gap: 1rem;
    align-items: end;
}

.filter-group {
    display: flex;
    gap: 0.5rem;
}

.pagination {
    display: flex;
    gap: 0.5rem;
    justify-content: center;
    margin-top: 2rem;
}

.pagination-link {
    padding: 0.5rem 0.75rem;
    background: var(--card-bg);
    border: 1px solid var(--border-color);
    border-radius: 8px;
    color: var(--text-secondary);
    text-decoration: none;
    transition: all 0.3s ease;
}

.pagination-link:hover {
    background: rgba(59, 130, 246, 0.1);
    color: var(--primary-color);
}

.pagination-link.active {
    background: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
}

@media (max-width: 768px) {
    .media-grid {
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    }
    
    .filter-row {
        grid-template-columns: 1fr;
    }
    
    .filter-group {
        flex-direction: column;
    }
    
    .media-actions {
        flex-wrap: wrap;
    }
}
</style>

<script>
function openModal(modalId) {
    document.getElementById(modalId).classList.add('show');
}

function closeModal(modalId) {
    document.getElementById(modalId).classList.remove('show');
    if (modalId === 'uploadModal') {
        clearFile();
    }
}

// File upload handling
const uploadArea = document.getElementById('uploadArea');
const mediaFile = document.getElementById('mediaFile');
const fileInfo = document.getElementById('fileInfo');
const fileName = document.getElementById('fileName');

uploadArea.addEventListener('click', () => {
    mediaFile.click();
});

mediaFile.addEventListener('change', (e) => {
    const file = e.target.files[0];
    if (file) {
        fileName.textContent = file.name;
        fileInfo.style.display = 'flex';
    }
});

function clearFile() {
    mediaFile.value = '';
    fileInfo.style.display = 'none';
    fileName.textContent = '';
}

// Drag and drop
uploadArea.addEventListener('dragover', (e) => {
    e.preventDefault();
    uploadArea.style.borderColor = 'var(--primary-color)';
    uploadArea.style.background = 'rgba(59, 130, 246, 0.1)';
});

uploadArea.addEventListener('dragleave', (e) => {
    e.preventDefault();
    uploadArea.style.borderColor = 'var(--border-color)';
    uploadArea.style.background = 'transparent';
});

uploadArea.addEventListener('drop', (e) => {
    e.preventDefault();
    uploadArea.style.borderColor = 'var(--border-color)';
    uploadArea.style.background = 'transparent';
    
    const files = e.dataTransfer.files;
    if (files.length > 0) {
        mediaFile.files = files;
        fileName.textContent = files[0].name;
        fileInfo.style.display = 'flex';
    }
});

function viewFile(filePath, fileType) {
    const viewerContent = document.getElementById('viewerContent');
    
    if (fileType === 'image') {
        viewerContent.innerHTML = `<img src="${filePath}" alt="Image">`;
    } else if (fileType === 'video') {
        viewerContent.innerHTML = `<video controls><source src="${filePath}"></video>`;
    } else {
        viewerContent.innerHTML = `<p>Cannot preview this file type. <a href="${filePath}" target="_blank">Download file</a></p>`;
    }
    
    openModal('viewerModal');
}

function copyFileUrl(filename) {
    const url = window.location.origin + '/admin/uploads/' + filename;
    navigator.clipboard.writeText(url).then(() => {
        alert('File URL copied to clipboard!');
    });
}

function deleteFile(id) {
    if (confirm('Are you sure you want to delete this file? This action cannot be undone.')) {
        window.location.href = 'media.php?delete=' + id;
    }
}
</script>

<?php require_once '../includes/footer.php'; ?>
