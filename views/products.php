<?php
ob_start();
?>

<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Products</h2>
        <p class="text-muted mb-0">Manage and track all your products</p>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">

        <div class="row g-0 align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-pencil-square text-primary me-2"></i>
                    <?= isset($aproduct) ? 'Edit Product' : 'Product Form' ?>
                </h5>
                <small class="text-muted">Fill in the details of your craft soda drink</small>
            </div>
            <div class="col-auto">
                <span class="badge bg-primary">Required fields</span>
            </div>
        </div>
          
        <hr>

        <form action="<?= BASE_URL ?>productcontroller/<?= isset($aproduct) ? 'update' : 'save' ?>" method="post" class="needs-validation" novalidate>
            <?php if (isset($aproduct)): ?>
                <input type="hidden" name="original_product_num" value="<?= htmlspecialchars($aproduct['fld_product_num']) ?>">
            <?php endif; ?>

            <div class="row g-3">
                <div class="col-md-3">
                    <label for="pid" class="form-label">Product ID <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="product_num" id="pid" type="text" class="form-control" placeholder="Enter Product ID" value="<?= isset($aproduct) ? htmlspecialchars($aproduct['fld_product_num']) : '' ?>" required>
                </div>
                <div class="col-md-3">
                    <label for="name" class="form-label">Name <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="product_name" id="name" type="text" class="form-control" placeholder="Enter Product Name" value="<?= isset($aproduct) ? htmlspecialchars($aproduct['fld_product_name']) : '' ?>" required>
                </div>
                <div class="col-md-3">
                    <label for="price" class="form-label">Price <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="product_price" id="price" type="number" class="form-control" placeholder="Enter Price" value="<?= isset($aproduct) ? htmlspecialchars($aproduct['fld_product_price']) : '' ?>" required min="0" step="0.01">
                </div>
                <div class="col-md-3">
                    <label for="brand" class="form-label">Brand <span class="text-danger" aria-hidden="true">*</span></label>
                    <?php
                    $brands = ['Craft Soda Co', 'Artisan Brew', 'Botanical Soda'];
                    $selectedBrand = $aproduct['fld_product_brand'] ?? '';
                    ?>
                    <select name="product_brand" id="brand" class="form-select" required>
                        <option value="">Select Brand</option>
                        <?php foreach ($brands as $brand): ?>
                            <option value="<?= htmlspecialchars($brand) ?>" <?= $selectedBrand === $brand ? 'selected' : '' ?>><?= htmlspecialchars($brand) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="flavor_profile" class="form-label">Flavor Profile <span class="text-danger" aria-hidden="true">*</span></label>
                    <?php
                    $flavors = ['Fruity & Sweet', 'Herbal & Floral', 'Spicy & Tangy', 'Citrus & Zesty'];
                    $selectedFlavor = $aproduct['fld_product_condition'] ?? '';
                    ?>
                    <select name="product_condition" id="flavor_profile" class="form-select" required>
                        <option value="">Select Profile</option>
                        <?php foreach ($flavors as $flavor): ?>
                            <option value="<?= htmlspecialchars($flavor) ?>" <?= $selectedFlavor === $flavor ? 'selected' : '' ?>><?= htmlspecialchars($flavor) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="volume" class="form-label">Bottle Size (ml) <span class="text-danger" aria-hidden="true">*</span></label>
                    <?php
                    $volumes = ['250' => '250ml Glass Bottle', '330' => '330ml Standard Bottle', '500' => '500ml Sharing Bottle'];
                    $selectedVolume = (string)($aproduct['fld_product_year'] ?? '');
                    ?>
                    <select name="product_year" id="volume" class="form-select" required>
                        <option value="">Select Size</option>
                        <?php foreach ($volumes as $val => $label): ?>
                            <option value="<?= $val ?>" <?= $selectedVolume === $val ? 'selected' : '' ?>><?= htmlspecialchars($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                  
                <div class="col-md-3">
                    <label for="quantity" class="form-label">Quantity <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="product_quantity" id="quantity" type="number" class="form-control" placeholder="Enter Quantity" value="<?= isset($aproduct) ? htmlspecialchars($aproduct['fld_product_quantity']) : '' ?>" required min="0">
                </div>

                <div class="col-md-3">
                    <label for="product_image" class="form-label">Image Filename</label>
                    <input name="product_image" id="product_image" type="text" class="form-control" placeholder="e.g. p001.jpg" value="<?= isset($aproduct) ? htmlspecialchars($aproduct['fld_product_image']) : '' ?>">
                </div>
            </div>
              
            <hr class="mt-4 mb-3">
              
            <div>
                <button type="submit" name="<?= isset($aproduct) ? 'update' : 'create' ?>" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i><?= isset($aproduct) ? 'Update' : 'Create' ?>
                </button>
                <button type="reset" class="btn btn-secondary">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>Clear
                </button>
                <?php if (isset($aproduct)): ?>
                    <a href="<?= BASE_URL ?>productcontroller" class="btn btn-outline-secondary">Cancel</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
  
        <div class="row align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-table text-primary me-2"></i>
                    Product List
                </h5>
                <small class="text-muted">View and manage all products in the inventory</small>
            </div>
            <div class="col-auto">
                <span class="badge bg-success">Total: <?= count($products ?? []) ?> items</span>
            </div>
        </div>

        <hr>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Product ID</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Brand</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($products)): ?>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td><?= htmlspecialchars($product['fld_product_num']) ?></td>
                                <td><?= htmlspecialchars($product['fld_product_name']) ?></td>
                                <td>$<?= number_format((float)$product['fld_product_price'], 2) ?></td>
                                <td><?= htmlspecialchars($product['fld_product_brand']) ?></td>
                                <td>
                                    <a href="<?= BASE_URL ?>productcontroller/edit/<?= htmlspecialchars($product['fld_product_num']) ?>" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <?php if (!empty($product['fld_product_image'])): ?>
                                        <a href="<?= BASE_URL ?>image/<?= htmlspecialchars($product['fld_product_image']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-info text-white" title="View Image">
                                            <i class="bi bi-image"></i>
                                        </a>
                                    <?php else: ?>
                                        <button type="button" class="btn btn-sm btn-secondary" disabled title="No Image">
                                            <i class="bi bi-image"></i>
                                        </button>
                                    <?php endif; ?>
                                    <a href="<?= BASE_URL ?>productcontroller/delete/<?= htmlspecialchars($product['fld_product_num']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure to delete?');" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">No products found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once 'views/layout.php';
?>