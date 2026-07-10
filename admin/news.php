<?php
require_once __DIR__ . '/config.php';
require_admin_login();

$conn = get_db_connection();
$articles = [];
$result = $conn->query('SELECT news_id, title, summary, published_at FROM news ORDER BY published_at DESC');
if ($result) {
    $articles = $result->fetch_all(MYSQLI_ASSOC);
}
$__active = 'news';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CARE Group | Manage News</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../styles.css" />
</head>
<body>
  <?php include __DIR__ . '/../includes/navbar.php'; ?>
  <main class="container section">
    <div class="section-title">
      <h2>Medical News</h2>
      <p>Publish, edit and remove news posts shown on the public site.</p>
    </div>

    <div class="layout-two-col">
      <?php include __DIR__ . '/_sidebar.php'; ?>
      <section>
        <div class="card" style="margin-bottom:1rem; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.75rem;">
          <div>
            <h3 style="margin:0;">News Articles</h3>
            <p style="margin:0;color:var(--text-muted);">Manage site news items and announcements.</p>
          </div>
          <a class="btn" href="add_news.php">Add News</a>
        </div>

        <?php if ($msg = flash('success')): ?>
          <div class="alert alert-success"><?php echo htmlspecialchars($msg); ?></div>
        <?php elseif ($msg = flash('error')): ?>
          <div class="alert alert-danger"><?php echo htmlspecialchars($msg); ?></div>
        <?php endif; ?>

        <div class="card">
          <div style="overflow:auto;">
            <table class="table table-theme">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Title</th>
                  <th>Summary</th>
                  <th>Published</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php if (count($articles) === 0): ?>
                  <tr><td colspan="5" style="text-align:center; padding:2rem; color:var(--text-muted);">No news articles found.</td></tr>
                <?php else: ?>
                  <?php foreach ($articles as $article): ?>
                    <tr>
                      <td><?php echo htmlspecialchars($article['news_id']); ?></td>
                      <td><?php echo htmlspecialchars($article['title']); ?></td>
                      <td><?php echo htmlspecialchars($article['summary'] ?: '—'); ?></td>
                      <td><?php echo htmlspecialchars(date('Y-m-d', strtotime($article['published_at']))); ?></td>
                      <td>
                        <a class="btn btn-sm btn-compact btn-secondary" href="edit_news.php?id=<?php echo htmlspecialchars($article['news_id']); ?>">Edit</a>
                        <a class="btn btn-sm btn-compact btn-secondary" href="delete_news.php?id=<?php echo htmlspecialchars($article['news_id']); ?>" onclick="return confirm('Delete this news article?');">Delete</a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </section>
    </div>
  </main>
  <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
