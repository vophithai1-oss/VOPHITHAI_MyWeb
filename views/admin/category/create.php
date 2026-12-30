
<div class="container-fluid">

    <div class="mb-4">
        <h2 class="fw-bold">Thêm danh mục</h2>
        <p class="text-muted">
            Nhập thông tin danh mục mới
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
                           placeholder="Nhập tên danh mục">
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Slug
                    </label>

                    <input type="text"
                           name="slug"
                           class="form-control"
                           placeholder="Ví dụ: laptop">
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Mô tả
                    </label>

                    <textarea name="description"
                              class="form-control"
                              rows="4"
                              placeholder="Nhập mô tả danh mục"></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Trạng thái
                    </label>

                    <select name="status" class="form-select">
                        <option value="1">Hoạt động</option>
                        <option value="0">Ẩn</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    Lưu danh mục
                </button>

                <a href="index.php?page=category"
                   class="btn btn-secondary">
                    Quay lại
                </a>

            </form>

        </div>
    </div>

</div>
