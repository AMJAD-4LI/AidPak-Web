<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../includes/auth_check.php';

$id = $_GET['id'] ?? null;

if ($id) {
    try {
        $db = PdoDatabase::getInstance()->getConnection();
        
        // Fetch image path to delete file
        $stmt = $db->prepare("SELECT image FROM guides WHERE id = ?");
        $stmt->execute([$id]);
        $guide = $stmt->fetch();
        
        if ($guide && $guide['image']) {
            $projectRoot = realpath(__DIR__ . '/../../');
            $file_path = $projectRoot . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, ltrim($guide['image'], '/\\'));
            if (file_exists($file_path)) {
                unlink($file_path);
            }
        }
        
        // Delete from database
        $stmt = $db->prepare("DELETE FROM guides WHERE id = ?");
        $stmt->execute([$id]);
        
        header("Location: index.php?msg=deleted");
        exit();
    } catch (PDOException $e) {
        die("Error deleting guide: " . $e->getMessage());
    }
} else {
    header("Location: index.php");
    exit();
}
?>
