
<div class="container-fluid">

    <h2 class="fw-bold mb-4">Thêm người dùng</h2>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form method="POST">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Họ và tên</label>
                        <input type="text"
                               name="fullname"
                               class="form-control"
                               placeholder="Nhập họ tên">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tên đăng nhập</label>
                        <input type="text"
                               name="username"
                               class="form-control"
                               placeholder="Nhập username">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email"
                               name="email"
                               class="form-control"
                               placeholder="Nhập email">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Mật khẩu</label>
                        <input type="password"
                               name="password"
                               class="form-control"
                               placeholder="Nhập mật khẩu">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Số điện thoại</label>
                        <input type="text"
                               name="phone"
                               class="form-control"
                               placeholder="Nhập số điện thoại">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Vai trò</label>
                        <select name="role" class="form-select">
                            <option value="customer">Customer</option>
                            <option value="staff">Staff</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Địa chỉ</label>
                        <textarea name="address"
                                  class="form-control"
                                  rows="3"></textarea>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Trạng thái</label>
                        <select name="status" class="form-select">
                            <option value="1">Hoạt động</option>
                            <option value="0">Khóa</option>
                        </select>
                    </div>

                </div>

                <button type="submit" class="btn btn-primary">
                    Lưu người dùng
                </button>

                <a href="index.php?page=user"
                   class="btn btn-secondary">
                    Quay lại
                </a>

            </form>

        </div>
    </div>

</div>
