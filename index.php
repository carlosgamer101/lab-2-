<?php
/**
 * MAIN INDEX FILE - FRONT CONTROLLER - Entry point to our web app
 * 
 * - This is the main entry point of our application
 * - All user requests come through this file
 * - Decides what action to take based on URL parameters
 * 
 * DESIGN PATTERN: Front Controller Pattern
 * - Single point of entry for all requests
 * - All URLs go to index.php with different parameters
 * 
 * HOW IT WORKS:
 * 1. User clicks a link or submits a form
 * 2. Request comes to index.php with action parameter
 * 3. We look at the action and decide what to do
 * 4. We call the appropriate controller method
 * 
 * URL EXAMPLES:
 * - index.php = Show list of doctors
 * - index.php?action=add = Show add doctor form
 * - index.php?action=edit&id=1 = Edit doctor with ID 1
 * - index.php?action=delete&id=1 = Delete doctor with ID 1
 * 
 * WHY THIS APPROACH:
 * - Clean, organized routing
 * - Easy to add new actions
 * - Consistent URL structure
 * - One place to handle all requests
 * - Can handle other common features in web app more easily e.g., logging
 */
require_once 'controllers/DoctorController.php';
use Controllers\DoctorController;
$doctorController = new DoctorController();
$action = 'list';
$id = 2;

switch($action){
    case 'list':
        print("<h1>List of Doctors</h1>");
        $doctorController->showList();
        break;
    case 'add':
        print("<h1>Add a Doctor</h1>");
        $doctorController->showAddForm();   
        break;
}