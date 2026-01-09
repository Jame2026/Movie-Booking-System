<?php
class MovieController {
    private $db;

    public function __construct($database) {
        $this->db = $database;
    }

    // Add a movie
    public function addMovie($data) {
        $moviesRef = $this->db->getReference('movies');
        $newMovie = $moviesRef->push([
            'title' => $data['title'],
            'genre' => $data['genre'],
            'duration' => $data['duration'],
            'description' => $data['description']
        ]);
        echo json_encode(['status' => 'success', 'key' => $newMovie->getKey()]);
    }

    // List all movies
    public function listMovies() {
        $moviesRef = $this->db->getReference('movies');
        $movies = $moviesRef->getValue();
        echo json_encode($movies);
    }
}
