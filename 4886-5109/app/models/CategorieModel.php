<?php

class CategorieModel
{
    public static function liste(PDO $pdo): array
    {
        return $pdo->query(
            'SELECT id, nom, slug, description, image, position
             FROM categorie
             ORDER BY position ASC, id ASC'
        )->fetchAll();
    }
}
