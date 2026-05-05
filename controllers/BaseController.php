<?php

class BaseController {

    public function __construct() {
    }

    function checkLoginStatus(): void {
        if (!isset($_SESSION['user_id'])) {
            $this->flash('You need to login to do that', 'danger');
            $this->redirect('/login');
            exit;
        }
    }

    function checkUserSession($userModel) {
        if (!isset($_SESSION['user_id'], $_SESSION['session_token'])) {

            $this->flash('You need to login to do that', 'danger');
            $this->redirect('/login');
            exit;
        }

        $userId = $_SESSION['user_id'];
        $sessionToken = $_SESSION['session_token'];

        $row = $userModel->fetchUserSessionToken($userId);
        
        if (!$row || $row->session_token !== $sessionToken) {
            session_unset();
            session_destroy();

            $this->flash('Force logout. Someone has login this account in another device.', 'danger');
            $this->redirect('/login#force_logout_someone_has_login_this_account_in_another_device');
            exit;
        }
    }

    function checkPage() {
        if(isset($_SESSION['user_id'])) {
            $this->redirect('/dashboard');
        }
    }

    protected function jsonResponse($data, $statusCode = 200)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    function renderPage(string $title = '', string $page = '', string $suffix = '') {
        $finalPage = $page . $suffix;
        $pageTitle = $title;

        $data = [
            'title' => ucwords(trim($pageTitle)),
            'specificTypeJS' => "/app/js/{$page}.js",
        ];

        $this->loadView(ucfirst($finalPage) . 'View', $data);
    }
    
    function toDateTime($date, $time) {
        if (!$date || !$time) return null;
        return "$date " . str_pad($time, 8, ":00");
    }

    function loadView($viewName, $data = []) {
        if ($this->hasNonEmptyValues($data)) {
            extract($data);
        }

        $titleLabel = strtolower($title); 
        $flashMessage = $this->loadModals(['FlashMessageModal'], $titleLabel);
        $confirmModals = $this->loadModals(['ConfirmationModal'], $titleLabel);
        $loadingModals = $this->loadModals(['LoadingModal'], $titleLabel);
        $localLoadingModal = $this->loadModals(['LoadingModal2'], $titleLabel);

        $superRoles = $this->superRoles();
        $highRoles = $this->highRoles();
        $middleRoles = $this->middleRoles();

        $_SESSION['highRoles'] = $this->highRoles();

        $currentPage = $_SERVER['REQUEST_URI'];

        if($title !== 'Login') {
            ob_start();
            require_once __DIR__ . '/../views/nav/Navbar.php';
            $navbar = ob_get_clean();

            ob_start();
            require_once __DIR__ . '/../views/nav/HeaderMobile.php';
            $header = ob_get_clean();
        }

        if($title === 'Patients') {
            $modals = $this->loadModals(['PatientModal', 'MedicalHistoryListModal', 'MedicalHistoryModal', 
                        'ConsultationListModal', 'ConsultationModal', 'TreatmentModal', 'ImmunizationListModal', 
                        'ImmunizationModal', 'PrenatalListModal', 'PrenatalModal'], $titleLabel);
        }

        if($title === 'Healthcare Providers') {
            $modals = $this->loadModals(['ProviderModal'], $titleLabel);
        }

        if($title === 'Settings') {
        }

        ob_start();
        require_once __DIR__ . '/../views/' . $viewName . '.php';
        $content = ob_get_clean();
        
        require_once __DIR__ . '/../views/MainLayout.php';
    }

    function loadModals($modals = [], $titleLabel) {
        $modalContent = '';
        foreach ($modals as $modal) {
            ob_start();
            require_once __DIR__ . '/../views/modal/' . $modal . '.php';
            $modalContent .= ob_get_clean();
        }
        return $modalContent;
    }

    function superRoles() {
        return ['superadmin'];
    }

    function highRoles() {
        return ['admin'];
    }

    function middleRoles() {
        return ['moderator'];
    }

    function getCurrentDate($format = 'Y-m-d H:i:s') {
        $currentDateTime = new DateTime();
        return $currentDateTime->format($format);
    }

    function getCurrentDateNoTime($format = 'Y-m-d') {
        $currentDateTime = new DateTime();
        return $currentDateTime->format($format);
    }

    function isValidUsername($username) {
        $pattern = '/^[a-zA-Z0-9]+$/';
        return preg_match($pattern, $username) ? true : false;
    }

    function flash($message, $bgColor) {
        $danger = '#ff0060';
        $success = '#1b9c85';
        $warning = '#f7d060';

        $_SESSION['flash_message'] = $message;
        $_SESSION['flash_bg_color'] = ($bgColor === 'danger') ? $danger : (($bgColor === 'warning') ? $warning : $success);
    }

    function hasNonEmptyValues($data) {
        foreach ($data as $value) {
            if ($value !== null) {
                return true;
            }
        }
        return false;
    }

    function redirect($location) {
		header("location: ".$location);
		exit();
	}
    
    function escapedData($data) {
        return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    }

    function removeUnderscore($string) {
        return str_replace('_', '', $string);
    }

}