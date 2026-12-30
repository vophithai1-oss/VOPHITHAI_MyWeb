
<?php

// Nap cac Controller
require_once __DIR__ . "/../controllers/admin/CategoryController.php";
require_once __DIR__ . "/../controllers/admin/BrandController.php";
require_once __DIR__ . "/../controllers/admin/ProductController.php";
require_once __DIR__ . "/../controllers/admin/UserController.php";

// Lay ten trang tu URL
$page = $_GET['page'] ?? 'dashboard';

// Dieu huong trang
switch ($page) {

    // Dashboard
    case 'dashboard':

        $title = "Tổng quan - MyWeb";

        ob_start();

        require __DIR__ . "/../views/admin/dashboard.php";

        $content = ob_get_clean();

        require __DIR__ . "/../views/admin/layouts/main.php";

        break;


    // Danh muc
    case 'category':

        $controller = new CategoryController();
        $controller->index();

        break;


    // Thuong hieu
    case 'brand':

        $controller = new BrandController();
        $controller->index();

        break;


    // San pham
    case 'product':

        $controller = new ProductController();
        $controller->index();

        break;


    // Nguoi dung
    case 'user':

        $controller = new UserController();
        $controller->index();

        break;


    // Trang khong ton tai
    default:

        http_response_code(404);

        echo "404 - Không tìm thấy trang!";

        break;
}
