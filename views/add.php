<!DOCTYPE html>
<html>
<head>
    <title>Add New Doctor</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="views/style.css">
</head>
<body>
    <!--
    ADD DOCTOR FORM VIEW
    
    WHAT WE'RE DOING HERE:
    - This is our VIEW for adding new doctors
    - Shows a form with input fields for doctor information
    - When submitted, sends data to controller for processing
    
    FORM FIELDS:
    - name = Doctor's full name (required)
    - reg_no = Registration number (required)  
    - speciality = Medical speciality (required)
    - status = Active or inactive (default: active)
    
    HOW IT WORKS:
    1. User fills out the form
    2. Form submits to index.php?action=save
    3. Controller processes the data
    4. Controller saves to database via Model
    5. User gets redirected back to list with success message
    -->
    
    <div class="container">
        <div class="header">
            <h1>➕ Add New Doctor</h1>
            <p>Enter doctor information to add to the system</p>
        </div>
        
        <div class="card">
            <div class="form-container">
                <form method="POST" action="index.php?action=save">
                    <div class="form-group">
                        <label for="name">
                            👨‍⚕️ Doctor Name <span class="required">*</span>
                        </label>
                        <input type="text" 
                               id="name" 
                               name="name" 
                               placeholder="e.g., Dr. Amina Kone"
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="reg_no">
                            📄 Registration Number <span class="required">*</span>
                        </label>
                        <input type="text" 
                               id="reg_no" 
                               name="reg_no" 
                               placeholder="e.g., DOC001"
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="speciality">
                            🏥 Medical Speciality <span class="required">*</span>
                        </label>
                        <input type="text" 
                               id="speciality" 
                               name="speciality" 
                               placeholder="e.g., Cardiology, Surgery, Pediatrics"
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="status">
                            📊 Status
                        </label>
                        <select id="status" name="status" required>
                            <option value="active" selected>✅ Active</option>
                            <option value="inactive">❌ Inactive</option>
                        </select>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            💾 Add Doctor
                        </button>
                        <a href="index.php" class="btn btn-secondary">
                            ← Back to List
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>