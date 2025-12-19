<?php
class Camp {
    private $db;
    public $id;
    public $name;
    public $code;
    public $location;
    public $coordinator_name;
    public $coordinator_phone;
    public $email;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getAllCamps() {
        $this->db->query("SELECT * FROM camps ORDER BY name");
        return $this->db->resultSet();
    }

    public function getCampById($id) {
        $this->db->query("SELECT * FROM camps WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function getCampByCode($code) {
        $this->db->query("SELECT * FROM camps WHERE code = :code");
        $this->db->bind(':code', $code);
        return $this->db->single();
    }

    public function getSchoolsByCamp($camp_id) {
        $this->db->query("SELECT * FROM schools WHERE camp_id = :camp_id ORDER BY name");
        $this->db->bind(':camp_id', $camp_id);
        return $this->db->resultSet();
    }

    public function getTotalStudentsByCamp($camp_id) {
        $this->db->query("SELECT COUNT(*) as total FROM students WHERE camp_id = :camp_id");
        $this->db->bind(':camp_id', $camp_id);
        $result = $this->db->single();
        return $result['total'];
    }

    public function create($data) {
        $this->db->query("INSERT INTO camps (name, code, location, coordinator_name, coordinator_phone, email) 
                         VALUES (:name, :code, :location, :coordinator_name, :coordinator_phone, :email)");
        
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':code', $data['code']);
        $this->db->bind(':location', $data['location']);
        $this->db->bind(':coordinator_name', $data['coordinator_name']);
        $this->db->bind(':coordinator_phone', $data['coordinator_phone']);
        $this->db->bind(':email', $data['email']);

        return $this->db->execute();
    }

    public function update($id, $data) {
        $this->db->query("UPDATE camps SET 
                         name = :name,
                         code = :code,
                         location = :location,
                         coordinator_name = :coordinator_name,
                         coordinator_phone = :coordinator_phone,
                         email = :email
                         WHERE id = :id");
        
        $this->db->bind(':id', $id);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':code', $data['code']);
        $this->db->bind(':location', $data['location']);
        $this->db->bind(':coordinator_name', $data['coordinator_name']);
        $this->db->bind(':coordinator_phone', $data['coordinator_phone']);
        $this->db->bind(':email', $data['email']);

        return $this->db->execute();
    }
}
?>