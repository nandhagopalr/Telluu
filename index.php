<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';

$categories = [
  'Food' => '🍔', 'Money' => '💰', 'Vehicle' => '🚗',
  'House' => '🏠', 'Movie' => '🎬', 'Jobs' => '💼',
  'Education' => '📚', 'Services' => '🛠️', 'Other' => '✨'
];

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category = trim($_POST['category'] ?? 'Other');
    $requirement = trim($_POST['requirement'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $consent = isset($_POST['consent']);

    if (!array_key_exists($category, $categories)) $errors[] = 'Please choose a valid category.';
    if (mb_strlen($requirement) < 3 || mb_strlen($requirement) > 500) $errors[] = 'Requirement must be 3–500 characters.';
    if (!preg_match('/^[0-9+().\-\s]{7,20}$/', $phone)) $errors[] = 'Enter a valid contact number.';
    if (!$consent) $errors[] = 'Please confirm that you agree to display your phone number publicly.';

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO posts (category, requirement, phone) VALUES (:category, :requirement, :phone)');
        $stmt->execute([':category' => $category, ':requirement' => $requirement, ':phone' => $phone]);
        header('Location: index.php?posted=1');
        exit;
    }
}

$stmt = $pdo->query('SELECT id, category, requirement, phone, created_at FROM posts WHERE is_active = 1 ORDER BY created_at DESC LIMIT 100');
$posts = $stmt->fetchAll();
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>TELLU — Share what you need</title>
<meta name="description" content="TELLU is a simple community board to post what you need and connect by phone.">
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="index.php"><span class="brand-mark">T</span><span>TELLU</span></a>
  <span class="tagline">Ask. Share. Connect.</span>
</header>
<main class="container">
  <section class="hero">
    <div class="hero-copy">
      <span class="eyebrow">COMMUNITY REQUEST BOARD</span>
      <h1>What do you<br><em>need today?</em></h1>
      <p>Share what you're looking for. Let your community help you find it.</p>
    </div>
    <div class="hero-art" aria-hidden="true"><span>💬</span><span>🤝</span><span>✨</span></div>
  </section>

  <section class="composer card">
    <div class="section-heading">
      <div><span class="eyebrow">CREATE A POST</span><h2>Tell the community</h2></div>
      <span class="post-count">FREE TO POST</span>
    </div>
    <?php if (isset($_GET['posted'])): ?><div class="success">Your requirement has been posted successfully.</div><?php endif; ?>
    <?php if ($errors): ?><div class="error"><?php foreach ($errors as $error): ?><div><?= e($error) ?></div><?php endforeach; ?></div><?php endif; ?>
    <form method="post" action="index.php">
      <label class="field-label">Choose a category</label>
      <div class="categories">
        <?php foreach ($categories as $name => $emoji): ?>
        <label class="category-option">
          <input type="radio" name="category" value="<?= e($name) ?>" <?= (($category ?? '') === $name || (!isset($category) && $name === 'Other')) ? 'checked' : '' ?>>
          <span class="category-tile"><span class="category-emoji"><?= $emoji ?></span><span><?= e($name) ?></span></span>
        </label>
        <?php endforeach; ?>
      </div>
      <label class="field-label" for="requirement">Your requirement</label>
      <textarea id="requirement" name="requirement" maxlength="500" placeholder="Type what you want..." required><?= e($requirement ?? '') ?></textarea>
      <div class="form-row">
        <div class="phone-field">
          <label class="field-label" for="phone">Contact number</label>
          <input id="phone" name="phone" type="tel" maxlength="20" placeholder="Enter your phone number" value="<?= e($phone ?? '') ?>" required>
        </div>
        <button class="post-button" type="submit">Post requirement <span>↗</span></button>
      </div>
      <label class="consent"><input type="checkbox" name="consent" required> I agree that my phone number will be visible publicly with this post.</label>
      <p class="privacy-note">Please post only information you are comfortable sharing. Do not include passwords, bank details or other sensitive information.</p>
    </form>
  </section>

  <section class="listing-section">
    <div class="listing-head">
      <div><span class="eyebrow">COMMUNITY BOARD</span><h2>Recent requirements</h2></div>
      <span class="result-count"><?= count($posts) ?> POSTS</span>
    </div>
    <?php if (!$posts): ?>
      <div class="empty card"><div class="empty-icon">🪄</div><h3>Be the first to post</h3><p>Your community board starts with you.</p></div>
    <?php else: ?>
      <div class="post-list">
      <?php foreach ($posts as $post): ?>
        <article class="post-card card">
          <div class="post-top">
            <span class="post-category"><?= $categories[$post['category']] ?? '✨' ?> <?= e($post['category']) ?></span>
            <time><?= e(date('d M Y', strtotime($post['created_at']))) ?></time>
          </div>
          <p class="requirement-text"><?= nl2br(e($post['requirement'])) ?></p>
          <div class="contact-line"><span class="contact-label">CONTACT NUMBER</span><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $post['phone'])) ?>"><?= e($post['phone']) ?></a></div>
        </article>
      <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>
</main>
<footer><strong>TELLU</strong><span>Simple sharing. Real connections.</span><small>© <?= date('Y') ?> TELLU</small></footer>
</body>
</html>
