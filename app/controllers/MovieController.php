<?php
require_once __DIR__ . "/../models/Movie.php";

class MovieController {

    public static function index($filters = []) {
        // Trim title if it exists
        if (!empty($filters['title'])) {
            $filters['title'] = trim($filters['title']);
        }

        return Movie::getAll($filters);
    }

    public static function find($id) {
        return Movie::find($id);
    }

    public static function store($data) {
        if (
            empty($data['title']) ||
            empty($data['year']) ||
            empty($data['genre']) ||
            empty($data['image']) ||
            empty($data['description'])
        ) {
            return false;
        }

        return Movie::create($data);
    }

    public static function update($id, $data) {
        if (
            empty($data['title']) ||
            empty($data['year']) ||
            empty($data['genre']) ||
            empty($data['image']) ||
            empty($data['description'])
        ) {
            return false;
        }

        return Movie::update($id, $data);
    }

    public static function destroy($id) {
        return Movie::delete($id);
    }
}