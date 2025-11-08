<?php
// Database connection
include('include/config.php');

$response = array();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Sanitize inputs
    $patient_name = mysqli_real_escape_string($con, trim($_POST['patient_name']));
    $patient_email = mysqli_real_escape_string($con, trim($_POST['patient_email']));
    $patient_phone = mysqli_real_escape_string($con, trim($_POST['patient_phone']));
    $rating = mysqli_real_escape_string($con, trim($_POST['rating']));
    $service_category = mysqli_real_escape_string($con, trim($_POST['service_category']));
    $feedback_text = mysqli_real_escape_string($con, trim($_POST['feedback_text']));
    $visit_date = mysqli_real_escape_string($con, trim($_POST['visit_date']));
    
    // Validation
    if (empty($patient_name) || empty($patient_email) || empty($patient_phone) || 
        empty($rating) || empty($service_category) || empty($feedback_text)) {
        $response['status'] = 'error';
        $response['message'] = 'All fields are required!';
        echo json_encode($response);
        exit;
    }
    
    // Validate email
    if (!filter_var($patient_email, FILTER_VALIDATE_EMAIL)) {
        $response['status'] = 'error';
        $response['message'] = 'Invalid email address!';
        echo json_encode($response);
        exit;
    }
    
    // Validate phone
    if (!preg_match('/^[0-9]{10}$/', $patient_phone)) {
        $response['status'] = 'error';
        $response['message'] = 'Phone number must be 10 digits!';
        echo json_encode($response);
        exit;
    }
    
    // Validate rating
    if (!in_array($rating, ['1', '2', '3', '4', '5'])) {
        $response['status'] = 'error';
        $response['message'] = 'Invalid rating!';
        echo json_encode($response);
        exit;
    }
    
    // Check if feedback table exists, if not create it
    $create_table_query = "CREATE TABLE IF NOT EXISTS patient_feedback (
        id INT PRIMARY KEY AUTO_INCREMENT,
        patient_name VARCHAR(100) NOT NULL,
        patient_email VARCHAR(100) NOT NULL,
        patient_phone VARCHAR(10) NOT NULL,
        rating INT NOT NULL,
        service_category VARCHAR(100) NOT NULL,
        feedback_text LONGTEXT NOT NULL,
        visit_date DATE,
        submission_date DATETIME DEFAULT CURRENT_TIMESTAMP,
        status VARCHAR(20) DEFAULT 'New'
    )";
    
    mysqli_query($con, $create_table_query);
    
    // Insert feedback into database
    $query = "INSERT INTO patient_feedback (patient_name, patient_email, patient_phone, rating, service_category, feedback_text, visit_date) 
              VALUES ('$patient_name', '$patient_email', '$patient_phone', '$rating', '$service_category', '$feedback_text', '$visit_date')";
    
    if (mysqli_query($con, $query)) {
        $response['status'] = 'success';
        $response['message'] = 'Thank you! Your feedback has been submitted successfully. We appreciate your input!';
        
        // Optional: Send email notification to admin
        $to = 'info@globalhospitals.com';
        $subject = 'New Patient Feedback Received';
        $email_body = "
        <html>
        <head>
            <title>New Patient Feedback</title>
        </head>
        <body>
            <h2>New Patient Feedback</h2>
            <p><strong>Patient Name:</strong> $patient_name</p>
            <p><strong>Email:</strong> $patient_email</p>
            <p><strong>Phone:</strong> $patient_phone</p>
            <p><strong>Rating:</strong> $rating/5 ⭐</p>
            <p><strong>Service Category:</strong> $service_category</p>
            <p><strong>Feedback:</strong><br>" . nl2br($feedback_text) . "</p>
            <p><strong>Visit Date:</strong> $visit_date</p>
            <p><strong>Submitted on:</strong> " . date('Y-m-d H:i:s') . "</p>
        </body>
        </html>";
        
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8" . "\r\n";
        
        mail($to, $subject, $email_body, $headers);
        
    } else {
        $response['status'] = 'error';
        $response['message'] = 'Error submitting feedback: ' . mysqli_error($con);
    }
    
    echo json_encode($response);
    exit;
}

// Get feedback statistics (for admin dashboard)
if (isset($_GET['action']) && $_GET['action'] == 'get_stats') {
    $total_feedback = mysqli_query($con, "SELECT COUNT(*) as count FROM patient_feedback");
    $avg_rating = mysqli_query($con, "SELECT AVG(rating) as avg FROM patient_feedback");
    
    $total = mysqli_fetch_assoc($total_feedback)['count'];
    $avg = mysqli_fetch_assoc($avg_rating)['avg'];
    
    echo json_encode([
        'total_feedback' => $total,
        'average_rating' => round($avg, 1)
    ]);
    exit;
}

?>
