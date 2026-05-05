<?php
require_once __DIR__ . '/BaseController.php';

class SettingsController extends BaseController {
    private $baseModel;
    private $userModel;

	public function __construct() 
	{
        $this->checkLoginStatus();
		$this->baseModel = new BaseModel;
		$this->userModel = new UserModel;

        $this->checkUserSession($this->userModel);
	}

    public function index() {
        $this->renderPage('Settings', 'settings');
    }

    public function processBackupDB() {
        header('Content-Type: application/json; charset=utf-8');

        try {
            $timestamp = date('Ymd_His');
            $backupDir = $_SERVER['DOCUMENT_ROOT'] . '/app/backup_db';
            $mysqldumpPath = $_SERVER['DOCUMENT_ROOT'] . '/app/bin/mysqldump.exe';
            $backupFile = $backupDir . "\\healthdb_backup_{$timestamp}.sql";

            if (!is_dir($backupDir)) {
                mkdir($backupDir, 0755, true);
            }

            if (!file_exists($mysqldumpPath)) {
                http_response_code(500);
                echo json_encode(['success' => false, 'message' => 'mysqldump executable not found']);
                return;
            }

            $dbHost = "localhost";
            $dbUser = "root";
            $dbPass = "rootmaster123!!!";
            $dbName = "healthdb";

            $command = sprintf(
                'cmd /c ""%s" --user=%s --password=%s --host=%s --routines --single-transaction --skip-lock-tables %s > "%s""',
                $mysqldumpPath,
                $dbUser,
                $dbPass,
                $dbHost,
                $dbName,
                $backupFile
            );

            exec($command . ' 2>&1', $output, $result);

            if ($result !== 0 || !file_exists($backupFile)) {
                file_put_contents($backupDir . '/backup_error_log.txt', implode("\n", $output));
                http_response_code(500);
                echo json_encode(['success' => false, 'message' => 'Backup failed. See backup_error_log.txt for details']);
                return;
            }

            http_response_code(200);
            echo json_encode([
                'success' => true,
                'message' => 'Backup created successfully',
                'file' => basename($backupFile),
                'path' => str_replace($_SERVER['DOCUMENT_ROOT'], '', $backupFile)
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
        }
    }

    public function processRestoreDB() {
        header('Content-Type: application/json; charset=utf-8');

        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                http_response_code(405);
                echo json_encode(['success' => false, 'message' => 'Invalid request method']);
                return;
            }

            if (!isset($_FILES['restore_file']) || $_FILES['restore_file']['error'] !== UPLOAD_ERR_OK) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'No valid SQL file uploaded']);
                return;
            }

            $fileTmp = $_FILES['restore_file']['tmp_name'];
            $fileName = basename($_FILES['restore_file']['name']);
            $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

            if ($extension !== 'sql') {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Invalid file type. Only .sql files are accepted']);
                return;
            }

            $mysqlPath = $_SERVER['DOCUMENT_ROOT'] . '/app/bin/mysql.exe';
            if (!file_exists($mysqlPath)) {
                http_response_code(500);
                echo json_encode(['success' => false, 'message' => 'mysql executable not found']);
                return;
            }

            $dbHost = "localhost";
            $dbUser = "root";
            $dbPass = "rootmaster123!!!";
            $dbName = "healthdb";

            $command = sprintf(
                'cmd /c ""%s" --user=%s --password=%s --host=%s %s < "%s""',
                $mysqlPath,
                $dbUser,
                $dbPass,
                $dbHost,
                $dbName,
                $fileTmp
            );

            exec($command . ' 2>&1', $output, $result);

            if ($result !== 0) {
                file_put_contents($_SERVER['DOCUMENT_ROOT'] . '/app/backup_db/restore_error_log.txt', implode("\n", $output));
                http_response_code(500);
                echo json_encode(['success' => false, 'message' => 'Database restore failed']);
                return;
            }

            http_response_code(200);
            echo json_encode(['success' => true, 'message' => 'Database restored successfully']);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
        }
    }
}