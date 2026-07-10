<?php
require_once __DIR__ . '/config.php';
require_admin_login();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    header('Location: news.php');
    exit();
}

$conn = get_db_connection();
$stmt = $conn->prepare('SELECT * FROM news WHERE news_id = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$article = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$article) {
    header('Location: news.php');
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $summary = trim($_POST['summary'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $published_at = trim($_POST['published_at'] ?? $article['published_at']);

    if ($title === '' || $content === '') {
        $error = 'Title and content are required.';
    } else {
        $photo = handle_photo_upload('image', NEWS_UPLOAD_DIR, 'news_', $article['image'], $error);
        if ($photo !== false) {
            $update = $conn->prepare('UPDATE news SET title = ?, summary = ?, content = ?, image = ?, published_at = ? WHERE news_id = ?');
            $update->bind_param('sssssi', $title, $summary, $content, $photo, $published_at, $id);
            if ($update->execute()) {
                $update->close();
                flash('success', 'News article updated successfully.');
                header('Location: news.php');
                exit();
            }
            $error = 'Unable to update news article.';
            $update->close();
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
  <title>CARE Group | Edit News</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../styles.css" />
</head>
<body>
  <?php include __DIR__ . '/../includes/navbar.php'; ?>
  <main class="container section">
    <div class="section-title">
      <h2>Edit News</h2>
      <p>Update the news article content for the public site.</p>
    </div>

    <div class="layout-two-col">
      <?php include __DIR__ . '/_sidebar.php'; ?>
      <section>
        <?php if ($error): ?>
          <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="card">
          <form class="form-grid" method="post" action="edit_news.php?id=<?php echo htmlspecialchars($id); ?>" enctype="multipart/form-data">
            <div class="form-field full-width">
              <label for="title">Title</label>
              <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($_POST['title'] ?? $article['title']); ?>" required>
            </div>
            <div class="form-field full-width">
              <label for="summary">Summary</label>
              <input type="text" id="summary" name="summary" value="<?php echo htmlspecialchars($_POST['summary'] ?? $article['summary']); ?>">
            </div>
            <div class="form-field full-width">
              <label for="content">Content</label>
              <textarea id="content" name="content" rows="6" required><?php echo htmlspecialchars($_POST['content'] ?? $article['content']); ?></textarea>
            </div>
            <div class="form-field full-width">
              <label for="image">Image</label>
              <input type="file" id="image" name="image" accept="image/*">
              <?php if ($article['image']): ?>
                <p style="margin:.5rem 0 0;color:var(--text-muted);">Current: <?php echo htmlspecialchars($article['image']); ?></p>
              <?php endif; ?>
            </div>
            <div class="form-field full-width">
              <label for="published_at">Published At</label>
              <input type="datetime-local" id="published_at" name="published_at" value="<?php echo htmlspecialchars($_POST['published_at'] ?? date('Y-m-d\TH:i', strtotime($article['published_at']))); ?>">
            </div>
            <div class="form-field full-width">
              <button class="btn" type="submit">Save Changes</button>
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
