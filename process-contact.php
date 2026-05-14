<?php
/**
 * Contact Form Processor
 * Handles validation, sanitization, and delivery of contact form submissions.
 */

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once 'config/security.php';
    
    // 0. Security Verification
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        echo json_encode(['status' => 'error', 'message' => 'Security validation failed.']);
        exit;
    }
    
    if (!empty($_POST['hp_phone_verify'])) {
        echo json_encode(['status' => 'error', 'message' => 'Spam detected.']);
        exit;
    }

    // 1. Sanitize Inputs
    $name     = filter_var($_POST['name'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);
    $email    = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $subject  = filter_var($_POST['subject'] ?? 'New Research Inquiry', FILTER_SANITIZE_SPECIAL_CHARS);
    $regarding = filter_var($_POST['regarding'] ?? 'General', FILTER_SANITIZE_SPECIAL_CHARS);
    $message  = filter_var($_POST['message'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS);

    // 2. Validation
    if (empty($name) || empty($email) || empty($message)) {
        echo json_encode(['status' => 'error', 'message' => 'Please fill in all required fields.']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid email address.']);
        exit;
    }

    // 3. Prepare Email
    require_once __DIR__ . '/inc/mailer_engine.php';
    $config = require __DIR__ . '/config/mail_config.php';

    $emailBody = "
        <div style='font-family: sans-serif; line-height: 1.6; color: #333;'>
            <h2 style='color: #D81B60;'>New Inquiry from R.S. Sanchita Platform</h2>
            <p><strong>Name:</strong> {$name}</p>
            <p><strong>Email:</strong> {$email}</p>
            <p><strong>Regarding:</strong> {$regarding}</p>
            <p><strong>Subject:</strong> {$subject}</p>
            <hr style='border: 0; border-top: 1px solid #eee;'>
            <p><strong>Message:</strong><br>{$message}</p>
        </div>
    ";

    $plainText = "New Inquiry\nName: {$name}\nEmail: {$email}\nRegarding: {$regarding}\nSubject: {$subject}\n\nMessage:\n{$message}";

    // 4. Save to Database
    require_once __DIR__ . '/config/db.php';
    try {
        $stmt = $pdo->prepare("INSERT INTO contact_submissions (name, email, subject, message) VALUES (?, ?, ?, ?)");
        $fullSubject = "[$regarding] $subject";
        $stmt->execute([$name, $email, $fullSubject, $message]);
    } catch (PDOException $e) {
        // Log error but continue with email
        error_log("DB Error: " . $e->getMessage());
    }

    // 5. Send Notification to Admin
    $result = send_mail($config['admin_email'], "Inquiry: {$subject} ({$name})", $emailBody, $plainText);

    // 5. Send Confirmation to User (Optional)
    if ($result['status'] === 'success') {
        $confirmBody = "
            <div style='font-family: sans-serif; line-height: 1.6; color: #333;'>
                <h2 style='color: #007B8A;'>Hello {$name},</h2>
                <p>Thank you for reaching out. We have received your inquiry regarding <strong>{$regarding}</strong>.</p>
                <p>A member of our team will review your message and get back to you shortly.</p>
                <hr style='border: 0; border-top: 1px solid #eee;'>
                <p style='font-size: 0.9em; color: #777;'>This is an automated confirmation. Please do not reply directly to this email.</p>
            </div>
        ";
        send_mail($email, "Thank you for contacting R.S. Sanchita", $confirmBody);
    }

    echo json_encode($result);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
}
