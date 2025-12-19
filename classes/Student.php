<?php
class Student
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function create($data)
    {
        try {
            // Generate unique token for submission
            $token = bin2hex(random_bytes(5));

            // Start transaction for data consistency
            $this->db->query("START TRANSACTION");
            $this->db->execute();

            // Insert student
            $this->db->query("INSERT INTO students (
            school_id, camp_id, full_name, age, gender, grade, 
            parent_name, parent_phone, parent_email, medical_info, 
            emergency_contact, attendance_date, submission_ip, submission_token
        ) VALUES (
            :school_id, :camp_id, :full_name, :age, :gender, :grade,
            :parent_name, :parent_phone, :parent_email, :medical_info,
            :emergency_contact, :attendance_date, :submission_ip, :submission_token
        )");

            $this->db->bind(':school_id', $data['school_id']);
            $this->db->bind(':camp_id', $data['camp_id']);
            $this->db->bind(':full_name', $data['full_name']);
            $this->db->bind(':age', $data['age']);
            $this->db->bind(':gender', $data['gender']);
            $this->db->bind(':grade', $data['grade']);
            $this->db->bind(':parent_name', $data['parent_name']);
            $this->db->bind(':parent_phone', $data['parent_phone']);
            $this->db->bind(':parent_email', $data['parent_email']);
            $this->db->bind(':medical_info', $data['medical_info']);
            $this->db->bind(':emergency_contact', $data['emergency_contact']);
            $this->db->bind(':attendance_date', $data['attendance_date']);
            $this->db->bind(':submission_ip', $_SERVER['REMOTE_ADDR']);
            $this->db->bind(':submission_token', $token);

            if ($this->db->execute()) {
                // DIRECTLY update the student count - Simple increment approach
                $this->db->query("UPDATE schools SET student_count = student_count + 1 WHERE id = :school_id");
                $this->db->bind(':school_id', $data['school_id']);

                if ($this->db->execute()) {
                    // Commit transaction
                    $this->db->query("COMMIT");
                    $this->db->execute();

                    // Log success
                    error_log("Student created successfully for school ID: " . $data['school_id']);
                    return $token;
                }
            }

            // Rollback on error
            $this->db->query("ROLLBACK");
            $this->db->execute();
            error_log("Failed to create student or update count for school ID: " . $data['school_id']);
            return false;
        } catch (Exception $e) {
            // Rollback on exception
            $this->db->query("ROLLBACK");
            $this->db->execute();
            error_log("Student creation error: " . $e->getMessage());
            return false;
        }
    }

    public function getAllStudents($filters = [])
    {
        $sql = "SELECT s.*, sc.name as school_name, c.name as camp_name 
               FROM students s 
               LEFT JOIN schools sc ON s.school_id = sc.id 
               LEFT JOIN camps c ON s.camp_id = c.id 
               WHERE 1=1";

        $params = [];

        if (!empty($filters['camp_id'])) {
            $sql .= " AND s.camp_id = :camp_id";
            $params[':camp_id'] = $filters['camp_id'];
        }

        if (!empty($filters['school_id'])) {
            $sql .= " AND s.school_id = :school_id";
            $params[':school_id'] = $filters['school_id'];
        }

        if (!empty($filters['date_from'])) {
            $sql .= " AND s.attendance_date >= :date_from";
            $params[':date_from'] = $filters['date_from'];
        }

        if (!empty($filters['date_to'])) {
            $sql .= " AND s.attendance_date <= :date_to";
            $params[':date_to'] = $filters['date_to'];
        }

        $sql .= " ORDER BY s.created_at DESC";

        $this->db->query($sql);

        foreach ($params as $key => $value) {
            $this->db->bind($key, $value);
        }

        return $this->db->resultSet();
    }

    public function getStudentCountByCamp($camp_id)
    {
        $this->db->query("SELECT COUNT(*) as count FROM students WHERE camp_id = :camp_id");
        $this->db->bind(':camp_id', $camp_id);
        $result = $this->db->single();
        return $result['count'];
    }

    public function getStudentCountBySchool($school_id)
    {
        $this->db->query("SELECT COUNT(*) as count FROM students WHERE school_id = :school_id");
        $this->db->bind(':school_id', $school_id);
        $result = $this->db->single();
        return $result['count'];
    }

    public function getStatistics()
    {
        $stats = [];

        // Total students
        $this->db->query("SELECT COUNT(*) as total FROM students");
        $stats['total_students'] = $this->db->single()['total'];

        // Students by gender
        $this->db->query("SELECT gender, COUNT(*) as count FROM students GROUP BY gender");
        $stats['by_gender'] = $this->db->resultSet();

        // Students by camp
        $this->db->query("SELECT c.name, COUNT(s.id) as count 
                         FROM students s 
                         LEFT JOIN camps c ON s.camp_id = c.id 
                         GROUP BY s.camp_id 
                         ORDER BY count DESC");
        $stats['by_camp'] = $this->db->resultSet();

        // Daily registrations (last 30 days)
        $this->db->query("SELECT DATE(created_at) as date, COUNT(*) as count 
                         FROM students 
                         WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) 
                         GROUP BY DATE(created_at) 
                         ORDER BY date");
        $stats['daily_registrations'] = $this->db->resultSet();

        return $stats;
    }

    public function exportToCSV($filters = [])
    {
        $students = $this->getAllStudents($filters);

        $filename = "students_export_" . date('Y-m-d') . ".csv";
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');

        // Header
        fputcsv($output, [
            'ID',
            'Full Name',
            'Age',
            'Gender',
            'Grade',
            'School',
            'Camp',
            'Parent Name',
            'Parent Phone',
            'Parent Email',
            'Emergency Contact',
            'Attendance Date'
        ]);

        // Data
        foreach ($students as $student) {
            fputcsv($output, [
                $student['id'],
                $student['full_name'],
                $student['age'],
                $student['gender'],
                $student['grade'],
                $student['school_name'],
                $student['camp_name'],
                $student['parent_name'],
                $student['parent_phone'],
                $student['parent_email'],
                $student['emergency_contact'],
                $student['attendance_date']
            ]);
        }

        fclose($output);
        exit;
    }
}
