
<div class="container-fluid">

    <h2 class="fw-bold mb-4">Chỉnh sửa thương hiệu</h2>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Tên thương hiệu</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           placeholder="Nhập tên thương hiệu">
                </div>

                <div class="mb-3">
                    <label class="form-label">Slug</label>
                    <input type="text"
                           name="slug"
                           class="form-control"
                           placeholder="Ví dụ: asus">
                </div>

                <div class="mb-3">
                    <label class="form-label">Mô tả</label>
                    <textarea name="description"
                              class="form-control"
                              rows="4"></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Trạng thái</label>
                    <select name="status" class="form-select">
                        <option value="1">Hoạt động</option>
                        <option value="0">Ẩn</option>
                    </select>
                </div>

                <button type="update" class="btn btn-primary">
                    Lưu thương hiệu
                </button>

                <a href="index.php?page=brand"
                   class="btn btn-secondary">
                    Quay lại
                </a>

            </form>

        </div>
    </div>

</div>
