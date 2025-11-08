<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "myhmsdb");

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    
    $action = $_POST['action'];
    $user_id = isset($_SESSION['pid']) ? $_SESSION['pid'] : (isset($_SESSION['dname']) ? $_SESSION['dname'] : 'guest_' . uniqid());
    $user_type = isset($_SESSION['pid']) ? 'patient' : (isset($_SESSION['dname']) ? 'doctor' : 'guest');
    
    if ($action == 'send_message') {
        $user_message = isset($_POST['message']) ? trim($_POST['message']) : '';
        
        if (empty($user_message)) {
            echo json_encode(['status' => 'error', 'message' => 'Message cannot be empty']);
            exit;
        }
        
        // Save user message to database
        $timestamp = date('Y-m-d H:i:s');
        $query = "INSERT INTO ai_messenger_logs (user_id, user_type, message, sender, created_at) 
                  VALUES ('$user_id', '$user_type', '" . mysqli_real_escape_string($con, $user_message) . "', 'user', '$timestamp')";
        mysqli_query($con, $query);
        
        // Generate AI response
        $ai_response = generateAIResponse($user_message, $user_type, $con);
        
        // Save AI response to database
        $query = "INSERT INTO ai_messenger_logs (user_id, user_type, message, sender, created_at) 
                  VALUES ('$user_id', '$user_type', '" . mysqli_real_escape_string($con, $ai_response) . "', 'ai', '$timestamp')";
        mysqli_query($con, $query);
        
        echo json_encode([
            'status' => 'success',
            'user_message' => htmlspecialchars($user_message),
            'ai_response' => htmlspecialchars($ai_response),
            'timestamp' => $timestamp
        ]);
        exit;
    }
    
    if ($action == 'get_history') {
        $query = "SELECT * FROM ai_messenger_logs WHERE user_id='$user_id' ORDER BY created_at ASC LIMIT 50";
        $result = mysqli_query($con, $query);
        $messages = [];
        
        while ($row = mysqli_fetch_assoc($result)) {
            $messages[] = $row;
        }
        
        echo json_encode(['status' => 'success', 'messages' => $messages]);
        exit;
    }
}

function generateAIResponse($user_message, $user_type, $con) {
    $message_lower = strtolower($user_message);
    
    // Appointment related queries
    if (strpos($message_lower, 'appointment') !== false || strpos($message_lower, 'book') !== false || strpos($message_lower, 'schedule') !== false) {
        if (strpos($message_lower, 'how') !== false || strpos($message_lower, 'help') !== false) {
            return "📅 **How to Book an Appointment:**\n\n1. Log in to your patient portal\n2. Click 'Book Appointment' on the dashboard\n3. Select your preferred specialization\n4. Choose your doctor\n5. Pick an available date and time\n6. Confirm your booking\n\nOur team will send you a confirmation via email. Need more help?";
        } elseif (strpos($message_lower, 'cancel') !== false || strpos($message_lower, 'reschedule') !== false) {
            return "❌ **Cancel/Reschedule Appointment:**\n\nYou can cancel or reschedule your appointment from the 'Appointment History' section. Simply click the 'Cancel' button next to your appointment.\n\nFor rescheduling, cancel your current appointment and book a new one. Our doctors appreciate at least 24 hours notice.\n\nContact us: +91 7200517666 for urgent changes.";
        } else {
            return "📞 **Appointment Services:**\n\nWe offer flexible appointment scheduling with our expert doctors. You can book, view, or cancel appointments anytime.\n\nAvailable time slots: 8:00 AM - 10:00 PM\n\nWould you like to book an appointment or know about our doctors?";
        }
    }
    
    // Doctor related queries
    if (strpos($message_lower, 'doctor') !== false || strpos($message_lower, 'specialist') !== false) {
        return "👨‍⚕️ **Our Medical Specialists:**\n\nWe have experienced doctors in various specializations:\n• Cardiology\n• Dermatology\n• Orthopedics\n• Pediatrics\n• General Medicine\n\nYou can view our complete doctor list and their consultation fees in the appointment booking section.\n\nWould you like recommendations for a specific health concern?";
    }
    
    // Prescription related queries
    if (strpos($message_lower, 'prescription') !== false || strpos($message_lower, 'medicine') !== false) {
        return "💊 **Prescription Information:**\n\nYour prescriptions are available in the 'Prescriptions' section of your patient portal after your doctor's consultation.\n\nYou can:\n• View prescribed medicines\n• See recommended dosage\n• Download prescription details\n• View consultation fees\n\nAlways follow your doctor's instructions. For queries, contact your doctor or call us at +91 7200517666";
    }
    
    // General health queries
    if (strpos($message_lower, 'health') !== false || strpos($message_lower, 'symptom') !== false || strpos($message_lower, 'disease') !== false) {
        return "🏥 **Health Inquiry:**\n\nFor medical advice regarding symptoms or health conditions, please consult with one of our qualified doctors.\n\n**Quick Tips:**\n• Drink plenty of water\n• Get adequate rest\n• Maintain a healthy diet\n• Exercise regularly\n\nIf symptoms persist, book an appointment with a specialist: http://localhost/hms/admin-panel.php\n\nEmergency? Call: +91 7200517666";
    }
    
    // Contact information queries
    if (strpos($message_lower, 'contact') !== false || strpos($message_lower, 'phone') !== false || strpos($message_lower, 'call') !== false || strpos($message_lower, 'email') !== false) {
        return "☎️ **Contact Us:**\n\n📱 Mobile: +91 7200517666\n📧 Email: info@globalhospitals.com\n🏥 Hospital: Global Hospitals\n⏰ Timing: Monday - Saturday, 8 AM - 10 PM\n\nYou can also use this messenger anytime for quick questions!";
    }
    
    // Hours and location
    if (strpos($message_lower, 'hour') !== false || strpos($message_lower, 'timing') !== false || strpos($message_lower, 'open') !== false) {
        return "⏰ **Hospital Hours:**\n\nMonday to Saturday: 8:00 AM - 10:00 PM\nSunday: Closed for routine operations\n\nEmergency services available 24/7\n\n📞 Emergency Contact: +91 7200517666\n\nPlease note: Appointments are scheduled within working hours.";
    }
    
    // Fees and payment
    if (strpos($message_lower, 'fee') !== false || strpos($message_lower, 'cost') !== false || strpos($message_lower, 'price') !== false || strpos($message_lower, 'payment') !== false) {
        return "💰 **Consultation Fees:**\n\nEach doctor has different consultation fees based on their specialization and experience.\n\n**How to view fees:**\n1. Go to 'Book Appointment' section\n2. Select a specialization\n3. Choose a doctor\n4. Fees will be displayed automatically\n\nPayment methods accepted: Online transfer, Card, Cash\n\nFor financial assistance, contact us: +91 7200517666";
    }
    
    // Greetings
    if (preg_match('/\b(hello|hi|hey|greetings|namaste)\b/i', $message_lower)) {
        $greetings = [
            "👋 **Hello!** Welcome to Global Hospitals AI Assistant. How can I help you today?",
            "🏥 **Hi there!** I'm your AI assistant. I can help with appointments, medical info, and more!",
            "👩‍⚕️ **Welcome!** How can I assist you with your healthcare needs?",
            "😊 **Hello!** Need help with scheduling, prescriptions, or hospital information?"
        ];
        return $greetings[array_rand($greetings)];
    }
    
    // Default response for unmatched queries
    $default_responses = [
        "🤔 That's an interesting question! Here's what I can help with:\n\n• **Appointments** - Book, reschedule, or cancel\n• **Doctors** - Find specialists\n• **Prescriptions** - View your medical records\n• **Health Info** - General guidance\n• **Contact Details** - Reach us anytime\n\nFeel free to ask about any of these!",
        
        "✨ **I can assist with:**\n📋 Appointment booking and management\n👨‍⚕️ Doctor information\n💊 Prescription details\n🏥 Hospital information\n🕐 Working hours and contact\n\nWhat would you like to know?",
        
        "💬 I didn't quite understand. Here are some things I can help with:\n• How to book an appointment?\n• Who are your doctors?\n• What are the consultation fees?\n• Hospital contact information?\n• How to view prescriptions?\n\nPlease rephrase your question!"
    ];
    return $default_responses[array_rand($default_responses)];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Assistant Messenger - Global Hospitals</title>
    <link rel="shortcut icon" type="image/x-icon" href="images/favicon.png" />
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css?family=IBM+Plex+Sans&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'IBM Plex Sans', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #3931af 0%, #00c6ff 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .messenger-container {
            max-width: 700px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            height: 90vh;
            max-height: 800px;
        }
        
        .messenger-header {
            background: linear-gradient(135deg, #3931af 0%, #342ac1 100%);
            color: white;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .messenger-header h2 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        
        .messenger-header p {
            margin: 5px 0 0 0;
            font-size: 12px;
            opacity: 0.9;
        }
        
        .messages-area {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
            background: #f8f9fa;
        }
        
        .message {
            margin-bottom: 15px;
            display: flex;
            animation: slideIn 0.3s ease-in;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .message.user {
            justify-content: flex-end;
        }
        
        .message.ai {
            justify-content: flex-start;
        }
        
        .message-bubble {
            max-width: 70%;
            padding: 12px 16px;
            border-radius: 12px;
            word-wrap: break-word;
            font-size: 14px;
            line-height: 1.4;
        }
        
        .user .message-bubble {
            background: linear-gradient(135deg, #3931af, #342ac1);
            color: white;
            border-bottom-right-radius: 4px;
        }
        
        .ai .message-bubble {
            background: white;
            color: #333;
            border: 1px solid #e0e0e0;
            border-bottom-left-radius: 4px;
        }
        
        .message-time {
            font-size: 11px;
            opacity: 0.6;
            margin-top: 4px;
            text-align: center;
        }
        
        .input-area {
            padding: 15px;
            background: white;
            border-top: 1px solid #e0e0e0;
            display: flex;
            gap: 10px;
        }
        
        .input-area input {
            flex: 1;
            border: 1px solid #ddd;
            border-radius: 25px;
            padding: 10px 16px;
            font-size: 14px;
            outline: none;
            transition: all 0.3s;
        }
        
        .input-area input:focus {
            border-color: #3931af;
            box-shadow: 0 0 0 3px rgba(57, 49, 175, 0.1);
        }
        
        .send-btn {
            background: linear-gradient(135deg, #3931af, #342ac1);
            color: white;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
            font-size: 18px;
        }
        
        .send-btn:hover:not(:disabled) {
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(57, 49, 175, 0.3);
        }
        
        .send-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .loading-spinner {
            display: inline-block;
            width: 12px;
            height: 12px;
            border: 2px solid #f3f3f3;
            border-top: 2px solid #3931af;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .welcome-message {
            text-align: center;
            color: #999;
            padding: 40px 20px;
        }
        
        .welcome-message h4 {
            color: #3931af;
            margin-bottom: 15px;
        }
        
        .suggested-queries {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            justify-content: center;
            margin-top: 15px;
        }
        
        .suggested-queries button {
            background: white;
            border: 1px solid #ddd;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .suggested-queries button:hover {
            background: #3931af;
            color: white;
            border-color: #3931af;
        }
        
        .logout-link {
            position: absolute;
            top: 20px;
            right: 20px;
        }
        
        .logout-link a {
            color: #666;
            text-decoration: none;
            font-size: 14px;
        }
        
        .logout-link a:hover {
            color: #3931af;
        }
    </style>
</head>
<body>
    <div class="logout-link">
        <?php if(isset($_SESSION['pid']) || isset($_SESSION['dname'])) { ?>
            <a href="<?php echo isset($_SESSION['pid']) ? 'logout.php' : 'logout1.php'; ?>">
                <i class="fa fa-sign-out"></i> Logout
            </a>
        <?php } ?>
    </div>
    
    <div class="messenger-container">
        <!-- Header -->
        <div class="messenger-header">
            <h2><i class="fa fa-comments-o"></i> AI Assistant</h2>
            <p>Global Hospitals - 24/7 Support</p>
        </div>
        
        <!-- Messages Area -->
        <div class="messages-area" id="messagesArea">
            <div class="welcome-message">
                <h4><i class="fa fa-robot"></i> Welcome!</h4>
                <p>I'm your AI Assistant. I can help you with:</p>
                <ul style="list-style: none; padding: 0;">
                    <li>✅ Booking and managing appointments</li>
                    <li>✅ Information about our doctors</li>
                    <li>✅ Prescription details and records</li>
                    <li>✅ General hospital information</li>
                    <li>✅ Contact and visiting hours</li>
                </ul>
                <div class="suggested-queries">
                    <button onclick="sendMessage('How do I book an appointment?')">Book Appointment</button>
                    <button onclick="sendMessage('Who are your doctors?')">Find Doctor</button>
                    <button onclick="sendMessage('What are your contact details?')">Contact Info</button>
                </div>
            </div>
        </div>
        
        <!-- Input Area -->
        <div class="input-area">
            <input type="text" id="messageInput" placeholder="Type your message..." onkeypress="handleKeyPress(event)">
            <button class="send-btn" id="sendBtn" onclick="sendMessage()">
                <i class="fa fa-paper-plane"></i>
            </button>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
    
    <script>
        const messagesArea = document.getElementById('messagesArea');
        const messageInput = document.getElementById('messageInput');
        const sendBtn = document.getElementById('sendBtn');
        
        // Clear welcome message on first message
        let firstMessage = true;
        
        function sendMessage(message = null) {
            const text = message || messageInput.value.trim();
            
            if (!text) return;
            
            // Clear welcome message on first real message
            if (firstMessage) {
                messagesArea.innerHTML = '';
                firstMessage = false;
            }
            
            // Show user message
            displayMessage(text, 'user');
            messageInput.value = '';
            sendBtn.disabled = true;
            
            // Show loading indicator
            const loadingId = 'loading_' + Date.now();
            displayMessage('<div class="loading-spinner"></div>', 'ai', loadingId);
            
            // Send to server
            fetch('ai-messenger.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'action=send_message&message=' + encodeURIComponent(text)
            })
            .then(response => response.json())
            .then(data => {
                // Remove loading message
                const loadingElement = document.getElementById(loadingId);
                if (loadingElement) {
                    loadingElement.parentElement.remove();
                }
                
                if (data.status === 'success') {
                    displayMessage(data.ai_response, 'ai');
                } else {
                    displayMessage('Sorry, I encountered an error. Please try again.', 'ai');
                }
                
                sendBtn.disabled = false;
                messageInput.focus();
            })
            .catch(error => {
                console.error('Error:', error);
                sendBtn.disabled = false;
                messageInput.focus();
            });
        }
        
        function displayMessage(text, sender, id = null) {
            const messageDiv = document.createElement('div');
            messageDiv.className = 'message ' + sender;
            if (id) messageDiv.id = id;
            
            const bubble = document.createElement('div');
            bubble.className = 'message-bubble';
            bubble.innerHTML = formatMessage(text);
            
            messageDiv.appendChild(bubble);
            messagesArea.appendChild(messageDiv);
            messagesArea.scrollTop = messagesArea.scrollHeight;
        }
        
        function formatMessage(text) {
            // Convert markdown-like formatting to HTML
            text = text.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
            text = text.replace(/\n/g, '<br>');
            return text;
        }
        
        function handleKeyPress(event) {
            if (event.key === 'Enter' && !event.shiftKey) {
                event.preventDefault();
                sendMessage();
            }
        }
        
        // Focus on load
        window.addEventListener('load', function() {
            messageInput.focus();
        });
    </script>
</body>
</html>
