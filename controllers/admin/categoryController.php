
<?php

require_once __DIR__ . "/../../dao/CategoryDAO.php";

class CategoryController
{
    private CategoryDAO $categoryDAO;

    // Khoi tao DAO
    public function __construct()
    {
        $this->categoryDAO = new CategoryDAO();
    }

    // Hien thi danh sach danh muc
    public function index()
    {
        // Lay danh sach danh muc tu Database
        $categories = $this->categoryDAO->getAll();

        // Nap View
        $title = "Quản lý danh mục";

        ob_start();

        require __DIR__ . "/../../views/admin/category/index.php";

        $content = ob_get_clean();

        // Hien thi Layout
        require __DIR__ . "/../../views/admin/layouts/main.php";
    }
}
