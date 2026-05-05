<?php
require_once __DIR__ . '/BaseController.php';

class LoginController extends BaseController {
    private $userModel;

	public function __construct() 
	{
		$this->userModel = new UserModel;
	}

    public function index() {
        $this->checkPage();
        $this->renderPage('Login', 'login');
    }


    public function login() {
        session_regenerate_id(true);

		$_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

        $data = [
			'username_login' => trim($_POST['username_login']),
			'password_login' => trim($_POST['password_login']),
        ];
        extract($data);

        if(!$this->isValidUsername($username_login)) {
            $this->flash('Username is invalid. Please use letters and numbers only, with no spaces or symbols', 'danger');
            $this->redirect('/login');
        }

        if ($loggedInUser = $this->validateCredentials($username_login, $password_login)) {
            $this->createUserSession($loggedInUser);

            $currentPage = match ($_SESSION['role'] ?? null) {
                default   => '/dashboard',
            };

            $this->redirect($currentPage);
        } else {
            $this->flash('Your username or password is invalid', 'danger');
            $this->redirect('/login');
        }        
    }

    private function validateCredentials($username, $password) {
        $userRow = $this->userModel->findUserByUsername($username);
        if ($userRow && password_verify($password, $userRow->password)) {
            return $userRow;
        }

        return false;
    }

    private function createUserSession($loggedInUser)
	{
        $token = bin2hex(random_bytes(32));
        $_SESSION['session_token'] = $token;

        $this->userModel->updateUserSessionToken($loggedInUser->id, $token);

        $_SESSION['user_id'] = $loggedInUser->id;
        $_SESSION['user_name'] = $loggedInUser->username;
        $_SESSION['img_path'] = $loggedInUser->img_path;
        $_SESSION['name'] = $loggedInUser->name;
        $_SESSION['role'] = $loggedInUser->role;
		
	}

    public function logout() {
        unset($_SESSION['user_id']);
        unset($_SESSION['user_name']);
        unset($_SESSION['img_path']);
		unset($_SESSION['name']);
		unset($_SESSION['role']);
        session_unset();
		session_destroy();

        $this->redirect('/login?successful_logout');
    }
}