<?php

class ArtistModel {
    private PDO $db;

    /**
     * Constructor
     *
     * @param PDO $db PDO database connection instance.
     */
    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Creates a new artist.
     *
     * @param string $nameArtist The name of the artist.
     * @param string|null $image Path to the artist's image (optional).
     * @return bool True on success, false on failure.
     */
    public function createArtist(string $nameArtist, ?string $image = null): bool {
        $stmt = $this->db->prepare("INSERT INTO artist (nameArtist, image) VALUES (?, ?)");
        return $stmt->execute([$nameArtist, $image]);
    }

    /**
     * Retrieves an artist by their ID.
     *
     * @param int $id The ID of the artist to retrieve.
     * @return array|null An associative array representing the artist, or null if not found.
     */
    public function getArtistById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM artist WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    /**
     * Updates an existing artist.
     *
     * @param int $id The ID of the artist to update.
     * @param string $nameArtist The new name of the artist.
     * @param string|null $image The new path to the artist's image (optional).
     * @return bool True on success, false on failure.
     */
    public function updateArtist(int $id, string $nameArtist, ?string $image = null): bool {
        if ($image) {
            $stmt = $this->db->prepare("UPDATE artist SET nameArtist = ?, image = ? WHERE id = ?");
            return $stmt->execute([$nameArtist, $image, $id]);
        } else {
            $stmt = $this->db->prepare("UPDATE artist SET nameArtist = ? WHERE id = ?");
            return $stmt->execute([$nameArtist, $id]);
        }
    }

    /**
     * Deletes an artist by their ID.
     *
     * @param int $id The ID of the artist to delete.
     * @return bool True on success, false on failure.
     */
    public function deleteArtist(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM artist WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Retrieves all artists.
     *
     * @return array An array of associative arrays representing all artists.
     */
    public function getAllArtists(): array {
        $stmt = $this->db->query("SELECT * FROM artist");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Searches for artists based on a search term in name or description.
     *
     * @param string $searchTerm The term to search for.
     * @return array An array of associative arrays representing matching artists.
     */
    public function searchArtists(string $searchTerm): array {
        try {
            $query = "SELECT * FROM artist
                      WHERE nameArtist LIKE :searchTerm
                         OR description LIKE :searchTerm
                      ORDER BY nameArtist";

            $stmt = $this->db->prepare($query);
            $searchParam = "%" . $searchTerm . "%";
            $stmt->bindParam(':searchTerm', $searchParam, PDO::PARAM_STR);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Search artists error: " . $e->getMessage());
            return [];
        }
    }
}