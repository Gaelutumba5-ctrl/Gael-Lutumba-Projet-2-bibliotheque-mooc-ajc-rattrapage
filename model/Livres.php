<?php
require_once __DIR__ . '/../config.php';

class Livres {

    public static function getAll() {
        $pdo = Database::getConnection();

        $sql = "SELECT id, titre, image, description, date_ajout, lien
                FROM livres
                ORDER BY id DESC";
        $stmt = $pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getPaginated(int $limit, int $offset) {
        $pdo = Database::getConnection();

        $sql = "SELECT id, titre, image, lien
                FROM livres
                ORDER BY id DESC
                LIMIT :limit OFFSET :offset";

        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($rows as &$r) {
            $r['id'] = (int)$r['id'];
        }

        return $rows;
    }
    public static function search($query) {
    $pdo = Database::getConnection();

    $sql = "SELECT id, titre, image, description, date_ajout, lien 
            FROM livres 
            WHERE titre LIKE :query
            ORDER BY date_ajout DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':query' => '%' . $query . '%'
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
}