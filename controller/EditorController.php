<?php
/**
 * StreamDesk – JSON Editor Controller
 */

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../model/EditorModel.php';
require_once __DIR__ . '/../plugins/PluginManager.php';

class EditorController {
    private EditorModel $model;
    private PluginManager $pluginManager;

    public function __construct() {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $this->model = new EditorModel(__DIR__ . '/../data.json');
        $this->pluginManager = new PluginManager(__DIR__ . '/../plugins');
    }

    public function handleRequest(): void {
        $action = $_GET['action'] ?? 'index';

        switch ($action) {
            case 'save':
                $this->save();
                break;

            case 'logout':
                $this->logout();
                break;

            default:
                $this->index();
                break;
        }
    }

    private function isLoggedIn(): bool {
        return isset($_SESSION['logged']) && $_SESSION['logged'] === true;
    }

    private function render(string $jsonContent, string $error = '', bool $logged = false): void {
        $plugins = $this->pluginManager->getAll();
        include __DIR__ . '/../view/editor.php';
    }

    private function index(): void {
        $logged = $this->isLoggedIn();
        $error = '';

        if (!$logged && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $password = $_POST['password'] ?? '';

            if (is_string($password) && hash_equals(EDITOR_PASSWORD, $password)) {
                session_regenerate_id(true);
                $_SESSION['logged'] = true;
                $logged = true;
            } else {
                $error = 'Nieprawidłowe hasło.';
            }
        }

        $jsonContent = $logged ? $this->model->loadJson() : '';
        $this->render($jsonContent, $error, $logged);
    }

    private function save(): void {
        if (!$this->isLoggedIn()) {
            header('Location: index.php?op=editor');
            exit;
        }

        $json = isset($_POST['json']) && is_string($_POST['json']) ? $_POST['json'] : '';
        $decoded = json_decode($json, true);
        $error = '';

        if ($decoded === null && json_last_error() !== JSON_ERROR_NONE) {
            $error = 'Nieprawidłowy format JSON. Sprawdź składnię i spróbuj ponownie.';
        } elseif (!is_array($decoded)) {
            $error = 'JSON musi zawierać obiekt z kluczem "media".';
        } elseif (!isset($decoded['media']) || !is_array($decoded['media'])) {
            $error = 'JSON musi zawierać klucz "media" z tablicą kategorii.';
        } elseif (!$this->model->saveJson($json)) {
            $error = 'Błąd zapisu do pliku data.json. Sprawdź uprawnienia.';
        } else {
            header('Location: index.php?op=index');
            exit;
        }

        $this->render($json, $error, true);
    }

    private function logout(): void {
        unset($_SESSION['logged']);
        header('Location: index.php');
        exit;
    }
}
