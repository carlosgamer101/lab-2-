<?php
/**
 * DOCTOR MODEL CLASS
 * 
 * - This is our MODEL in MVC pattern
 * - Handles all database operations for doctors
 * - Talks to the database so other files don't have to
 * 
 * DESIGN PATTERN: Active Record Pattern
 * - Each method represents a database action
 * - Example: addDoctor() adds a doctor to database
 * 
 * WHY A MODEL:
 * - Keeps database code in one place
 * - Easy to maintain and update
 * - Other files just call simple methods
 * 
 * METHODS EXPLAINED:
 * - getAllDoctors() = Get list of all doctors
 * - getDoctorById() = Get one specific doctor
 * - addDoctor() = Add new doctor to database (@TODO)
 * - updateDoctor() = Update existing doctor (@TODO)
 * - deleteDoctor() = Mark doctor as inactive (soft delete) (@TODO)
 * 
 */

namespace Models;
require_once 'database.php';
class Doctor {
    private $db;

    public function __construct(){
        $this->db = \Database::getInstance()->getConnection();
    }
    public function getAllDoctors()
    {
    //    print("<h3>Doctors Mode; , getalldoctors method</h3>");
       // Code to get all doctors from database
    //    $doctorModel = new Doctor();
    //    $doctorModel->getAllDoctors();
    //    include 'views/doctor_list.php';
    $sql = "SELECT * FROM doctors";
    $stmt = $this->db->query($sql);
    $results = $stmt->fetchAll(\PDO::FETCH_ASSOC);
    return $results;
    }
    public function showAddform(){}
}
