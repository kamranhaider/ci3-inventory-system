<!doctype html>
<html>
<head>
    <title>New Product</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container py-4">
    <h3 class="mb-3">Add Product</h3>
    <form method="post" action="">
        <div class="mb-3">
            <label>Name</label>
            <input class="form-control" name="name" required>
        </div>
        <div class="mb-3">
            <label>SKU</label>
            <input class="form-control" name="sku">
        </div>
        <div class="mb-3">
            <label>Qty</label>
            <input class="form-control" name="qty" type="number">
        </div>
        <button class="btn btn-primary">Save</button>
    </form>
</div>
</body>
</html>
