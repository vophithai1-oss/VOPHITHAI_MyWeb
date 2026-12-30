
<div class="container-fluid">

    <!-- Tiêu đề -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Dashboard</h2>
            <p class="text-muted mb-0">
                Tổng quan hệ thống TechStore
            </p>
        </div>

        <span class="badge bg-primary fs-6">
            Admin
        </span>
    </div>

    <!-- Thông báo -->
    <div class="alert alert-primary">
        Chào mừng bạn đến với hệ thống quản trị TechStore!
    </div>

    <!-- Các thẻ thống kê -->
    <div class="row g-4 mb-4">

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-2">Danh mục</p>
                    <h2 class="fw-bold text-primary">5</h2>
                    <small class="text-muted">
                        Tổng số danh mục
                    </small>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-2">Thương hiệu</p>
                    <h2 class="fw-bold text-success">5</h2>
                    <small class="text-muted">
                        Tổng số thương hiệu
                    </small>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-2">Sản phẩm</p>
                    <h2 class="fw-bold text-warning">20</h2>
                    <small class="text-muted">
                        Tổng số sản phẩm
                    </small>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-2">Người dùng</p>
                    <h2 class="fw-bold text-danger">3</h2>
                    <small class="text-muted">
                        Tổng số tài khoản
                    </small>
                </div>
            </div>
        </div>

    </div>

    <!-- Chức năng quản lý nhanh -->
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">
                Quản lý nhanh
            </h5>
        </div>

        <div class="card-body">
            <div class="row g-3">

                <div class="col-md-3">
                    <a href="index.php?page=category"
                       class="btn btn-outline-primary w-100 py-3">
                        Quản lý danh mục
                    </a>
                </div>

                <div class="col-md-3">
                    <a href="index.php?page=brand"
                       class="btn btn-outline-success w-100 py-3">
                        Quản lý thương hiệu
                    </a>
                </div>

                <div class="col-md-3">
                    <a href="index.php?page=product"
                       class="btn btn-outline-warning w-100 py-3">
                        Quản lý sản phẩm
                    </a>
                </div>

                <div class="col-md-3">
                    <a href="index.php?page=user"
                       class="btn btn-outline-danger w-100 py-3">
                        Quản lý người dùng
                    </a>
                </div>

            </div>
        </div>

    </div>

    <!-- Hoạt động gần đây -->
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">
                Hoạt động gần đây
            </h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>STT</th>
                            <th>Hoạt động</th>
                            <th>Mô tả</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Khởi tạo hệ thống</td>
                            <td>Tạo cơ sở dữ liệu TechStore</td>
                            <td>
                                <span class="badge bg-success">
                                    Hoàn thành
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <td>2</td>
                            <td>Quản lý danh mục</td>
                            <td>Chuẩn bị chức năng danh mục</td>
                            <td>
                                <span class="badge bg-warning text-dark">
                                    Đang phát triển
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <td>3</td>
                            <td>Quản lý sản phẩm</td>
                            <td>Chuẩn bị chức năng sản phẩm</td>
                            <td>
                                <span class="badge bg-warning text-dark">
                                    Đang phát triển
                                </span>
                            </td>
                        </tr>
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>
