<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class Item extends Model
{
    protected string $table = 'items';

    public function allByUser(int $userId): array
    {
        $pdo  = Database::getRead();
        $stmt = $pdo->prepare('SELECT * FROM items WHERE user_id = ? ORDER BY id DESC');
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function findOwned(int $id, int $userId): ?array
    {
        $pdo  = Database::getRead();
        $stmt = $pdo->prepare('SELECT * FROM items WHERE id = ? AND user_id = ?');
        $stmt->execute([$id, $userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
