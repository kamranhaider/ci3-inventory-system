<!doctype html>
<html>
<head>
    <title>Inventory</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container py-4">
    <div class="d-flex justify-content-between mb-3">
        <h3>Products</h3>
        <a href="<?php echo site_url('products/create'); ?>" class="btn btn-primary">New</a>
    </div>
    <table class="table table-bordered">
        <thead><tr><th>ID</th><th>Name</th><th>SKU</th><th>Qty</th></tr></thead>
        <tbody>
          <?php foreach ($products as $p): ?>
            <tr>
                <td><?php echo $p->id ?></td>
                <td><?php echo htmlspecialchars($p->name); ?></td>
                <td><?php echo htmlspecialchars($p->sku); ?></td>
                <td><?php echo (int)$p->qty; ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
