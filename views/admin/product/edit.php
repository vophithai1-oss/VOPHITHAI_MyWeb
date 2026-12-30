
<div class="container-fluid">

    <h2 class="fw-bold mb-4">Chỉnh sửa sản phẩm</h2>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form method="POST" enctype="multipart/form-data">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tên sản phẩm</label>
                        <input type="text"
                               name="name"
                               class="form-control"
                               placeholder="Nhập tên sản phẩm">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">SKU</label>
                        <input type="text"
                               name="sku"
                               class="form-control"
                               placeholder="Ví dụ: SP001">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Danh mục</label>
                        <select name="category_id" class="form-select">
                            <option value="">Chọn danh mục</option>
                            <option value="1">Laptop</option>
                            <option value="2">Bàn phím</option>
                            <option value="3">Chuột máy tính</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Thương hiệu</label>
                        <select name="brand_id" class="form-select">
                            <option value="">Chọn thương hiệu</option>
                            <option value="1">ASUS</option>
                            <option value="2">Logitech</option>
                            <option value="3">Samsung</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Giá bán</label>
                        <input type="number"
                               name="price"
                               class="form-control"
                               min="0"
                               placeholder="Nhập giá bán">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Giá khuyến mãi</label>
                        <input type="number"
                               name="sale_price"
                               class="form-control"
                               min="0"
                               placeholder="Nhập giá khuyến mãi">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Số lượng</label>
                        <input type="number"
                               name="quantity"
                               class="form-control"
                               min="0"
                               value="0">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Hình ảnh</label>
                        <input type="file"
                               name="image"
                               class="form-control"
                               accept="image/*">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Sản phẩm nổi bật</label>
                        <select name="is_featured" class="form-select">
                            <option value="0">Không</option>
                            <option value="1">Có</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Trạng thái</label>
                        <select name="status" class="form-select">
                            <option value="1">Hoạt động</option>
                            <option value="0">Ẩn</option>
                        </select>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Mô tả sản phẩm</label>
                        <textarea name="description"
                                  class="form-control"
                                  rows="5"
                                  placeholder="Nhập mô tả sản phẩm"></textarea>
                    </div>

                </div>

                <button type="update" class="btn btn-primary">
                    Lưu sản phẩm
                </button>

                <a href="index.php?page=product"
                   class="btn btn-secondary">
                    Quay lại
                </a>

            </form>

        </div>
    </div>

</div>
