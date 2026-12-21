<html>
  <head>
    <link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" />
  </head>
  <body>
    <div class="container">
      <h1>List Post</h1>
      <table class="table table-striped">
        <tbody>
          <tr><td>ID</td><td><?php echo $result['id'] ?></td></tr>
          <tr><td>User ID</td><td><?php echo $result['user_id'] ?></td></tr>
          <tr><td>Title</td><td><?php echo htmlspecialchars($result['title']) ?></td></tr>
          <tr><td>Content</td><td><?php echo htmlspecialchars($result['content']) ?></td></tr>
          <tr><td>Status</td><td><?php echo $result['status'] ?></td></tr>
          <tr><td>Created At</td><td><?php echo $result['created_at'] ?></td></tr>
          <tr><td>Updated At</td><td><?php echo $result['updated_at'] ?></td></tr>
        </tbody>
      </table>
      <a href="/posts/create-xml" class="btn btn-primary">Tambah Post Lagi</a>
      <a href="/posts/get-request-xml" class="btn btn-secondary">Lihat Daftar Post</a>
    </div>
  </body>
</html>