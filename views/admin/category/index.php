
<div class="container-fluid">

    <!-- Tiêu đề -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold">Quản lý danh mục</h2>
            <p class="text-muted mb-0">
                Danh sách các danh mục sản phẩm
            </p>
        </div>

        <a href="index.php?page=category-create"
           class="btn btn-primary">
            + Thêm danh mục
        </a>

    </div>

    <!-- Bảng danh mục -->
    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <!-- Tìm kiếm -->
            <div class="row mb-3">
                <div class="col-md-4">
                    <input type="text"
                           class="form-control"
                           placeholder="Tìm kiếm danh mục...">
                </div>
            </div>

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th width="60">STT</th>
                            <th>Tên danh mục</th>
                            <th>Slug</th>
                            <th>Mô tả</th>
                            <th>Trạng thái</th>
                            <th width="150">Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (empty($categories)): ?>

                            <tr>
                                <td colspan="6" class="text-center">
                                    Chưa có danh mục nào!
                                </td>
                            </tr>

                        <?php else: ?>

                            <?php foreach ($categories as $index => $category): ?>

                                <tr>
                                    <td>
                                        <?= $index + 1 ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($category->name) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($category->slug ?? "") ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($category->description ?? "") ?>
                                    </td>

                                    <td>
                                        <?php if ($category->status == 1): ?>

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
                                        <a href="index.php?page=category-edit&id=<?= $category->id ?>"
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
