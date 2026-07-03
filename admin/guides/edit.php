<?php
include '../includes/header.php';

$error = '';
$success = '';
$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: index.php");
    exit();
}

try {
    $db = PdoDatabase::getInstance()->getConnection();
    
    // Fetch guide data
    $stmt = $db->prepare("SELECT * FROM guides WHERE id = ?");
    $stmt->execute([$id]);
    $guide = $stmt->fetch();
    
    if (!$guide) {
        header("Location: index.php");
        exit();
    }
    
    // Fetch categories
    $categories = $db->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();
    
} catch (PDOException $e) {
    $error = "Error fetching data.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitizeInput($_POST['title']);
    $title_ur = sanitizeInput($_POST['title_ur']);
    $category_id = $_POST['category_id'];
    $description = $_POST['description'];
    $description_ur = $_POST['description_ur'];
    $symptoms = $_POST['symptoms'];
    $symptoms_ur = $_POST['symptoms_ur'];
    $steps = $_POST['steps'];
    $steps_ur = $_POST['steps_ur'];
    $do_s = $_POST['do_s'];
    $do_s_ur = $_POST['do_s_ur'];
    $dont_s = $_POST['dont_s'];
    $dont_s_ur = $_POST['dont_s_ur'];
    $video_url = sanitizeInput($_POST['video_url']);
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    
    $image_name = $guide['image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, ALLOWED_FILE_TYPES, true) && $_FILES['image']['size'] <= MAX_FILE_SIZE) {
            $filename_new = 'guide_' . uniqid() . '.' . $ext;
            $projectRoot = realpath(__DIR__ . '/../../');
            $uploadDirAbs = $projectRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, GUIDE_UPLOAD_DIR);
            if (!is_dir($uploadDirAbs)) {
                @mkdir($uploadDirAbs, 0775, true);
            }
            $upload_path = $uploadDirAbs . DIRECTORY_SEPARATOR . $filename_new;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                // Delete old image if exists
                if ($guide['image']) {
                    $oldAbs = $projectRoot . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, ltrim($guide['image'], '/\\'));
                    if (file_exists($oldAbs)) {
                        @unlink($oldAbs);
                    }
                }
                $image_name = GUIDE_UPLOAD_DIR . $filename_new;
            } else {
                $error = "Failed to upload image.";
            }
        } else {
            $error = "Invalid image type. Allowed: JPG, PNG, WEBP.";
        }
    }

    if (!$error) {
        try {
            $sql = "UPDATE guides SET 
                    title = ?, title_ur = ?, category_id = ?, description = ?, description_ur = ?, 
                    symptoms = ?, symptoms_ur = ?, steps = ?, steps_ur = ?, do_s = ?, do_s_ur = ?, 
                    dont_s = ?, dont_s_ur = ?, image = ?, video_url = ?, is_featured = ? 
                    WHERE id = ?";
            $stmt = $db->prepare($sql);
            $stmt->execute([
                $title, $title_ur, $category_id, $description, $description_ur, 
                $symptoms, $symptoms_ur, $steps, $steps_ur, $do_s, $do_s_ur, 
                $dont_s, $dont_s_ur, $image_name, $video_url, $is_featured, $id
            ]);
            
            header("Location: index.php?msg=updated");
            exit();
        } catch (PDOException $e) {
            $error = "Database error: " . $e->getMessage();
        }
    }
}
?>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="admin-card">
                <form method="POST" action="" enctype="multipart/form-data" class="admin-form">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">GUIDE TITLE (ENGLISH)</label>
                            <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($guide['title']); ?>" required>
                        </div>
                        <div class="col-md-6 text-end" dir="rtl">
                            <label class="form-label text-muted small fw-bold">عنوان (اردو)</label>
                            <input type="text" name="title_ur" class="form-control text-end" value="<?php echo htmlspecialchars($guide['title_ur']); ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">CATEGORY</label>
                            <select name="category_id" class="form-select" required>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>" <?php echo $guide['category_id'] == $cat['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cat['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">VIDEO URL (YOUTUBE EMBED)</label>
                            <input type="url" name="video_url" class="form-control" value="<?php echo htmlspecialchars($guide['video_url']); ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">DESCRIPTION (ENGLISH)</label>
                            <textarea name="description" class="form-control" rows="4"><?php echo htmlspecialchars($guide['description']); ?></textarea>
                        </div>
                        <div class="col-md-6 text-end" dir="rtl">
                            <label class="form-label text-muted small fw-bold">تفصیل (اردو)</label>
                            <textarea name="description_ur" class="form-control text-end" rows="4"><?php echo htmlspecialchars($guide['description_ur']); ?></textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">SYMPTOMS (ENGLISH)</label>
                            <textarea name="symptoms" class="form-control" rows="4"><?php echo htmlspecialchars($guide['symptoms']); ?></textarea>
                        </div>
                        <div class="col-md-6 text-end" dir="rtl">
                            <label class="form-label text-muted small fw-bold">علامات (اردو)</label>
                            <textarea name="symptoms_ur" class="form-control text-end" rows="4"><?php echo htmlspecialchars($guide['symptoms_ur']); ?></textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label text-muted small fw-bold">EMERGENCY STEPS (ENGLISH)</label>
                            <div id="steps-editor" style="height: 200px;" class="text-white">
                                <?php echo $guide['steps']; ?>
                            </div>
                            <input type="hidden" name="steps" id="steps-input">
                        </div>
                        <div class="col-12 text-end" dir="rtl">
                            <label class="form-label text-muted small fw-bold">ہنگامی اقدامات (اردو)</label>
                            <textarea name="steps_ur" class="form-control text-end" rows="6"><?php echo htmlspecialchars($guide['steps_ur']); ?></textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">DO'S (ENGLISH)</label>
                            <textarea name="do_s" class="form-control" rows="3"><?php echo htmlspecialchars($guide['do_s']); ?></textarea>
                        </div>
                        <div class="col-md-6 text-end" dir="rtl">
                            <label class="form-label text-muted small fw-bold">کیا کریں (اردو)</label>
                            <textarea name="do_s_ur" class="form-control text-end" rows="3"><?php echo htmlspecialchars($guide['do_s_ur']); ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">DON'TS (ENGLISH)</label>
                            <textarea name="dont_s" class="form-control" rows="3"><?php echo htmlspecialchars($guide['dont_s']); ?></textarea>
                        </div>
                        <div class="col-md-6 text-end" dir="rtl">
                            <label class="form-label text-muted small fw-bold">کیا نہ کریں (اردو)</label>
                            <textarea name="dont_s_ur" class="form-control text-end" rows="3"><?php echo htmlspecialchars($guide['dont_s_ur']); ?></textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">COVER IMAGE</label>
                            <?php if ($guide['image']): ?>
                                <div class="mb-2">
                                    <img src="<?php echo htmlspecialchars(buildAppUrl($guide['image'])); ?>" class="rounded" width="100" onerror="this.src='<?php echo htmlspecialchars(buildAppUrl(NO_IMAGE_PATH)); ?>'">
                                </div>
                            <?php endif; ?>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>
                        <div class="col-md-6 d-flex align-items-center">
                            <div class="form-check form-switch mt-4">
                                <input class="form-check-input" type="checkbox" name="is_featured" id="isFeatured" <?php echo $guide['is_featured'] ? 'checked' : ''; ?>>
                                <label class="form-check-label ms-2" for="isFeatured">Mark as Featured Guide</label>
                            </div>
                        </div>

                        <div class="col-12 mt-5">
                            <div class="d-flex gap-3">
                                <button type="submit" class="btn btn-primary-admin px-5">Save Changes</button>
                                <a href="index.php" class="btn btn-outline-secondary rounded-pill px-5">Cancel</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script>
    var quill = new Quill('#steps-editor', {
        theme: 'snow',
        modules: {
            toolbar: [['bold', 'italic', 'underline'], [{ 'list': 'ordered'}, { 'list': 'bullet' }], ['clean']]
        }
    });
    document.querySelector('form').onsubmit = function() {
        document.querySelector('#steps-input').value = quill.root.innerHTML;
    };
</script>
<style>
    .ql-toolbar.ql-snow { border-color: rgba(255,255,255,0.1); background: rgba(255,255,255,0.05); }
    .ql-container.ql-snow { border-color: rgba(255,255,255,0.1); background: rgba(255,255,255,0.02); }
    .ql-snow .ql-stroke { stroke: #fff; }
    .ql-snow .ql-fill { fill: #fff; }
    .ql-snow .ql-picker { color: #fff; }
</style>

<?php include '../includes/footer.php'; ?>
