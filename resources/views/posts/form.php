<?php
  $e = function ($value) {
      return htmlspecialchars((string) $value);
  };
  $status = $old['status'] ?? 'draft';
  $action  = $action  ?? '/posts/store';
  $heading = $heading ?? 'Tambah Post';
  $listUrl = $listUrl ?? '/posts/get-request-json';
?>
<html>
  <head>
    <title>Tambah Post</title>
    <link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" />
  </head>
  <body>
    <div class="container">
      <h1><?php echo $e($heading); ?></h1>

      <?php if (!empty($errors)) { ?>
        <div class="alert alert-danger">
          <ul class="mb-0">
            <?php foreach ($errors as $error) { ?>
              <li><?php echo $e($error); ?></li>
            <?php } ?>
          </ul>
        </div>
      <?php } ?>

      <form action="<?php echo $e($action); ?>" method="POST">
        <div class="form-group">
          <label for="title">Title</label>
          <input type="text" class="form-control" id="title" name="title"
                 value="<?php echo $e($old['title'] ?? ''); ?>" minlength="5" required>
        </div>

        <div class="form-group">
          <label for="content">Content</label>
          <textarea class="form-control" id="content" name="content" rows="5"
                    minlength="10" required><?php echo $e($old['content'] ?? ''); ?></textarea>
        </div>

        <div class="form-group">
          <label for="status">Status</label>
          <select class="form-control" id="status" name="status">
            <option value="draft" <?php echo $status == 'draft' ? 'selected' : ''; ?>>draft</option>
            <option value="published" <?php echo $status == 'published' ? 'selected' : ''; ?>>published</option>
          </select>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="<?php echo $e($listUrl); ?>" class="btn btn-secondary">Lihat Daftar Post</a>
      </form>
    </div>
  </body>
</html>