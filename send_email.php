<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verify the reCAPTCHA response    $recaptcha_secret = getenv('RECAPTCHA_SECRET_KEY');
    if ($recaptcha_secret === false || $recaptcha_secret === '') {
        http_response_code(503);
        error_log('RECAPTCHA_SECRET_KEY is not configured.');
        echo "The contact form is temporarily unavailable.";
        exit;
    }
    $recaptcha_response = $_POST['g-recaptcha-response'];    $verification_url = 'https://www.google.com/recaptcha/api/siteverify?' . http_build_query([
        'secret' => $recaptcha_secret,
        'response' => $recaptcha_response,
    ]);
    $response = @file_get_contents($verification_url);
    $response_keys = json_decode($response, true);

    if (!is_array($response_keys) || empty($response_keys["success"])) {
        echo "Please complete the CAPTCHA.";
    } else {
        // CAPTCHA verified, proceed with form processing
        $name = htmlspecialchars($_POST['name']);
        $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
        $message = htmlspecialchars($_POST['message']);

        // Email details
        $to = "contact@datainsightsolution.com";
        $subject = "New Contact Form Submission";
        $headers = "From: " . $email . "\r\n" .
                   "Reply-To: " . $email . "\r\n" .
                   "X-Mailer: PHP/" . phpversion();

        $body = "Name: $name\n";
        $body .= "Email: $email\n\n";
        $body .= "Message:\n$message\n";

        // Send the email
        if (mail($to, $subject, $body, $headers)) {
            echo "Thank you for your message. It has been sent.";
        } else {
            echo "Sorry, something went wrong. Please try again later.";
        }
    }
} else {
    echo "Invalid request.";
}
?>

