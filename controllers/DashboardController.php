<?php
require_once __DIR__ . '/BaseController.php';

class DashboardController extends BaseController {
    private $userModel;
    private $dashboardModel;

	public function __construct() 
	{
        $this->checkLoginStatus();
		$this->userModel = new UserModel;
		$this->dashboardModel = new DashboardModel;

        $this->checkUserSession($this->userModel);
	}

    public function index() {
        $this->renderPage('Dashboard', 'dashboard');
    }

    public function getDashboardMetrics() {
        header('Content-Type: application/json; charset=utf-8');

        try {
            $rows = $this->dashboardModel->getDashboardMetrics();

            if ($rows && is_array($rows)) {
                echo json_encode($rows, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            } else {
                echo json_encode([
                    "success" => false,
                    "error"   => "No data available",
                    "data"    => []
                ]);
            }
        } catch (Throwable $e) {
            echo json_encode([
                "success" => false,
                "error"   => $e->getMessage()
            ]);
        }
        exit;
    }
}