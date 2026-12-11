<?php
declare(strict_types=1);

require __DIR__ . '/_init.php';
require_once __DIR__ . '/../includes/admin_layout.php';

$fields = [
    'hero_label' => 'Hero eyebrow',
    'hero_title' => 'Hero title',
    'hero_subtitle' => 'Hero description',
    'company_name' => 'Company name',
    'phone' => 'Phone',
    'email' => 'Email',
    'address' => 'Address',
];
$errorMessage = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $save = $pdo->prepare(
        'INSERT INTO site_content (content_key, content_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE content_value=VALUES(content_value)'
    );
    try {
        $pdo->beginTransaction();
        foreach ($fields as $key => $label) {
            $value = trim((string) ($_POST[$key] ?? ''));
            if ($value === '' || mb_strlen($value) > 1000) {
                throw new RuntimeException($label . ' is required and must be 1,000 characters or fewer.');
            }
            $save->execute([$key, $value]);
        }
        $pdo->commit();
        flash('success', 'Site content saved.');
        redirect('settings.php');
    } catch (RuntimeException $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $errorMessage = $error->getMessage();
    } catch (PDOException $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('Site content save failed: ' . $error->getMessage());
        $errorMessage = 'Site content could not be saved.';
    }
}

$values = [];
foreach ($fields as $key => $label) {
    $values[$key] = setting($pdo, $key);
}
admin_header('Site content');
?>
<div class="mb-4"><h1 class="h2 mb-1">Site content</h1><p class="text-secondary mb-0">Edit the homepage hero and company contact information.</p></div>
<?php if ($errorMessage !== ''): ?><div class="alert alert-danger"><?= e($errorMessage) ?></div><?php endif; ?>
<div class="card border-0 shadow-sm"><div class="card-body p-4">
  <form method="post">
    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
    <?php foreach ($fields as $key => $label): ?>
      <div class="mb-3">
        <label class="form-label" for="<?= e($key) ?>"><?= e($label) ?></label>
        <?php if ($key === 'hero_subtitle' || $key === 'address'): ?>
          <textarea class="form-control" id="<?= e($key) ?>" name="<?= e($key) ?>" rows="<?= $key === 'hero_subtitle' ? 3 : 2 ?>" required><?= e($values[$key]) ?></textarea>
        <?php else: ?>
          <input class="form-control" id="<?= e($key) ?>" name="<?= e($key) ?>" value="<?= e($values[$key]) ?>" required>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
    <button class="btn btn-brand" type="submit">Save site content</button>
  </form>
</div></div>
<?php admin_footer(); ?>
