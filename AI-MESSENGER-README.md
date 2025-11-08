# 🤖 AI Assistant Messenger - Installation & Usage Guide

## Overview
The AI Assistant Messenger is an intelligent chatbot system for your Hospital Management System that helps patients and doctors with:
- 📅 Appointment booking and management
- 👨‍⚕️ Doctor information and specializations
- 💊 Prescription details
- 🏥 Hospital information
- 📞 Contact details and hours
- 💬 General health queries

---

## 📋 Installation Steps

### Step 1: Create Database Table
Run the following SQL query in phpMyAdmin or MySQL command line:

```sql
CREATE TABLE IF NOT EXISTS `ai_messenger_logs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` VARCHAR(255) NOT NULL,
  `user_type` VARCHAR(50) NOT NULL COMMENT 'patient, doctor, guest',
  `message` LONGTEXT NOT NULL,
  `sender` VARCHAR(50) NOT NULL COMMENT 'user or ai',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_user_id` (`user_id`),
  INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

**Alternative:** Use the included `ai-messenger-setup.sql` file:
```bash
mysql -u root -p myhmsdb < ai-messenger-setup.sql
```

### Step 2: Files Added
- ✅ `ai-messenger.php` - Main messenger interface and AI logic

### Step 3: Access the Messenger
- **Patients:** http://localhost/hms/ai-messenger.php (after login)
- **Doctors:** http://localhost/hms/ai-messenger.php (after login)
- **Guests:** http://localhost/hms/ai-messenger.php (no login required)

---

## 🎯 Features

### 1. Smart Query Recognition
The AI understands and responds to queries about:

| Query Type | Example | Response |
|-----------|---------|----------|
| **Appointments** | "How do I book?" | Complete appointment booking guide |
| **Doctors** | "Who are your doctors?" | List of specializations and doctors |
| **Prescriptions** | "View my medicines" | Prescription access instructions |
| **Contact** | "What's your phone?" | +91 7200517666 and other details |
| **Hours** | "When are you open?" | Operating hours: Mon-Sat 8AM-10PM |
| **Fees** | "How much do consultations cost?" | Fee structure and payment methods |

### 2. Message History
- All conversations are saved to the database
- Users can view their chat history
- Messages are linked to user ID and type (patient/doctor/guest)

### 3. User-Friendly Interface
- Clean, modern UI with gradient design
- Emoji support for better readability
- Suggested quick replies
- Real-time message updates
- Responsive design (mobile & desktop)

### 4. Security
- XSS protection with `htmlspecialchars()`
- SQL injection prevention with `mysqli_real_escape_string()`
- Session-based user authentication
- Data validation on both client and server

---

## 💻 Usage Examples

### Patient Asking About Appointments
```
Patient: "How do I book an appointment?"

AI Response:
📅 **How to Book an Appointment:**

1. Log in to your patient portal
2. Click 'Book Appointment' on the dashboard
3. Select your preferred specialization
4. Choose your doctor
5. Pick an available date and time
6. Confirm your booking

Our team will send you a confirmation via email. Need more help?
```

### Doctor Looking for Contact Info
```
Doctor: "What's the hospital contact?"

AI Response:
☎️ **Contact Us:**

📱 Mobile: +91 7200517666
📧 Email: info@globalhospitals.com
🏥 Hospital: Global Hospitals
⏰ Timing: Monday - Saturday, 8 AM - 10 PM

You can also use this messenger anytime for quick questions!
```

### Patient with Health Query
```
Patient: "I have a fever, what should I do?"

AI Response:
🏥 **Health Inquiry:**

For medical advice regarding symptoms or health conditions, 
please consult with one of our qualified doctors.

**Quick Tips:**
• Drink plenty of water
• Get adequate rest
• Maintain a healthy diet
• Exercise regularly

If symptoms persist, book an appointment with a specialist.
Emergency? Call: +91 7200517666
```

---

## 🔧 Customization

### Add More AI Responses
Edit `ai-messenger.php` and modify the `generateAIResponse()` function:

```php
// Example: Add response for "billing" queries
if (strpos($message_lower, 'billing') !== false) {
    return "💳 **Billing Information:**\n\n...your response here...";
}
```

### Change Hospital Contact Details
Update these lines in `ai-messenger.php`:
```php
// Line ~195
📱 Mobile: +91 7200517666
📧 Email: info@globalhospitals.com
```

### Customize Colors & Styling
Edit the CSS in the `<style>` section:
```css
/* Change primary color */
.messenger-header {
    background: linear-gradient(135deg, #YOUR_COLOR1 0%, #YOUR_COLOR2 100%);
}
```

---

## 📊 Database Schema

**Table: `ai_messenger_logs`**

| Column | Type | Description |
|--------|------|-------------|
| `id` | INT | Primary key, auto-increment |
| `user_id` | VARCHAR(255) | Patient ID, Doctor name, or Guest ID |
| `user_type` | VARCHAR(50) | 'patient', 'doctor', or 'guest' |
| `message` | LONGTEXT | Message content (user query or AI response) |
| `sender` | VARCHAR(50) | 'user' or 'ai' (who sent the message) |
| `created_at` | DATETIME | Timestamp of message creation |

---

## 🚀 Integration with Existing Pages

### Add Link to Patient Dashboard (admin-panel.php)
```html
<li class="nav-item">
    <a class="nav-link" href="ai-messenger.php">
        <i class="fa fa-comments-o"></i> AI Assistant
    </a>
</li>
```

### Add Link to Doctor Dashboard (doctor-panel.php)
```html
<li class="nav-item">
    <a class="nav-link" href="ai-messenger.php">
        <i class="fa fa-comments-o"></i> AI Assistant
    </a>
</li>
```

### Add Link to Index Page (index.php)
```html
<a class="nav-link" href="ai-messenger.php">
    <i class="fa fa-comments-o"></i> Chat with AI
</a>
```

---

## 🐛 Troubleshooting

### Issue: Database connection error
**Solution:** Check that `myhmsdb` database exists and credentials in `ai-messenger.php` match your setup

### Issue: Messages not saving
**Solution:** Ensure the `ai_messenger_logs` table exists in your database

### Issue: AI not responding
**Solution:** Check browser console for JavaScript errors and ensure AJAX requests are working

### Issue: Styling issues
**Solution:** Clear browser cache (Ctrl+F5 or Cmd+Shift+R) and check that Bootstrap CDN is accessible

---

## 📱 Mobile Optimization
The messenger is fully responsive and works on:
- ✅ Desktop (Chrome, Firefox, Safari, Edge)
- ✅ Tablet (iPad, Android tablets)
- ✅ Mobile (iOS, Android)

---

## 🔐 Security Notes
- Always validate user input on the server
- Use prepared statements for production (current version uses `mysqli_real_escape_string()`)
- Keep session variables secure
- Regularly backup the `ai_messenger_logs` table

---

## 📞 Support
For issues or feature requests:
- **Phone:** +91 7200517666
- **Email:** info@globalhospitals.com

---

## 📄 License
This AI Assistant Messenger is part of the Hospital Management System.
All rights reserved © 2025 Global Hospitals

---

**Version:** 1.0
**Last Updated:** November 7, 2025
**Status:** ✅ Production Ready
