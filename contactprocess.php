<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = htmlspecialchars($_POST['name']);
    $email   = htmlspecialchars($_POST['email']);
    $phone   = htmlspecialchars($_POST['phone']);
    $subject = htmlspecialchars($_POST['subject']);
    $message = htmlspecialchars($_POST['message']);

    // -----------------------------
    // Admin Email Notification
    // -----------------------------
    $adminEmail = "muzzamilmunir@gmail.com"; 
    $adminSubject = "New Contact Form Message: $subject";

    $adminHeaders  = "From: $name <$email>\r\n";
    $adminHeaders .= "Reply-To: $email\r\n";
    $adminHeaders .= "Content-Type: text/html; charset=UTF-8\r\n";

    $adminBody = "
      <h3>New Contact Form Message</h3>
      <p><strong>Name:</strong> $name</p>
      <p><strong>Email:</strong> $email</p>
      <p><strong>Phone:</strong> $phone</p>
      <p><strong>Subject:</strong> $subject</p>
      <p><strong>Message:</strong><br>$message</p>
    ";

    // -----------------------------
    // User Confirmation Email
    // -----------------------------
    $userSubject = "Thank you for contacting Lifeline Hospital";
    $userHeaders  = "From: Lifeline Hospital <$adminEmail>\r\n";
    $userHeaders .= "Reply-To: $adminEmail\r\n";
    $userHeaders .= "Content-Type: text/html; charset=UTF-8\r\n";

    $userBody = "
      <h3>Dear $name,</h3>
      <p>Thank you for reaching out to Lifeline Hospital.</p>
      <p>We have received your message and our team will contact you soon.</p>
      <p><strong>Your message summary:</strong></p>
      <p>Subject: $subject</p>
      <p>Message: $message</p>
      <br>
      <p>Best Regards,<br>Lifeline Hospital Team</p>
    ";

    // -----------------------------
    // Send Emails
    // -----------------------------
    $adminMail = mail($adminEmail, $adminSubject, $adminBody, $adminHeaders);
    $userMail  = mail($email, $userSubject, $userBody, $userHeaders);

    if ($adminMail && $userMail) {
        echo "<script>alert('Your message has been sent successfully! A confirmation email has been sent to you.'); window.location.href='contact.php';</script>";
    } else {
        echo "<script>alert('Failed to send message. Please try again later.'); window.location.href='contact.php';</script>";
    }
}
?>
