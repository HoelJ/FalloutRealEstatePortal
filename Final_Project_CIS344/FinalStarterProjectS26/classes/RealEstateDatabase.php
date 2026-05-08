<?php
require_once __DIR__ . '/Database.php';

class RealEstateDatabase {
    private PDO $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function addUser(string $userName, string $contactInfo, string $passwordHash, string $userType): bool {
        //DONE
        $sql = "INSERT INTO Users (userName, contactInfo, passwordHash, userType)
                VALUES (:userName, :contactInfo, :passwordHash, :userType)";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':userName' => $userName,
            ':contactInfo' => $contactInfo,
            ':passwordHash' => $passwordHash,
            ':userType' => $userType
        ]);
    }

    public function getUserByUsername(string $userName) {
        // Retrieve one user by username.
        $sql = "SELECT * FROM Users WHERE userName = :userName LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':userName' => $userName]);
        return $stmt->fetch();
    }

    public function addProperty(string $title, string $propertyType, string $address, string $city, float $price, string $status, int $agentId): bool {
        // DONE. USED TO ADD PROPERTIES IN THE ADD PROPERTIES PHP FILE
                $sql = "INSERT INTO Properties (title, propertyType, address, city, price, status, agentId)
                VALUES (:title, :propertyType, :address, :city, :price, :status, :agentId)";
                $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':title' => $title,
            ':propertyType' => $propertyType,
            ':address' => $address,
            ':city' => $city,
            ':price' => $price,
            ':status' => $status,
            ':agentId' => $agentId

        ]);
    }

    public function getAllProperties(): array {
        // TODO: Optionally replace this with the PropertyListingView. NOT DOING THAT!!!
        $sql = "SELECT p.*, u.userName AS agentName
                FROM Properties p
                JOIN Users u ON p.agentId = u.userId
                ORDER BY p.propertyId DESC";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll();
    }

    public function getPropertyById(int $propertyId) {
        $sql = "SELECT p.*, u.userName AS agentName
                FROM Properties p
                JOIN Users u ON p.agentId = u.userId
                WHERE p.propertyId = :propertyId";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':propertyId' => $propertyId]);
        return $stmt->fetch();
    }

    public function addInquiry(int $userId, int $propertyId, string $message): bool {
        $sql = "INSERT INTO Inquiries (userId, propertyId, message)
                VALUES (:userId, :propertyId, :message)";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':userId' => $userId,
            ':propertyId' => $propertyId,
            ':message' => $message
        ]);
    }

    public function getUserDetails(int $userId = null) {
        // For each individual user, show related tables data like transactions and inquiries
        $sql = "SELECT Users.*, Inquiries.message, Transactions.*, Properties.title
        FROM Users 
        LEFT JOIN Inquiries ON Users.userId = Inquiries.userId
        LEFT JOIN Transactions ON Users.userId = Transactions.userId
        LEFT JOIN Properties ON Transactions.propertyId = Properties.propertyId
        WHERE Users.userId = :userId";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':userId' => $userId]);
        return $stmt->fetch();
    }
    public function showUsers() { //For users page
        $sql = "SELECT * FROM Users";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC); 
}

    public function getPropertiesByCity(string $city): array {
                $sql = "SELECT p.*
                FROM Properties p
                WHERE p.city = :city";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':city' => $city]);
        return $stmt->fetch();
    }
}
?>
