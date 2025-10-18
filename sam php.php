Project: Simple File & Image Host (HTML / CSS / JS / PHP)

This single text document contains a ready-to-use small website that lets you upload files and images, view them, and download/delete them. It includes PHP backend, a CSS file, and a JS file. Save these files into a folder on a PHP-enabled server (XAMPP, LAMP, etc.).


---

File: README.txt

Instructions:

1. Put the project folder into your server's web root (e.g., /var/www/html/myhost or htdocs).


2. Make sure uploads/ folder is writable by the web server user: chmod 755 uploads (or 775/777 if needed).


3. Access index.php in your browser.


4. For production, use HTTPS and stronger validation.




---

File: index.php

<?php
// index.php - shows upload form and list of files/images
$uploadDir = __DIR__ . '/uploads';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
$files = array_diff(scandir($uploadDir), ['.', '..']);
function is_image($f){ $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION)); return in_array($ext, ['jpg','jpeg','png','gif','webp','svg']); }
?>
<!doctype html>
<html lang="km">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>File & Image Host</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <main class="container">
    <h1>File & Image Host</h1>

    <section class="card">
      <h2>Upload file or image</h2>
      <form id="uploadForm" action="upload.php" method="post" enctype="multipart/form-data">
        <input type="file" name="file" id="fileInput" required>
        <div class="row">
          <button type="submit">Upload</button>
        </div>
      </form>
      <div id="msg"></div>
    </section>

    <section class="card">
      <h2>Files & Images</h2>
      <?php if (empty($files)): ?>
        <p>មិនមានឯកសារ​នៅឡើយទេ។</p>
      <?php else: ?>
        <div class="grid">
          <?php foreach ($files as $f): 
            $url = 'uploads/' . rawurlencode($f);
            $size = filesize($uploadDir . '/' . $f);
          ?>
            <div class="item">
              <?php if (is_image($f)): ?>
                <a href="<?= $url ?>" target="_blank"><img src="<?= $url ?>" alt="<?= htmlentities($f) ?>"></a>
              <?php else: ?>
                <div class="file-icon">📄</div>
              <?php endif; ?>
              <div class="meta">
                <div class="name" title="<?= htmlentities($f) ?>"><?= htmlentities($f) ?></div>
                <div class="info"><?= round($size/1024,2) ?> KB</div>
                <div class="actions">
                  <a href="<?= $url ?>" download>Download</a>
                  <a href="delete.php?file=<?= rawurlencode($f) ?>" class="danger" onclick="return confirm('លុបឯកសារ?')">Delete</a>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>

    <footer>Designed for simple file & image hosting • រក្សាសម្រាប់ប្រើផ្ទាល់ខ្លួន</footer>
  </main>
  <script src="assets/script.js"></script>
</body>
</html>


---

File: upload.php

<?php
// upload.php - handle file uploads
$uploadDir = __DIR__ . '/uploads';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }

if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    die('Upload failed.');
}

$file = $_FILES['file'];
$maxSize = 20 * 1024 * 1024; // 20 MB limit
if ($file['size'] > $maxSize) die('File too large (max 20 MB).');

// Allowed mime types / ext
$allowedExt = ['jpg','jpeg','png','gif','webp','svg','pdf','txt','zip','rar','doc','docx','xls','xlsx','ppt','pptx','mp3','mp4'];
$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
if (!in_array($ext, $allowedExt)) die('File type not allowed.');

// sanitize filename
$name = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($file['name']));
$target = $uploadDir . '/' . $name;

// avoid overwrite: add suffix if exists
$base = pathinfo($name, PATHINFO_FILENAME);
$i = 1;
while (file_exists($target)) {
  $name = $base . '_' . $i . '.' . $ext;
  $target = $uploadDir . '/' . $name;
  $i++;
}

if (!move_uploaded_file($file['tmp_name'], $target)) die('Failed to move uploaded file.');

// redirect back
header('Location: index.php');
exit;


---

File: delete.php

<?php
// delete.php - delete a file (simple)
$uploadDir = __DIR__ . '/uploads';
if (!isset($_GET['file'])) { header('Location: index.php'); exit; }
$f = $_GET['file'];
$path = realpath($uploadDir . '/' . $f);
// simple safety: ensure file is inside uploads folder
if ($path && strpos($path, realpath($uploadDir)) === 0 && is_file($path)) {
  unlink($path);
}
header('Location: index.php');
exit;


---

File: assets/style.css

/* Simple, clean styling */
*{box-sizing:border-box;font-family: system-ui, -apple-system, 'Noto Sans', sans-serif}
body{background:#f4f6f8;color:#111;margin:0;padding:20px}
.container{max-width:980px;margin:0 auto}
h1{margin:8px 0}
.card{background:#fff;padding:16px;border-radius:8px;box-shadow:0 6px 14px rgba(11,20,30,0.06);margin:16px 0}
.row{margin-top:10px}
button{padding:8px 12px;border:none;border-radius:6px;background:#0b74de;color:#fff;cursor:pointer}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:12px}
.item{background:#fff;padding:8px;border-radius:8px;border:1px solid #eef2f5}
.item img{width:100%;height:140px;object-fit:cover;border-radius:6px}
.file-icon{font-size:48px;text-align:center;padding:26px}
.meta{padding-top:8px}
.name{font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.info{font-size:12px;color:#666}
.actions{margin-top:6px}
.actions a{margin-right:8px;text-decoration:none;font-size:13px}
.actions a.danger{color:#c0392b}
footer{margin-top:18px;color:#666;font-size:13px}


---

File: assets/script.js

// basic client-side feedback
const form = document.getElementById('uploadForm');
const msg = document.getElementById('msg');
if (form) form.addEventListener('submit', ()=>{
  msg.textContent = 'Uploading...';
});


---

Folder: uploads/

This folder will store uploaded files. Create it and make it writable.



---

Security & production notes

Use HTTPS.

For public sites, add authentication before allowing uploads.

Validate mime type on server-side (finfo_file) for stronger checking.

Consider virus scanning for uploads in production.

Limit allowed file extensions and file size to acceptable range.

Avoid placing executable files in uploads and prevent PHP execution there (use .htaccess to disable PHP execution).



---

End of project. Save each code block into its corresponding file, upload to your server, and you're ready to go.

