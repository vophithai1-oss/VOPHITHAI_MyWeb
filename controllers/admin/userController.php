
<?php

require_once __DIR__ . "/../../dao/UserDAO.php";

class UserController
{
    private UserDAO $userDAO;

    public function __construct()
    {
        $this->userDAO = new UserDAO();
    }

    // Hien thi danh sach nguoi dung
    public function index()
    {
        $users = $this->userDAO->getAll();

        $title = "Quản lý người dùng";

        ob_start();

        require __DIR__ . "/../../views/admin/user/index.php";

        $content = ob_get_clean();

        require __DIR__ . "/../../views/admin/layouts/main.php";
    }
}
