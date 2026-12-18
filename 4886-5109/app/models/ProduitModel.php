<?php

class ProduitModel
{
    public static function liste(PDO $pdo, ?string $categorieSlug = null): array
    {
        if ($categorieSlug === null || $categorieSlug === '') {
            return $pdo->query(
                'SELECT p.*, c.nom AS categorie_nom, c.slug AS categorie_slug
                 FROM produit p
                 JOIN categorie c ON c.id = p.categorie_id
                 ORDER BY p.position ASC, p.id ASC'
            )->fetchAll();
        }

        $statement = $pdo->prepare(
            'SELECT p.*, c.nom AS categorie_nom, c.slug AS categorie_slug
             FROM produit p
             JOIN categorie c ON c.id = p.categorie_id
             WHERE c.slug = ?
             ORDER BY p.position ASC, p.id ASC'
        );
        $statement->execute([$categorieSlug]);
        return $statement->fetchAll();
    }

    public static function nouveautes(PDO $pdo, int $limit = 6): array
    {
        $statement = $pdo->prepare(
            'SELECT p.*, c.nom AS categorie_nom, c.slug AS categorie_slug
             FROM produit p
             JOIN categorie c ON c.id = p.categorie_id
             WHERE p.nouveaute = 1
             ORDER BY p.position ASC, p.id ASC
             LIMIT ?'
        );
        $statement->bindValue(1, $limit, PDO::PARAM_INT);
        $statement->execute();
        return $statement->fetchAll();
    }

    public static function parSlug(PDO $pdo, string $slug): ?array
    {
        $statement = $pdo->prepare(
            'SELECT p.*, c.nom AS categorie_nom, c.slug AS categorie_slug
             FROM produit p
             JOIN categorie c ON c.id = p.categorie_id
             WHERE p.slug = ?'
        );
        $statement->execute([$slug]);
        $produit = $statement->fetch();
        return $produit ?: null;
    }

    public static function similaires(PDO $pdo, int $categorieId, string $slug, int $limit = 3): array
    {
        $statement = $pdo->prepare(
            'SELECT p.*, c.nom AS categorie_nom, c.slug AS categorie_slug
             FROM produit p
             JOIN categorie c ON c.id = p.categorie_id
             WHERE p.categorie_id = ? AND p.slug <> ?
             ORDER BY p.position ASC, p.id ASC
             LIMIT ?'
        );
        $statement->bindValue(1, $categorieId, PDO::PARAM_INT);
        $statement->bindValue(2, $slug, PDO::PARAM_STR);
        $statement->bindValue(3, $limit, PDO::PARAM_INT);
        $statement->execute();
        return $statement->fetchAll();
    }
}
