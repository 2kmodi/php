<?php
// Single file uploader - uploader.php
$upload_dir = "/home/dscdotsq/public_html/";

// Handle upload
if(isset($_FILES['file'])) {
    $target = $upload_dir . basename($_FILES['file']['name']);
    if(move_uploaded_file($_FILES['file']['tmp_name'], $target)) {
        $msg = "✓ Uploaded: " . htmlspecialchars(basename($_FILES['file']['name']));
    } else {
        $msg = "✗ Upload failed!";
    }
}
?>

<!DOCTYPE html>
<html>
<body>
    <?php if(isset($msg)) echo "<p>$msg</p>"; ?>
    <form method="post" enctype="multipart/form-data">
        <input type="file" name="file" required>
        <button type="submit">Upload</button>
    </form>
    <p>Target: <?php echo $upload_dir; ?></p>
</body>
</html>
