<!DOCTYPE html>
<html>
<head>
    <title>Doctor List</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="views/style.css">
</head>
<body>
    <!--
    DOCTOR LIST VIEW
    
    WHAT WE'RE DOING HERE:
    - This is our VIEW in MVC pattern
    - Shows all doctors in a nice table
    - Provides buttons to add, edit, delete doctors
    
    WHY THIS DESIGN:
    - Clean, modern interface
    - Easy to read doctor information
    - Clear action buttons for each doctor
    - Responsive design for mobile devices
    
    HOW IT WORKS:
    1. Controller sends us array of doctors
    2. We loop through each doctor with foreach
    3. We display each doctor as a table row
    4. Each row has action buttons (Edit, Delete)
    -->
    
    <div class="container">
        <div class="header">
            <h1>🩺 Thibitisha - Doctor Verification</h1>
            <p>Manage and verify medical professionals</p>
        </div>
        
        <!--
            <div class="message">
                ✅ 
            </div>
        -->
        <div class="card">
            <div class="card-header">
                <h2>All Doctors</h2>
                <a href="index.php?action=add" class="btn btn-success">
                    ➕ Add New Doctor
                </a>
            </div>
            
            <?php if (empty($doctors)): ?>
                <div style="padding: 40px; text-align: center; color: #666;">
                    <h3>No doctors found</h3>
                    <p>Click "Add New Doctor" to get started!</p>
                </div>
            <?php else: ?>
                <table>
<thead>
    <tr>
        <th>ID</th>
        <th>👨‍⚕️ Doctor Name</th>
        <th>📄 Registration No</th>
        <th>🏥 Speciality</th>
        <th>📊 Status</th>
        <th>⚡ Actions</th>
    </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>#1</strong></td>
                            <td>Kamau</td>
                            <td><code>123</code></td>
                            <td>OBGyn</td>
                            <td>
                                <span class="status-active">
                                    active
                                </span>
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="index.php?action=edit&id=123" 
                                       class="btn btn-primary btn-sm">✏️ Edit</a>
                                    <a href="index.php?action=delete&id=123" 
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Are you sure you want to delete Dr. Kamau?')">
                                       🗑️ Delete
                                    </a>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>