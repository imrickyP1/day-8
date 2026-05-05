<?php
require_once __DIR__ . '/BaseController.php';

class PatientController extends BaseController {
    private $baseModel;
    private $userModel;
    private $patientModel;

	public function __construct() 
	{
        $this->checkLoginStatus();
		$this->baseModel = new BaseModel;
		$this->userModel = new UserModel;
		$this->patientModel = new PatientModel;

        $this->checkUserSession($this->userModel);
	}

    public function index() {
        $this->renderPage('Patients', 'patient');
    }

    public function processPatients() {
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
                $sanitizedName = preg_replace('/[^a-z0-9]/', '', strtolower($jsonData['full_name'] ?? ''));
                $safeId = preg_replace('/[^0-9a-z]/', '', $jsonData['patient_id'] ?? uniqid());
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

            $jsonString = json_encode($jsonData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            $result = $this->patientModel->upsertPatient($jsonString);

            if ($result) {
                http_response_code(200);
                echo json_encode(['success' => true, 'message' => 'Patient data saved successfully']);
            } else {
                http_response_code(500);
                echo json_encode(['success' => false, 'message' => 'Failed to save patient data']);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
        }
    }

    public function processMedicalHistory() {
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

            if (empty($jsonData['date_recorded'])) {
                $jsonData['date_recorded'] = date('Y-m-d H:i:s');
            }

            $jsonString = json_encode($jsonData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

            $result = $this->patientModel->upsertMedicalHistory($jsonString);

            if ($result) {
                http_response_code(200);
                echo json_encode(['success' => true, 'message' => 'Medical history saved successfully']);
            } else {
                http_response_code(500);
                echo json_encode(['success' => false, 'message' => 'Failed to save medical history']);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
        }
    }

    public function processConsultation() {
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

            if (!$this->userModel->findUserByID($jsonData['health_worker_id'])) {
                http_response_code(500);
                echo json_encode(['success' => false, 'message' => 'Health worker is not recognized']);
                return;
            }

            $jsonString = json_encode($jsonData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

            $result = $this->patientModel->upsertConsultation($jsonString);

            if ($result) {
                http_response_code(200);
                echo json_encode(['success' => true, 'message' => 'Consultation saved successfully']);
            } else {
                http_response_code(500);
                echo json_encode(['success' => false, 'message' => 'Failed to save consultation']);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
        }
    }

    public function processTreatment() {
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

            $jsonString = json_encode($jsonData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

            $result = $this->patientModel->upsertTreatment($jsonString);

            if ($result) {
                http_response_code(200);
                echo json_encode(['success' => true, 'message' => 'Treatment saved successfully']);
            } else {
                http_response_code(500);
                echo json_encode(['success' => false, 'message' => 'Failed to save treatment']);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
        }
    }

    public function processImmunization() {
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

            $jsonString = json_encode($jsonData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

            $result = $this->patientModel->upsertImmunization($jsonString);

            if ($result) {
                http_response_code(200);
                echo json_encode(['success' => true, 'message' => 'Immunization saved successfully']);
            } else {
                http_response_code(500);
                echo json_encode(['success' => false, 'message' => 'Failed to save immunization']);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
        }
    }

    public function processPrenatal() {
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

            $jsonString = json_encode($jsonData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

            $result = $this->patientModel->upsertPrenatal($jsonString);

            if ($result) {
                http_response_code(200);
                echo json_encode(['success' => true, 'message' => 'Prenatal record saved successfully']);
            } else {
                http_response_code(500);
                echo json_encode(['success' => false, 'message' => 'Failed to save prenatal record']);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
        }
    }

    public function searchMedicalHistories($patient_id, $query, $from_date, $to_date) {
        header('Content-Type: application/json; charset=utf-8');

        $query = str_replace('_', ' ', $query);
        $rows = $this->patientModel->searchMedicalHistories($patient_id, $query, $from_date, $to_date);

        if ($rows) {
            echo json_encode($rows);
        } else {
            echo json_encode([]);
        }
        exit;
    }

    public function searchConsultations($patient_id, $query, $from_date, $to_date) {
        header('Content-Type: application/json; charset=utf-8');

        $query = str_replace('_', ' ', $query);
        $rows = $this->patientModel->searchConsultations($patient_id, $query, $from_date, $to_date);

        if ($rows) {
            echo json_encode($rows);
        } else {
            echo json_encode([]);
        }
        exit;
    }

    public function searchImmunizations($patient_id, $query, $from_date, $to_date) {
        header('Content-Type: application/json; charset=utf-8');

        $query = str_replace('_', ' ', $query);
        $rows = $this->patientModel->searchImmunizations($patient_id, $query, $from_date, $to_date);

        if ($rows) {
            echo json_encode($rows);
        } else {
            echo json_encode([]);
        }
        exit;
    }

    public function searchPrenatals($patient_id, $query, $from_date, $to_date) {
        header('Content-Type: application/json; charset=utf-8');

        $query = str_replace('_', ' ', $query);
        $rows = $this->patientModel->searchPrenatals($patient_id, $query, $from_date, $to_date);

        if ($rows) {
            echo json_encode($rows);
        } else {
            echo json_encode([]);
        }
        exit;
    }

    public function getTreatmentsByConsultation($consultation_id) {
        header('Content-Type: application/json; charset=utf-8');
        $rows = $this->patientModel->getTreatmentsByConsultation($consultation_id);

        if ($rows) {
            echo json_encode($rows);
        } else {
            echo json_encode([]);
        }
        exit;
    }

    public function searchPatients($query, $limit, $offset) {
        $query = str_replace('_', ' ', $query);
        if($rows = $this->baseModel->searchTable('SearchPatients', $query, $limit, $offset)) {
             echo json_encode($rows);
             exit;
        }
    }

    public function deleteDataByID($table) {
        if (isset($_POST['patient_id'])) {
            $id = $_POST['patient_id'];
            $result = $this->baseModel->deleteDataById($table, $id);
        } else {
            error_log("Missing ID in POST data");
        }
    }
}