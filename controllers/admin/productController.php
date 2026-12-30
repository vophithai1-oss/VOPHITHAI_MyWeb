
<?php

require_once __DIR__ . "/../../dao/ProductDAO.php";

class ProductController
{
    private ProductDAO $productDAO;

    public function __construct()
    {
        $this->productDAO = new ProductDAO();
    }

    // Hien thi danh sach san pham
    public function index()
    {
        $products = $this->productDAO->getAll();

        $title = "Quản lý sản phẩm";

        ob_start();

        require __DIR__ . "/../../views/admin/product/index.php";

        $content = ob_get_clean();

        require __DIR__ . "/../../views/admin/layouts/main.php";
    }
}
