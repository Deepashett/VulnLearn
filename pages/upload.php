<?php
/**
 * VULNERABILITY 4: Insecure File Upload
 * -----------------------------------------------------------------------
 * No validation is performed on:
 *   - file extension
 *   - MIME type
 *   - file content / magic bytes
 *   - file size
 *
 * Files are stored directly under /uploads/ using their original name,
 * which is also served by Apache with script execution enabled for
 * that directory in this lab (see README for the intentionally
 * permissive .htaccess-free /uploads folder).
 *
 * SECURE VERSION (see README.md "How to Fix"):
 *   - Whitelist allowed extensions (.jpg, .png, .gif)
 *   - Verify MIME type using finfo_file(), not the client-supplied type
 *   - Re-encode images via GD/Imagick to strip embedded payloads
 *   - Store outside the web root, or disable script execution in the
 *     upload directory, and rename files to random, non-executable names
 * -----------------------------------------------------------------------
 */
if (!isset($_SESSION['username'])) {
    header('Location: index.php?page=login');
    exit;
}

$message = '';
$uploadDir = __DIR__ . '/../uploads/';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    $file = $_FILES['image'];

    if ($file['error'] === UPLOAD_ERR_OK) {
        // VULNERABLE: original filename used as-is, no extension/MIME check
        $destination = $uploadDir . basename($file['name']);
        if (move_uploaded_file($file['tmp_name'], $destination)) {
            $message = '<div class="alert alert-success">File uploaded to /uploads/' . htmlspecialchars($file['name']) . '</div>';
        } else {
            $message = '<div class="alert alert-danger">Upload failed.</div>';
        }
    } else {
        $message = '<div class="alert alert-danger">Upload error code: ' . $file['error'] . '</div>';
    }
}

// List current uploads
$existing = array_diff(scandir($uploadDir), ['.', '..', '.gitkeep']);
?>
<h2>Upload Image</h2>
<?php echo $message; ?>

<form method="POST" action="index.php?page=upload" enctype="multipart/form-data" class="mb-4">
    <div class="mb-3">
        <label class="form-label">Choose file</label>
        <input type="file" name="image" class="form-control">
    </div>
    <button type="submit" class="btn btn-danger">Upload</button>
</form>

<p class="small text-muted">
    Lab hint: no extension, MIME type, or content validation is performed.
    Try uploading a <code>.php</code> file and then browse to it directly
    under <code>/VulnLearn/uploads/</code>.
</p>

<h5>Uploaded Files</h5>
<ul class="list-group">
<?php foreach ($existing as $f): ?>
    <li class="list-group-item">
        <a href="uploads/<?php echo rawurlencode($f); ?>" target="_blank"><?php echo htmlspecialchars($f); ?></a>
    </li>
<?php endforeach; ?>
<?php if (empty($existing)): ?>
    <li class="list-group-item text-muted">No files uploaded yet.</li>
<?php endif; ?>
</ul>
