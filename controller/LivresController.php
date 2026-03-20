<?php
require_once __DIR__ . '/../model/Livres.php';

class LivresController {

    public function index() {
        $livres = Livres::getAll();
        require __DIR__ . '/../view/livres_view.php';
    }

    public function ajaxList() {
        $offset = isset($_GET['offset']) ? intval($_GET['offset']) : 0;
        if ($offset < 0) {
            $offset = 0;
        }

        $limit = 6;

        $items = Livres::getPaginated($limit, $offset);
        $count = count($items);

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'items' => $items,
            'hasMore' => ($count === $limit)
        ]);
        exit;
    }
    public function ajaxSearch() {
    header('Content-Type: application/json');

    $query = $_GET['q'] ?? '';

    if (empty($query)) {
        $livres = Livres::getAll();
    } else {
        $livres = Livres::search($query);
    }

    echo json_encode($livres);
    exit;
}
}