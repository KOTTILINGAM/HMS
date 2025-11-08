<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Messenger Setup Info</title>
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
            padding: 40px 20px;
        }
        .container-custom {
            max-width: 900px;
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        h1 {
            color: #3931af;
            margin-bottom: 30px;
            text-align: center;
        }
        .feature-card {
            background: #f8f9fa;
            border-left: 4px solid #3931af;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .feature-card:hover {
            box-shadow: 0 4px 12px rgba(57, 49, 175, 0.1);
            transform: translateX(5px);
        }
        .feature-card h4 {
            color: #3931af;
            margin-bottom: 10px;
        }
        .btn-setup {
            background: linear-gradient(135deg, #3931af, #342ac1);
            color: white;
            padding: 12px 30px;
            border-radius: 25px;
            text-decoration: none;
            display: inline-block;
            margin: 10px 5px;
            transition: all 0.3s;
            font-weight: 600;
        }
        .btn-setup:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 15px rgba(57, 49, 175, 0.3);
            text-decoration: none;
            color: white;
        }
        .setup-steps {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 20px;
            border-radius: 8px;
            margin: 30px 0;
        }
        .step {
            margin-bottom: 15px;
            padding-left: 30px;
            position: relative;
        }
        .step::before {
            content: attr(data-step);
            position: absolute;
            left: 0;
            background: #3931af;
            color: white;
            width: 25px;
            height: 25px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 12px;
        }
        .code-block {
            background: #2d2d2d;
            color: #f8f8f2;
            padding: 15px;
            border-radius: 8px;
            overflow-x: auto;
            margin: 15px 0;
            font-family: 'Courier New', monospace;
            font-size: 12px;
        }
        .success-badge {
            background: #28a745;
            color: white;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 12px;
            margin-left: 10px;
        }
        .alert-info-custom {
            background: #e3f2fd;
            border-left: 4px solid #2196f3;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container-custom">
        <h1><i class="fa fa-robot"></i> AI Assistant Messenger Setup</h1>
        
        <div class="alert-info-custom">
            <h4>🎉 Welcome!</h4>
            <p>Your AI Assistant Messenger has been successfully installed! Follow the steps below to get started.</p>
        </div>
        
        <h2 style="color: #3931af; margin-top: 30px; margin-bottom: 20px;">
            <i class="fa fa-check-circle"></i> Installation Status
        </h2>
        
        <div class="feature-card">
            <h4>✅ Files Created</h4>
            <ul>
                <li><strong>ai-messenger.php</strong> - Main messenger application</li>
                <li><strong>ai-messenger-setup.sql</strong> - Database schema</li>
                <li><strong>setup-messenger.php</strong> - Auto-setup tool</li>
                <li><strong>AI-MESSENGER-README.md</strong> - Full documentation</li>
                <li><strong>SETUP-INSTRUCTIONS.txt</strong> - Quick start guide</li>
            </ul>
        </div>
        
        <h2 style="color: #3931af; margin-top: 30px; margin-bottom: 20px;">
            <i class="fa fa-cog"></i> Setup Instructions
        </h2>
        
        <div class="setup-steps">
            <div class="step" data-step="1">
                <strong>Create Database Table</strong>
                <p>Click the button below to automatically create the database table:</p>
                <a href="setup-messenger.php" class="btn-setup" target="_blank">
                    <i class="fa fa-database"></i> Create Database Table
                </a>
            </div>
            
            <div class="step" data-step="2">
                <strong>Verify Installation</strong>
                <p>After creating the table, access the messenger:</p>
                <a href="ai-messenger.php" class="btn-setup" target="_blank">
                    <i class="fa fa-comments"></i> Open AI Messenger
                </a>
            </div>
            
            <div class="step" data-step="3">
                <strong>Optional: Add to Navigation</strong>
                <p>Add links to your existing pages (admin-panel.php, doctor-panel.php, index.php)</p>
                <div class="code-block">&lt;a href="ai-messenger.php"&gt;
  &lt;i class="fa fa-comments-o"&gt;&lt;/i&gt; AI Assistant
&lt;/a&gt;</div>
            </div>
        </div>
        
        <h2 style="color: #3931af; margin-top: 30px; margin-bottom: 20px;">
            <i class="fa fa-lightbulb"></i> Features
        </h2>
        
        <div class="feature-card">
            <h4>🤖 AI Intelligence</h4>
            <p>Natural language processing to answer questions about appointments, doctors, prescriptions, and hospital info.</p>
        </div>
        
        <div class="feature-card">
            <h4>💾 Message History</h4>
            <p>All conversations are saved in the database for future reference and analytics.</p>
        </div>
        
        <div class="feature-card">
            <h4>📱 Responsive Design</h4>
            <p>Works perfectly on desktop, tablet, and mobile devices with a modern UI.</p>
        </div>
        
        <div class="feature-card">
            <h4>🔒 Secure</h4>
            <p>Built with XSS protection, SQL injection prevention, and session-based authentication.</p>
        </div>
        
        <div class="feature-card">
            <h4>⚡ Real-time</h4>
            <p>Instant AI responses with smooth animations and professional user experience.</p>
        </div>
        
        <div class="feature-card">
            <h4>🎨 Customizable</h4>
            <p>Easy to customize AI responses, colors, and add new question categories.</p>
        </div>
        
        <h2 style="color: #3931af; margin-top: 30px; margin-bottom: 20px;">
            <i class="fa fa-question-circle"></i> Example Queries
        </h2>
        
        <div class="row">
            <div class="col-md-6">
                <h5 style="color: #3931af;">Patient Questions:</h5>
                <ul class="list-unstyled">
                    <li>✓ "How do I book an appointment?"</li>
                    <li>✓ "What are your working hours?"</li>
                    <li>✓ "How much is a consultation?"</li>
                    <li>✓ "Can I reschedule my appointment?"</li>
                    <li>✓ "How do I view my prescription?"</li>
                </ul>
            </div>
            <div class="col-md-6">
                <h5 style="color: #3931af;">Doctor Questions:</h5>
                <ul class="list-unstyled">
                    <li>✓ "Who are the other doctors?"</li>
                    <li>✓ "What's your contact information?"</li>
                    <li>✓ "What specializations do you offer?"</li>
                    <li>✓ "How do I write prescriptions?"</li>
                    <li>✓ "What are the patient consultation fees?"</li>
                </ul>
            </div>
        </div>
        
        <h2 style="color: #3931af; margin-top: 30px; margin-bottom: 20px;">
            <i class="fa fa-book"></i> Documentation
        </h2>
        
        <div class="feature-card">
            <p>For detailed documentation and advanced customization, check these files:</p>
            <ul>
                <li><strong>AI-MESSENGER-README.md</strong> - Complete feature guide and customization options</li>
                <li><strong>SETUP-INSTRUCTIONS.txt</strong> - Quick reference guide</li>
                <li><strong>ai-messenger-setup.sql</strong> - Database schema details</li>
            </ul>
        </div>
        
        <h2 style="color: #3931af; margin-top: 30px; margin-bottom: 20px;">
            <i class="fa fa-bolt"></i> Quick Actions
        </h2>
        
        <div style="text-align: center; margin: 30px 0;">
            <a href="setup-messenger.php" class="btn-setup" style="font-size: 16px;">
                <i class="fa fa-play-circle"></i> Start Setup
            </a>
            <a href="ai-messenger.php" class="btn-setup" style="font-size: 16px;">
                <i class="fa fa-comments"></i> Open Messenger
            </a>
            <a href="AI-MESSENGER-README.md" class="btn-setup" style="font-size: 16px;" download>
                <i class="fa fa-download"></i> Download Docs
            </a>
        </div>
        
        <div class="alert-info-custom" style="margin-top: 30px;">
            <h5>📞 Need Help?</h5>
            <p>
                <strong>Hospital Contact:</strong><br>
                📱 Phone: +91 7200517666<br>
                📧 Email: info@globalhospitals.com<br>
                🏥 Hours: Monday - Saturday, 8 AM - 10 PM
            </p>
        </div>
        
        <footer style="text-align: center; margin-top: 40px; padding-top: 20px; border-top: 1px solid #eee; color: #999;">
            <p>AI Assistant Messenger v1.0 | Global Hospitals Management System | © 2025</p>
        </footer>
    </div>
</body>
</html>
