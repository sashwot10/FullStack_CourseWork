<?php
require_once __DIR__ . "/../../config/db.php";

class Movie {

    public static function getAll($filters = []) {
        global $pdo;

        $sql = "SELECT * FROM movies WHERE 1=1";
        $params = [];

        if (!empty($filters['year'])) {
            $sql .= " AND year = :year";
            $params['year'] = $filters['year'];
        }

        if (!empty($filters['rating'])) {
            $sql .= " AND rating >= :rating";
            $params['rating'] = $filters['rating'];
        }

        if (!empty($filters['genre'])) {
            $sql .= " AND genre LIKE :genre";
            $params['genre'] = "%" . $filters['genre'] . "%";
        }

        if (!empty($filters['title'])) {
            $sql .= " AND title LIKE :title";
            $params['title'] = "%" . $filters['title'] . "%";
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public static function find($id) {
        global $pdo;

        $stmt = $pdo->prepare("SELECT * FROM movies WHERE id = ?");
        $stmt->execute([$id]);

        return $stmt->fetch();
    }

    public static function create($data) {
        global $pdo;

        $stmt = $pdo->prepare("
            INSERT INTO movies (title, year, rating, genre, image, description)
            VALUES (:title, :year, :rating, :genre, :image, :description)
        ");

        return $stmt->execute([
            'title' => $data['title'],
            'year' => $data['year'],
            'rating' => $data['rating'],
            'genre' => $data['genre'],
            'image' => $data['image'],
            'description' => $data['description']
        ]);
    }

    public static function update($id, $data) {
        global $pdo;

        $stmt = $pdo->prepare("
            UPDATE movies
            SET title = :title,
                year = :year,
                rating = :rating,
                genre = :genre,
                image = :image,
                description = :description
            WHERE id = :id
        ");

        return $stmt->execute([
            'id' => $id,
            'title' => $data['title'],
            'year' => $data['year'],
            'rating' => $data['rating'],
            'genre' => $data['genre'],
            'image' => $data['image'],
            'description' => $data['description']
        ]);
    }

    public static function delete($id) {
        global $pdo;

        $stmt = $pdo->prepare("DELETE FROM movies WHERE id = ?");
        return $stmt->execute([$id]);
    }
}