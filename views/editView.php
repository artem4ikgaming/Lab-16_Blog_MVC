<?php include 'views/layout/header.php'; ?>

<form method="post" class="card">
  <div class="card-body">
    <h3>Редагувати пост</h3>

    <input type="hidden" name="action" value="update">
    <input type="hidden" name="id" value="<?= $post->id ?>">

    <div class="mb-3">
      <label>Заголовок</label>
      <input type="text" name="title"
             value="<?= htmlspecialchars($post->title) ?>"
             class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Текст (Markdown)</label>
      <textarea name="content" class="form-control" rows="5" required>
<?= htmlspecialchars($post->content) ?>
      </textarea>
    </div>

    <button class="btn btn-primary">Зберегти</button>
  </div>
</form>

<?php include 'views/layout/footer.php'; ?>
