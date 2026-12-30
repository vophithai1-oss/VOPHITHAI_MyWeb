
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Quản lý người dùng</h2>
            <p class="text-muted mb-0">
                Danh sách tài khoản trong hệ thống
            </p>
        </div>

        <a href="index.php?page=user-create"
           class="btn btn-primary">
            + Thêm người dùng
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="row mb-3">
                <div class="col-md-4">
                    <input type="text"
                           class="form-control"
                           placeholder="Tìm kiếm người dùng...">
                </div>
            </div>

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>STT</th>
                            <th>Họ tên</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Số điện thoại</th>
                            <th>Vai trò</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (empty($users)): ?>

                            <tr>
                                <td colspan="8" class="text-center">
                                    Chưa có người dùng nào!
                                </td>
                            </tr>

                        <?php else: ?>

                            <?php foreach ($users as $index => $user): ?>

                                <tr>
                                    <td>
                                        <?= $index + 1 ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($user->fullname) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($user->username) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($user->email) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($user->phone ?? "") ?>
                                    </td>

                                    <td>
                                        <span class="badge bg-primary">
                                            <?= htmlspecialchars($user->role) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?php if ($user->status == 1): ?>

                                            <span class="badge bg-success">
                                                Hoạt động
                                            </span>

                                        <?php else: ?>

                                            <span class="badge bg-secondary">
                                                Khóa
                                            </span>

                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <a href="index.php?page=user-edit&id=<?= $user->id ?>"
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
