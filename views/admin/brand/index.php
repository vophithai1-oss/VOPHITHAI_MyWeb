
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Quản lý thương hiệu</h2>
            <p class="text-muted mb-0">
                Danh sách thương hiệu sản phẩm
            </p>
        </div>

        <a href="index.php?page=brand-create"
           class="btn btn-primary">
            + Thêm thương hiệu
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="row mb-3">
                <div class="col-md-4">
                    <input type="text"
                           class="form-control"
                           placeholder="Tìm kiếm thương hiệu...">
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>STT</th>
                            <th>Tên thương hiệu</th>
                            <th>Slug</th>
                            <th>Mô tả</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (empty($brands)): ?>

                            <tr>
                                <td colspan="6" class="text-center">
                                    Chưa có thương hiệu nào!
                                </td>
                            </tr>

                        <?php else: ?>

                            <?php foreach ($brands as $index => $brand): ?>

                                <tr>
                                    <td>
                                        <?= $index + 1 ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($brand->name) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($brand->slug ?? "") ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($brand->description ?? "") ?>
                                    </td>

                                    <td>
                                        <?php if ($brand->status == 1): ?>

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
                                        <a href="index.php?page=brand-edit&id=<?= $brand->id ?>"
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
