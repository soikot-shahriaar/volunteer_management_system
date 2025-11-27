<?php
require_once __DIR__ . '/../config/database.php';

class Opportunity {
    private $conn;
    private $table_name = "opportunities";

    public $id;
    public $title;
    public $description;
    public $location;
    public $event_date;
    public $start_time;
    public $end_time;
    public $required_skills;
    public $max_volunteers;
    public $status;
    public $created_by;
    public $created_at;
    public $updated_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Create a new opportunity
     */
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  (title, description, location, event_date, start_time, end_time, required_skills, max_volunteers, status, created_by) 
                  VALUES (:title, :description, :location, :event_date, :start_time, :end_time, :required_skills, :max_volunteers, :status, :created_by)";

        $stmt = $this->conn->prepare($query);

        // Sanitize inputs
        $this->title = htmlspecialchars(strip_tags($this->title));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->location = htmlspecialchars(strip_tags($this->location));
        $this->required_skills = htmlspecialchars(strip_tags($this->required_skills));

        // Bind values
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":location", $this->location);
        $stmt->bindParam(":event_date", $this->event_date);
        $stmt->bindParam(":start_time", $this->start_time);
        $stmt->bindParam(":end_time", $this->end_time);
        $stmt->bindParam(":required_skills", $this->required_skills);
        $stmt->bindParam(":max_volunteers", $this->max_volunteers);
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":created_by", $this->created_by);

        if ($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            return true;
        }

        return false;
    }

    /**
     * Get all active opportunities
     */
    public function getAllActive() {
        $query = "SELECT o.*, u.first_name, u.last_name,
                  (SELECT COUNT(*) FROM applications a WHERE a.opportunity_id = o.id AND a.status = 'approved') as current_volunteers
                  FROM " . $this->table_name . " o 
                  LEFT JOIN users u ON o.created_by = u.id 
                  WHERE o.status = 'active' AND o.event_date >= CURDATE()
                  ORDER BY o.event_date ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get all opportunities (for admin)
     */
    public function getAll() {
        $query = "SELECT o.*, u.first_name, u.last_name,
                  (SELECT COUNT(*) FROM applications a WHERE a.opportunity_id = o.id AND a.status = 'approved') as current_volunteers
                  FROM " . $this->table_name . " o 
                  LEFT JOIN users u ON o.created_by = u.id 
                  ORDER BY o.created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Find opportunity by ID
     */
    public function findById($id) {
        $query = "SELECT o.*, u.first_name, u.last_name,
                  (SELECT COUNT(*) FROM applications a WHERE a.opportunity_id = o.id AND a.status = 'approved') as current_volunteers
                  FROM " . $this->table_name . " o 
                  LEFT JOIN users u ON o.created_by = u.id 
                  WHERE o.id = :id LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->id = $row['id'];
            $this->title = $row['title'];
            $this->description = $row['description'];
            $this->location = $row['location'];
            $this->event_date = $row['event_date'];
            $this->start_time = $row['start_time'];
            $this->end_time = $row['end_time'];
            $this->required_skills = $row['required_skills'];
            $this->max_volunteers = $row['max_volunteers'];
            $this->status = $row['status'];
            $this->created_by = $row['created_by'];
            $this->created_at = $row['created_at'];
            $this->updated_at = $row['updated_at'];
            return $row;
        }

        return false;
    }

    /**
     * Update opportunity
     */
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET title = :title, description = :description, location = :location, 
                      event_date = :event_date, start_time = :start_time, end_time = :end_time,
                      required_skills = :required_skills, max_volunteers = :max_volunteers, status = :status
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        // Sanitize inputs
        $this->title = htmlspecialchars(strip_tags($this->title));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->location = htmlspecialchars(strip_tags($this->location));
        $this->required_skills = htmlspecialchars(strip_tags($this->required_skills));

        // Bind values
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":location", $this->location);
        $stmt->bindParam(":event_date", $this->event_date);
        $stmt->bindParam(":start_time", $this->start_time);
        $stmt->bindParam(":end_time", $this->end_time);
        $stmt->bindParam(":required_skills", $this->required_skills);
        $stmt->bindParam(":max_volunteers", $this->max_volunteers);
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":id", $this->id);

        return $stmt->execute();
    }

    /**
     * Delete opportunity
     */
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);

        return $stmt->execute();
    }

    /**
     * Check if user can apply (not already applied and opportunity is active)
     */
    public function canUserApply($user_id) {
        $query = "SELECT COUNT(*) as count FROM applications 
                  WHERE opportunity_id = :opportunity_id AND volunteer_id = :user_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":opportunity_id", $this->id);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'] == 0 && $this->status == 'active';
    }

    /**
     * Check if opportunity is full
     */
    public function isFull() {
        if ($this->max_volunteers === null) {
            return false; // No limit
        }

        $query = "SELECT COUNT(*) as count FROM applications 
                  WHERE opportunity_id = :opportunity_id AND status = 'approved'";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":opportunity_id", $this->id);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'] >= $this->max_volunteers;
    }
}
?>

