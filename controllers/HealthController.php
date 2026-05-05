<?php
require_once __DIR__ . '/BaseController.php';

class HealthController extends BaseController {
    private $baseModel;
    private $userModel;
    private $healthModel;

	public function __construct() 
	{
        $this->checkLoginStatus();
		$this->baseModel = new BaseModel;
		$this->userModel = new UserModel;
		$this->healthModel = new HealthModel;

        $this->checkUserSession($this->userModel);
	}

    public function index() {
        $this->renderPage('Healthcare Providers', 'health');
    }

    public function processProviders() {
        header('Content-Type: application/json; charset=utf-8');

        try {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
            
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                http_response_code(405);
                echo json_encode(['success' => false, 'message' => 'Invalid request method']);
                return;
            }

            if (empty($_POST)) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'No form data received']);
                return;
            }

            $jsonData = [];
            foreach ($_POST as $key => $value) {
                $jsonData[$key] = trim($value);
            }

            if (isset($_FILES['profile_img_input']) && $_FILES['profile_img_input']['error'] === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo($_FILES['profile_img_input']['name'], PATHINFO_EXTENSION));
                $sanitizedName = preg_replace('/[^a-z0-9]/', '', strtolower($jsonData['name'] ?? ''));
                $safeId = preg_replace('/[^0-9a-z]/', '', $jsonData['id'] ?? uniqid());
                $safeFileName = "{$safeId}_{$sanitizedName}.{$ext}";

                $dir = $_SERVER['DOCUMENT_ROOT'] . '/app/media/img/profile/';
                if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
                    throw new Exception("Failed to create image directory");
                }

                $target = $dir . $safeFileName;
                if (!move_uploaded_file($_FILES['profile_img_input']['tmp_name'], $target)) {
                    throw new Exception("Image upload failed");
                }

                $jsonData['img_path'] = 'profile/' . $safeFileName;
            }

            if (!empty($jsonData['password'])) {
                $jsonData['password'] = password_hash($jsonData['password'], PASSWORD_DEFAULT);
            } else {
                $jsonData['password'] = '';;
            }

            $jsonString = json_encode($jsonData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            $result = $this->healthModel->upsertProviders($jsonString);

            if ($result) {
                http_response_code(200);
                echo json_encode(['success' => true, 'message' => 'Healthcare providers data saved successfully']);
            } else {
                http_response_code(500);
                echo json_encode(['success' => false, 'message' => 'Failed to save healthcare providers data']);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
        }
    }

    public function searchProviders($query, $limit, $offset) {
        $query = str_replace('_', ' ', $query);
        if($rows = $this->baseModel->searchTable('SearchProviders', $query, $limit, $offset)) {
             echo json_encode($rows);
             exit;
        }
    }

    public function deleteDataByID($table) {
        if (isset($_POST['id'])) {
            $id = $_POST['id'];
            $result = $this->baseModel->deleteDataById($table, $id);
        } else {
            error_log("Missing ID in POST data");
        }
    }
}