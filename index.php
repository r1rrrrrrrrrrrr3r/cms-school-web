<?php
session_start();

require_once 'app/config/database.php';
require_once 'app/controllers/WebController.php';
require_once 'app/controllers/AdminController.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

$web = new WebController();
$admin = new AdminController();

if ($page == 'admin') {
    if (method_exists($admin, $action)) {
        $admin->$action();
    } else {
        $admin->index();
    }
} else {
    if (method_exists($web, $page)) {
        $web->$page();
    } else {
        $web->index();
    }
}
?>