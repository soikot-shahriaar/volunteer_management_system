<?php
require_once __DIR__ . '/../config/database.php';

class Application {
    private $conn;
    private $table_name = "applications";

    public $id;
    public $opportunity_id;
    public $volunteer_id;
    public $application_message;
    public $status;
    public $applied_at;
    public $updated_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Create a new application
     */
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  (opportunity_id, volunteer_id, application_message, status) 
                  VALUES (:opportunity_id, :volunteer_id, :application_message, :status)";

        $stmt = $this->conn->prepare($query);

        // Sanitize inputs
        $this->application_message = htmlspecialchars(strip_tags($this->application_message));

        // Bind values
        $stmt->bindParam(":opportunity_id", $this->opportunity_id);
        $stmt->bindParam(":volunteer_id", $this->volunteer_id);
        $stmt->bindParam(":application_message", $this->application_message);
        $stmt->bindParam(":status", $this->status);

        if ($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            return true;
        }

        return false;
    }

    /**
     * Get applications for a specific opportunity
     */
    public function getByOpportunity($opportunity_id) {
        $query = "SELECT a.*, u.first_name, u.last_name, u.email, u.phone, o.title as opportunity_title
                  FROM " . $this->table_name . " a
                  LEFT JOIN users u ON a.volunteer_id = u.id
                  LEFT JOIN opportunities o ON a.opportunity_id = o.id
                  WHERE a.opportunity_id = :opportunity_id
                  ORDER BY a.applied_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":opportunity_id", $opportunity_id);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get applications for a specific volunteer
     */
    public function getByVolunteer($volunteer_id) {
        $query = "SELECT a.*, o.title, o.description, o.event_date, o.location, o.start_time, o.end_time
                  FROM " . $this->table_name . " a
                  LEFT JOIN opportunities o ON a.opportunity_id = o.id
                  WHERE a.volunteer_id = :volunteer_id
                  ORDER BY a.applied_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":volunteer_id", $volunteer_id);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get all applications (for admin)
     */
    public function getAll() {
        $query = "SELECT a.*, u.first_name, u.last_name, u.email, o.title as opportunity_title, o.event_date
                  FROM " . $this->table_name . " a
                  LEFT JOIN users u ON a.volunteer_id = u.id
                  LEFT JOIN opportunities o ON a.opportunity_id = o.id
                  ORDER BY a.applied_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Find application by ID
     */
    public function findById($id) {
        $query = "SELECT a.*, u.first_name, u.last_name, u.email, u.phone, o.title as opportunity_title
                  FROM " . $this->table_name . " a
                  LEFT JOIN users u ON a.volunteer_id = u.id
                  LEFT JOIN opportunities o ON a.opportunity_id = o.id
                  WHERE a.id = :id LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->id = $row['id'];
            $this->opportunity_id = $row['opportunity_id'];
            $this->volunteer_id = $row['volunteer_id'];
            $this->application_message = $row['application_message'];
            $this->status = $row['status'];
            $this->applied_at = $row['applied_at'];
            $this->updated_at = $row['updated_at'];
            return $row;
        }

        return false;
    }

    /**
     * Update application status
     */
    public function updateStatus($status) {
        $query = "UPDATE " . $this->table_name . " SET status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":status", $status);
        $stmt->bindParam(":id", $this->id);

        if ($stmt->execute()) {
            $this->status = $status;
            return true;
        }

        return false;
    }

    /**
     * Check if application exists for user and opportunity
     */
    public function exists($opportunity_id, $volunteer_id) {
        $query = "SELECT id FROM " . $this->table_name . " 
                  WHERE opportunity_id = :opportunity_id AND volunteer_id = :volunteer_id LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":opportunity_id", $opportunity_id);
        $stmt->bindParam(":volunteer_id", $volunteer_id);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    /**
     * Withdraw application
     */
    public function withdraw() {
        return $this->updateStatus('withdrawn');
    }

    /**
     * Get application statistics
     */
    public function getStats() {
        $query = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                    SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved,
                    SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected,
                    SUM(CASE WHEN status = 'withdrawn' THEN 1 ELSE 0 END) as withdrawn
                  FROM " . $this->table_name;

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>

