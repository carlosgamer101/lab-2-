<?php
/**
 * DOCTOR CONTROLLER CLASS
 * 
 * - This is our CONTROLLER in MVC pattern
 * - Handles user requests and coordinates between Model and View
 * - Decides what to show based on what user wants to do
 * 
 * DESIGN PATTERN: MVC Controller Pattern
 * - Gets data from Model (Doctor.php)
 * - Passes data to View (HTML files)
 * - Handles user actions (add, edit, delete)
 * 
 * WHY A CONTROLLER:
 * - Separates business logic from display
 * - One place to handle all doctor-related actions
 * - Makes code organized and easy to follow
 * 
 * METHODS EXPLAINED:
 * - showList() = Display all doctors in a table
 * - showAddForm() = Show form to add new doctor
 * - addDoctor() = Process form data and save doctor
 * - showEditForm() = Show form to edit existing doctor (@TODO)
 * - updateDoctor() = Process edit form and update database (@TODO)
 * - deleteDoctor() = Mark doctor as inactive (soft delete) (@TODO)
 * 
 * HOW IT WORKS:
 * 1. Controller gets user request (what they want to do)
 * 2. Controller asks Model to get/save data
 * 3. Controller shows appropriate View to user
 */

namespace Controllers;

use Models\Doctor;

class DoctorController {
    private $doctorModel;

    public function __construct() {
        $this->doctorModel = new Doctor();
    }

    public function showList() {
        // print("cp> DoctorController showList mtd");
        // get the data
        $doctors = $this->doctorModel->getAllDoctors();

        // show that data
        include 'views/list.php';
    }

    public function showAddForm() {
        // show the form
        include 'views/add.php';
    }
}