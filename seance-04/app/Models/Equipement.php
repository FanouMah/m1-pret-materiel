<?php
namespace App\Models;

use App\Core\Database;

class Equipement
{
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public static function tous(string $recherche = ''): array
    {
        if ($recherche === '') {
            $stmt = Database::connexion()->query('SELECT * FROM equipements ORDER BY reference');
        } else {
            $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE designation like ? ORDER BY reference');
            $stmt->execute(["%$recherche%"]);
        }
        return $stmt->fetchAll();
    }

    public static function disponibles(): array
    {
        $stmt = Database::connexion()->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference");
        return $stmt->fetchAll();
    }

    public static function estDisponible(int $id): bool
    {
        $stmt = Database::connexion()->prepare('SELECT etat FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $etat = $stmt->fetchColumn();
        return $etat === 'Disponible';
    }

    public static function decompte(): array
    {
        $stmt = Database::connexion()->query('SELECT etat, COUNT(*) as nombre FROM equipements GROUP BY etat');
        return $stmt->fetchAll();
    }

}
