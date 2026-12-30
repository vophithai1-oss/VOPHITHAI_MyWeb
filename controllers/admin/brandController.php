
<?php

require_once __DIR__ . "/../../dao/BrandDAO.php";

class BrandController
{
    private BrandDAO $brandDAO;

    public function __construct()
    {
        $this->brandDAO = new BrandDAO();
    }

    // Hien thi danh sach thuong hieu
    public function index()
    {
        $brands = $this->brandDAO->getAll();

        $title = "Quản lý thương hiệu";

        ob_start();

        require __DIR__ . "/../../views/admin/brand/index.php";

        $content = ob_get_clean();

        require __DIR__ . "/../../views/admin/layouts/main.php";
    }
}
