<?php
require_once __DIR__ . '/config.php';
require_admin_login();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $summary = trim($_POST['summary'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $published_at = trim($_POST['published_at'] ?? date('Y-m-d H:i:s'));

    if ($title === '' || $content === '') {
        $error = 'Title and content are required.';
    } else {
        $photo = handle_photo_upload('image', NEWS_UPLOAD_DIR, 'news_', '', $error);
        if ($photo !== false) {
            $conn = get_db_connection();
            $stmt = $conn->prepare('INSERT INTO news (title, summary, content, image, published_at) VALUES (?, ?, ?, ?, ?)');
            $stmt->bind_param('sssss', $title, $summary, $content, $photo, $published_at);
            if ($stmt->execute()) {
                $stmt->close();
                flash('success', 'News article added successfully.');
                header('Location: news.php');
                exit();
            }
            $error = 'Unable to add news article.';
            $stmt->close();
        }
    }
}
$__active = 'news';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CARE Group | Add News</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../styles.css" />
</head>
<body>
  <?php include __DIR__ . '/../includes/navbar.php'; ?>
  <main class="container section">
    <div class="section-title">
      <h2>Add News</h2>
      <p>Post a new medical news article for the site.</p>
    </div>

    <div class="layout-two-col">
      <?php include __DIR__ . '/_sidebar.php'; ?>
      <section>
        <?php if ($error): ?>
          <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="card">
          <form class="form-grid" method="post" action="add_news.php" enctype="multipart/form-data">
            <div class="form-field full-width">
              <label for="title">Title</label>
              <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>" required>
            </div>
            <div class="form-field full-width">
              <label for="summary">Summary</label>
              <input type="text" id="summary" name="summary" value="<?php echo htmlspecialchars($_POST['summary'] ?? ''); ?>">
            </div>
            <div class="form-field full-width">
              <label for="content">Content</label>
              <textarea id="content" name="content" rows="6" required><?php echo htmlspecialchars($_POST['content'] ?? ''); ?></textarea>
            </div>
            <div class="form-field full-width">
              <label for="image">Image</label>
              <input type="file" id="image" name="image" accept="image/*">
            </div>
            <div class="form-field full-width">
              <label for="published_at">Published At</label>
              <input type="datetime-local" id="published_at" name="published_at" value="<?php echo htmlspecialchars($_POST['published_at'] ?? date('Y-m-d\TH:i')); ?>">
            </div>
            <div class="form-field full-width">
              <button class="btn" type="submit">Save News</button>
              <a class="btn btn-secondary" href="news.php">Cancel</a>
            </div>
          </form>
        </div>
      </section>
    </div>
  </main>
  <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
