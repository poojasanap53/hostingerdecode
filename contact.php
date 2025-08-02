<?php
$page_title = "Contact Us";
require_once __DIR__ . '/src/config.php'; // Defines SITE_URL
require_once __DIR__ . '/src/functions.php'; // For get_db_connection()
require_once __DIR__ . '/src/templates/header.php';

// Social Media Links - Define them for this page.
// REPLACE # with your actual URLs. Links with # will not be displayed.
$page_social_media_links = [

    'Twitter' => 'https://twitter.com/yourusername',
    'LinkedIn' => 'https://linkedin.com/in/yourusername',
    // 'Instagram' => 'https://instagram.com/yourusername',
    // Example: 'GitHub' => 'https://github.com/yourusername',
];


$form_message_text = '';
$form_error = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // ... (Sanitization and validation as before) ...
    $name = trim(filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING));
    $email = trim(filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL));
    $subject = trim(filter_input(INPUT_POST, 'subject', FILTER_SANITIZE_STRING));
    $message_content = trim(filter_input(INPUT_POST, 'message', FILTER_SANITIZE_STRING));

    if (empty($name) || empty($email) || empty($subject) || empty($message_content)) {
        $form_message_text = "Please fill out all required fields.";
        $form_error = true;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $form_message_text = "Please enter a valid email address.";
        $form_error = true;
    } else {
        $conn = get_db_connection();
        if ($conn) {
            $ip_address = $_SERVER['REMOTE_ADDR'] ?? null;
            $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message, ip_address, submitted_at) VALUES (?, ?, ?, ?, ?, NOW())");
            
            if ($stmt) {
                $stmt->bind_param("sssss", $name, $email, $subject, $message_content, $ip_address);
                if ($stmt->execute()) {
                    $form_message_text = "Thank you! Your message has been received and saved.";
                    $_POST = []; // Clear form data

                    // --- EMAIL NOTIFICATION TO ADMIN ---
                    $admin_email = "sanappooja777@gmail.com"; // << REPLACE THIS
                    $notification_subject = "New Contact Form Submission: " . htmlspecialchars($subject);
                    
                    $notification_body = "You have received a new message from your website contact form.\n\n";
                    $notification_body .= "Name: " . htmlspecialchars($name) . "\n";
                    $notification_body .= "Email: " . htmlspecialchars($email) . "\n";
                    $notification_body .= "Subject: " . htmlspecialchars($subject) . "\n";
                    $notification_body .= "Message:\n" . htmlspecialchars($message_content) . "\n\n";
                    $notification_body .= "Submitted on: " . date("Y-m-d H:i:s") . "\n";
                    $notification_body .= "IP Address: " . htmlspecialchars($ip_address) . "\n";

                    // Set a "From" address that is likely to be accepted by your server/relay
                    // Using a generic from like webmaster@yourdomain.com is common
                    $site_domain = str_replace(['http://', 'https://', 'www.'], '', rtrim(SITE_URL, '/'));
                    $headers = "From: noreply@" . $site_domain . "\r\n"; // Example: noreply@thefuturedecode
                    $headers .= "Reply-To: " . htmlspecialchars($email) . "\r\n"; // So you can reply directly to the user
                    $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
                    $headers .= "MIME-Version: 1.0\r\n";
                    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

                    // // Attempt to send the email
                    // if (mail($admin_email, $notification_subject, $notification_body, $headers)) {
                    //     // Email sent successfully (or at least PHP handed it off)
                    //     // No need to add another message to user, they already got the "saved" message.
                    //     error_log("Contact form email notification sent to " . $admin_email);
                    // } else {
                    //     // Email sending failed
                    //     error_log("Failed to send contact form email notification to " . $admin_email . ". Check mail server configuration.");
                    //     // Optionally, add to $form_message_text if you want to inform user email failed but was saved.
                    //     // $form_message_text .= " (Admin notification email failed to send.)";
                    // }
                    // // --- END OF EMAIL NOTIFICATION ---

                } else {
                    $form_message_text = "Sorry, there was an error saving your message. Please try again later.";
                    $form_error = true;
                    error_log("Contact Form DB Insert Error: " . $stmt->error);
                }
                $stmt->close();
            } else {
                $form_message_text = "Sorry, there was an error preparing your message. Please try again later.";
                $form_error = true;
                error_log("Contact Form DB Prepare Error: " . $conn->error);
            }
            // $conn->close();
        } else {
            $form_message_text = "Sorry, could not connect to process your message. Please try again later.";
            $form_error = true;
            error_log("Contact Form DB Connection Error in contact.php");
        }
    }
}

?>

<div class="px-4 py-16 text-color-main">
    <header class="category-page-header border-b-2 border-accent-cyan pb-4 mb-8 text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-color-main">
            Get In Touch
        </h1>
        <p class="text-lg text-color-muted mt-2">
            We'd love to hear from you! Whether you have a question, feedback, a news tip, or just want to say hello.
        </p>
    </header>

    <div class="max-w-3xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-start">

            <!-- Contact Information -->
            <section class="contact-info space-y-6 card-bg p-6 rounded-lg shadow-lg">
                <div>
                    <h2 class="text-2xl font-semibold text-color-main mb-3">Contact Information</h2>
                    <p class="text-color-muted mb-4">
                        Reach out directly through the following channels or use the form on the right.
                    </p>
                </div>

                <!-- Email Address -->
                <div class="flex items-start space-x-3">
                    <svg class="w-6 h-6 text-accent-cyan flex-shrink-0 mt-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" /></svg>
                    <div>
                        <h3 class="font-semibold text-color-main">Email Us</h3>
                        <a href="mailto:contact@yourdomain.com" class="text-accent-blue hover:underline"> <?php /* REPLACE with your actual email */ ?>
                            contact@yourdomain.com
                        </a>
                        <p class="text-xs text-color-muted">For inquiries, feedback, and news tips.</p>
                    </div>
                </div>

                <!-- Social Media Handles -->
                <div class="pt-4 mt-4 border-t border-color-default">
                    <h3 class="font-semibold text-color-main mb-3">Follow Us</h3>
                    <div class="flex flex-wrap gap-2">
                        <?php
                        foreach ($page_social_media_links as $name => $url):
                            if ($url !== '#' && !empty($url)): // Only display if URL is not the placeholder and not empty
                        ?>
                            <a href="<?php echo htmlspecialchars($url); ?>" target="_blank" rel="noopener noreferrer"
                               class="text-color-muted hover:text-accent-blue p-2 rounded-full hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors"
                               title="Follow us on <?php echo htmlspecialchars($name); ?>">
                                <span class="sr-only"><?php echo htmlspecialchars($name); ?></span>
                                <?php
                                // Reusing SVG icons
                                
                                if ($name === 'Twitter') echo '<svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-.422.724-.665 1.634-.665 2.603 0 1.707.87 3.215 2.185 4.097-.807-.026-1.566-.247-2.229-.616v.065c0 2.386 1.699 4.375 3.946 4.827-.413.111-.849.171-1.296.171-.316 0-.623-.031-.922-.086.631 1.953 2.445 3.377 4.604 3.417-1.686 1.322-3.809 2.108-6.115 2.108-.398 0-.79-.023-1.175-.068 2.189 1.397 4.796 2.212 7.625 2.212 9.149 0 14.157-7.507 13.849-14.315.974-.699 1.797-1.573 2.459-2.557z"/></svg>';
                                if ($name === 'LinkedIn') echo '<svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M4.98 3.5c0 1.381-1.11 2.5-2.48 2.5s-2.48-1.119-2.48-2.5c0-1.38 1.11-2.5 2.48-2.5s2.48 1.12 2.48 2.5zm.02 4.5h-5v16h5v-16zm7.982 0h-4.968v16h4.969v-8.399c0-4.67 6.029-5.052 6.029 0v8.399h4.988v-10.131c0-7.88-8.922-7.594-11.018-3.714v-2.155z"/></svg>';
                         
                                ?>
                            </a>
                        <?php
                            endif;
                        endforeach;
                        ?>
                    </div>
                </div>
                <!-- END Social Media Handles -->

            </section>

            <!-- Contact Form -->
            <section class="contact-form card-bg p-6 rounded-lg shadow-lg">
                <h2 class="text-2xl font-semibold text-color-main mb-5">Send Us a Message</h2>
                <?php if (!empty($form_message_text)): ?>
                    <div class="mb-4 p-3 rounded-md <?php echo $form_error ? 'bg-red-100 dark:bg-red-900 border border-red-300 dark:border-red-700 text-red-700 dark:text-red-200' : 'bg-green-100 dark:bg-green-900 border border-green-300 dark:border-green-700 text-green-700 dark:text-green-200'; ?>">
                        <?php echo htmlspecialchars($form_message_text); ?>
                    </div>
                <?php endif; ?>
                <form action="<?php echo htmlspecialchars(SITE_URL . '/contact.php'); ?>" method="POST" class="space-y-5">
                    <div><label for="name" class="block text-sm font-medium text-color-muted mb-1">Full Name</label><input type="text" name="name" id="name" required value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" class="form-input w-full px-3 py-2 border border-color-default rounded-md focus:ring-accent-blue focus:border-accent-blue bg-transparent"></div>
                    <div><label for="email" class="block text-sm font-medium text-color-muted mb-1">Email Address</label><input type="email" name="email" id="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" class="form-input w-full px-3 py-2 border border-color-default rounded-md focus:ring-accent-blue focus:border-accent-blue bg-transparent"></div>
                    <div><label for="subject" class="block text-sm font-medium text-color-muted mb-1">Subject</label><input type="text" name="subject" id="subject" required value="<?php echo htmlspecialchars($_POST['subject'] ?? ''); ?>" class="form-input w-full px-3 py-2 border border-color-default rounded-md focus:ring-accent-blue focus:border-accent-blue bg-transparent"></div>
                    <div><label for="message" class="block text-sm font-medium text-color-muted mb-1">Message</label><textarea name="message" id="message" rows="5" required class="form-textarea w-full px-3 py-2 border border-color-default rounded-md focus:ring-accent-blue focus:border-accent-blue bg-transparent"><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea></div>
                    <div><button type="submit" class="w-full bg-accent-blue text-white font-semibold px-6 py-3 rounded-md hover:bg-blue-700 transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-accent-blue dark:focus:ring-offset-primary-dark">Send Message</button></div>
                </form>
            </section>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/src/templates/footer.php';
?>