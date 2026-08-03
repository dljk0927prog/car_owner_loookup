<?php
session_start();
require_once __DIR__ . '/config/i18n.php';

// 检查登录状态
$isLoggedIn = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'];

// 路由处理
$page = $_GET['page'] ?? ($isLoggedIn ? 'scan' : 'login');
$action = $_GET['action'] ?? 'index';

// 如果未登录且不是公开页面，重定向到登录页
if (!$isLoggedIn && !in_array($page, ['login', 'owner', 'manual'])) {
    header('Location: index.php?page=login');
    exit;
}

switch ($page) {
    case 'login':
        require_once 'controllers/AuthController.php';
        $controller = new AuthController();
        if ($action === 'index' || $action === 'show') {
            $controller->showLogin();
        } elseif ($action === 'login') {
            $controller->login();
        } elseif ($action === 'logout') {
            $controller->logout();
        }
        break;

    case 'manual':
        require_once 'controllers/ManualController.php';
        $controller = new ManualController();
        $controller->index();
        break;
        
    case 'dashboard':
        require_once 'controllers/DashboardController.php';
        $controller = new DashboardController();
        if ($action === 'index') {
            $controller->index();
        } elseif ($action === 'update') {
            $controller->update();
        } elseif ($action === 'delete') {
            $controller->delete();
        } elseif ($action === 'remove_face') {
            $controller->removeFace();
        }
        break;
        
    case 'scan':
    case 'perfect_scan':
    case 'optimal_scan':
    case 'real_text_scan':
        require_once 'controllers/RealTextScanController.php';
        $controller = new RealTextScanController();
        if ($action === 'index') {
            $controller->showScanPage();
        } elseif ($action === 'recognize') {
            $controller->handleScan();
        }
        break;
        
    case 'owner':
        require_once 'controllers/CarOwnerController.php';
        $controller = new CarOwnerController();
        if ($action === 'login') {
            $controller->ownerLogin();
        } elseif ($action === 'search') {
            $controller->ownerSearch();
        } elseif ($action === 'logout') {
            $controller->ownerLogout();
        }
        break;
        
    case 'face_input':
        require_once 'controllers/FaceInputController.php';
        $controller = new FaceInputController();
        if ($action === 'index') {
            $controller->index();
        } elseif ($action === 'save') {
            $controller->save();
        }
        break;
        
    case 'carowner_input':
        require_once 'controllers/CarOwnerInputController.php';
        $controller = new CarOwnerInputController();
        if ($action === 'index') {
            $controller->index();
        } elseif ($action === 'save') {
            $controller->save();
        }
        break;
        
    default:
        header('Location: index.php?page=scan');
        break;
}
?>