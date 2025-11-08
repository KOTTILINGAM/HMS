<?php
// QUICK SETUP - Copy and paste this code to create the messenger table

$con = mysqli_connect("localhost", "root", "", "myhmsdb");

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Create the AI Messenger logs table
$sql = "CREATE TABLE IF NOT EXISTS `ai_messenger_logs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` VARCHAR(255) NOT NULL,
  `user_type` VARCHAR(50) NOT NULL COMMENT 'patient, doctor, guest',
  `message` LONGTEXT NOT NULL,
  `sender` VARCHAR(50) NOT NULL COMMENT 'user or ai',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_user_id` (`user_id`),
  INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if (mysqli_query($con, $sql)) {
    echo "✅ SUCCESS! AI Messenger table created successfully!<br>";
    echo "You can now access the messenger at: <a href='ai-messenger.php'>http://localhost/hms/ai-messenger.php</a>";
} else {
    echo "❌ Error creating table: " . mysqli_error($con);
}

mysqli_close($con);
?>
