<?php
require_once 'model/mooc.php';

class FavorisController {
    public function index() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $pdo = Database::getConnection();

        if (empty($_SESSION['user_id'])) {
            header('Location: index.php?page=connexion');
            exit;
        }

        $user_id = $_SESSION['user_id'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'supprimer_favori') {
            $mooc_id = (int)$_POST['mooc_id'];
            Mooc::removeFavori($user_id, $mooc_id);
            $message = "Favori retiré !";
        }

        $favoris = Mooc::getFavoris($user_id);

        include 'view/mes_favoris.php';
    }
}
?>
