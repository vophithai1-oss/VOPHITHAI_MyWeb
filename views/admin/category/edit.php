
<div class="container-fluid">

    <div class="mb-4">
        <h2 class="fw-bold">Chỉnh sửa danh mục</h2>
        <p class="text-muted">
            Cập nhật thông tin danh mục
        </p>
    </div>

    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">
                        Tên danh mục
                    </label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           value="Laptop">
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Slug
                    </label>

                    <input type="text"
                           name="slug"
                           class="form-control"
                           value="laptop">
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Mô tả
                    </label>

                    <textarea name="description"
                              class="form-control"
                              rows="4">Máy tính xách tay</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Trạng thái
                    </label>

                    <select name="status" class="form-select">
                        <option value="1" selected>
                            Hoạt động
                        </option>

                        <option value="0">
                            Ẩn
                        </option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    Cập nhật
                </button>

                <a href="index.php?page=category"
                   class="btn btn-secondary">
                    Quay lại
                </a>

            </form>

        </div>
    </div>

</div>
