<?php
/**
 * StreamDesk – Content Aggregator
 *
 * Open source project under MIT License.
 * Author: Marcin Filipiak
 *
 * Description: A universal content aggregator that displays images, videos, YouTube videos,
 * and embedded pages in a responsive card grid layout.
 */

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../model/DataModel.php';
require_once __DIR__ . '/../model/MetarModel.php';
require_once __DIR__ . '/../plugins/PluginManager.php';

class DashboardController {
    private DataModel $model;
    private PluginManager $pluginManager;

    public function __construct() {
        $this->model = new DataModel(__DIR__ . '/../data.json');
        $this->pluginManager = new PluginManager(__DIR__ . '/../plugins');
    }

    public function handleRequest(): void {
        $op = $_GET['op'] ?? 'index';

        switch ($op) {
            case 'viewimage':
                $this->viewImage();
                break;

            case 'metar':
                $this->metar();
                break;

            case 'index':
            default:
                $this->index();
                break;
        }
    }

    public function index(): void {
        $links = $this->model->getLinks();
        $media = $this->model->getMedia();
        $pluginManager = $this->pluginManager;

        include __DIR__ . '/../view/dashboard.php';
    }

    public function viewImage(): void {
        $img = isset($_GET['img']) && is_string($_GET['img']) ? trim($_GET['img']) : '';
        $imageUrl = safe_url($img);

        if ($imageUrl === '') {
            header('Location: index.php?op=index');
            exit;
        }

        include __DIR__ . '/../view/image.php';
    }

    /**
     * Plain-text endpoint used by the dashboard to refresh METAR tiles.
     */
    private function metar(): void {
        header('Content-Type: text/plain; charset=UTF-8');
        header('Cache-Control: no-store');

        $code = isset($_GET['code']) && is_string($_GET['code']) ? $_GET['code'] : '';
        echo MetarModel::fetch($code);
    }
}
