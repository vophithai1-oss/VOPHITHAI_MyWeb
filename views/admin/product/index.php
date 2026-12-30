
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Quản lý sản phẩm</h2>
            <p class="text-muted mb-0">
                Danh sách sản phẩm trong TechStore
            </p>
        </div>

        <a href="index.php?page=product-create"
           class="btn btn-primary">
            + Thêm sản phẩm
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="row g-2 mb-3">

                <div class="col-md-4">
                    <input type="text"
                           class="form-control"
                           placeholder="Tìm kiếm sản phẩm...">
                </div>

                <div class="col-md-3">
                    <select class="form-select">
                        <option value="">Tất cả danh mục</option>
                        <option>Laptop</option>
                        <option>Bàn phím</option>
                        <option>Chuột máy tính</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <select class="form-select">
                        <option value="">Tất cả trạng thái</option>
                        <option>Hoạt động</option>
                        <option>Ẩn</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <button class="btn btn-secondary w-100">
                        Tìm kiếm
                    </button>
                </div>

            </div>

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>STT</th>
                            <th>SKU</th>
                            <th>Tên sản phẩm</th>
                            <th>Danh mục</th>
                            <th>Thương hiệu</th>
                            <th>Giá</th>
                            <th>Số lượng</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (empty($products)): ?>

                            <tr>
                                <td colspan="9" class="text-center">
                                    Chưa có sản phẩm nào!
                                </td>
                            </tr>

                        <?php else: ?>

                            <?php foreach ($products as $index => $product): ?>

                                <tr>
                                    <td>
                                        <?= $index + 1 ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($product->sku ?? "") ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($product->name) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($product->categoryId) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($product->brandId ?? "") ?>
                                    </td>

                                    <td>
                                        <?= number_format((float) $product->price, 0, ',', '.') ?>đ
                                    </td>

                                    <td>
                                        <?= $product->quantity ?>
                                    </td>

                                    <td>
                                        <?php if ($product->status == 1): ?>

                                            <span class="badge bg-success">
                                                Hoạt động
                                            </span>

                                        <?php else: ?>

                                            <span class="badge bg-secondary">
                                                Ẩn
                                            </span>

                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <a href="index.php?page=product-edit&id=<?= $product->id ?>"
                                        class="btn btn-warning btn-sm">
                                            Sửa
                                        </a>

                                        <button class="btn btn-danger btn-sm">
                                            Xóa
                                        </button>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>
