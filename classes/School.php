<?php
class School
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function getAllSchools()
    {
        $this->db->query("SELECT s.*, c.name as camp_name 
                         FROM schools s 
                         LEFT JOIN camps c ON s.camp_id = c.id 
                         ORDER BY s.name");
        return $this->db->resultSet();
    }

    public function getSchoolById($id)
    {
        $this->db->query("SELECT s.*, c.name as camp_name 
                         FROM schools s 
                         LEFT JOIN camps c ON s.camp_id = c.id 
                         WHERE s.id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function getSchoolByCode($code)
    {
        $this->db->query("SELECT s.*, c.name as camp_name, c.id as camp_id 
                         FROM schools s 
                         LEFT JOIN camps c ON s.camp_id = c.id 
                         WHERE s.code = :code");
        $this->db->bind(':code', $code);
        return $this->db->single();
    }

    public function getSchoolsByCampId($camp_id)
    {
        $this->db->query("SELECT * FROM schools WHERE camp_id = :camp_id ORDER BY name");
        $this->db->bind(':camp_id', $camp_id);
        return $this->db->resultSet();
    }

    public function create($data)
    {
        $this->db->query("INSERT INTO schools (camp_id, name, code, address, principal_name, principal_phone, email) 
                         VALUES (:camp_id, :name, :code, :address, :principal_name, :principal_phone, :email)");

        $this->db->bind(':camp_id', $data['camp_id']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':code', $data['code']);
        $this->db->bind(':address', $data['address']);
        $this->db->bind(':principal_name', $data['principal_name']);
        $this->db->bind(':principal_phone', $data['principal_phone']);
        $this->db->bind(':email', $data['email']);

        return $this->db->execute();
    }

    public function updateStudentCount($school_id)
    {
        try {
            // First method: Direct count update
            $this->db->query("
            UPDATE schools s 
            SET student_count = (
                SELECT COUNT(*) 
                FROM students st 
                WHERE st.school_id = s.id AND st.is_active = 1
            ) 
            WHERE s.id = :school_id
        ");
            $this->db->bind(':school_id', $school_id);

            $result = $this->db->execute();

            // Log the update
            error_log("Updated student count for school ID: {$school_id} - Result: " . ($result ? "Success" : "Failed"));

            return $result;
        } catch (Exception $e) {
            error_log("Error updating student count for school {$school_id}: " . $e->getMessage());
            return false;
        }
    }
}
