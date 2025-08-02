<?php
$page_title = "About Us"; // Or "About " . SITE_NAME;
require_once __DIR__ . '/src/templates/header.php';
?>

<div class="px-4 py-2 text-color-main">

    <!-- Hero Section: Our Vision for the Future -->
    <section class="mb-12 text-center py-12 md:py-20 card-bg rounded-lg shadow-xl">
        <div class="max-w-3xl mx-auto px-4">
            <h1 class="text-4xl md:text-5xl font-bold text-color-main mb-6">
                Decoding the Future, Today.
            </h1>
            <p class="text-lg md:text-xl text-color-muted leading-relaxed">
                We believe technology is more than just code and circuits; it's the engine driving human progress. At <?php echo htmlspecialchars(SITE_NAME); ?>, we're passionate about exploring the frontiers of innovation and sharing what's next.
            </p>
            <?php // Optional: You could add a subtle, abstract tech graphic/SVG here ?>
        </div>
    </section>

    <!-- Our Mission -->
    <section class="max-w-3xl mx-auto mb-12 prose dark:prose-invert lg:prose-lg">
        <h2 class="text-3xl font-semibold text-color-main border-b border-accent-cyan pb-2 mb-4">Our Mission</h2>
        <p>Our mission is simple: to demystify the world of advanced technologies and make insights into Cloud Computing, IoT, Blockchain, and Artificial Intelligence accessible to everyone. We strive to provide clear, concise, and timely news and analysis, helping you understand the trends and tools that are shaping our tomorrow.</p>
        <p>Every day, we curate and create articles designed to inform, inspire, and ignite curiosity about the technological advancements revolutionizing our world.</p>
    </section>

    <!-- Our Core Focus Areas -->
    <section class="max-w-3xl mx-auto mb-12 prose dark:prose-invert lg:prose-lg">
        <h2 class="text-3xl font-semibold text-color-main border-b border-accent-cyan pb-2 mb-4">Our Core Focus Areas</h2>
        <p>We delve deep into the technologies that matter most:</p>
        <ul>
            <li><strong>Cloud Computing:</strong> Exploring the infrastructure, platforms, and services powering the digital age.</li>
            <li><strong>Internet of Things (IoT):</strong> Uncovering how interconnected devices are transforming industries and daily life.</li>
            <li><strong>Blockchain:</strong> Demystifying distributed ledger technology and its potential beyond cryptocurrencies.</li>
            <li><strong>Artificial Intelligence (AI):</strong> Tracking the advancements in machine learning, neural networks, and intelligent automation.</li>
        </ul>
        <p>As technology evolves, so will our coverage. We are committed to staying at the forefront and expanding our focus to new and emerging fields that promise to redefine our future.</p>
    </section>

 <!--The Team / The Founder
    <section class="max-w-3xl mx-auto mb-12 prose dark:prose-invert lg:prose-lg">
        
        
    </section>   -->

    <!-- Our Commitment to Quality/Accuracy -->
    <section class="max-w-3xl mx-auto mb-12 prose dark:prose-invert lg:prose-lg">
        <h2 class="text-3xl font-semibold text-color-main border-b border-accent-cyan pb-2 mb-4">Our Commitment</h2>
        <p>We are dedicated to providing information that is not only timely but also well-researched and clearly presented. While the world of technology moves fast, we prioritize accuracy and aim to offer a balanced perspective on new developments.</p>
        <p>Your trust is important to us, and we are constantly working to improve and ensure <?php echo htmlspecialchars(SITE_NAME); ?> is a reliable source for your tech news.</p>
    </section>

    <!-- Join the Conversation / Get in Touch -->
    <section class="max-w-3xl mx-auto text-center mb-12">
        <h2 class="text-3xl font-semibold text-color-main mb-6">
            Connect With Us
        </h2>
        <p class="text-lg text-color-muted mb-6">
            Have questions, feedback, or a news tip? We'd love to hear from you!
        </p>
        <a href="<?php echo SITE_URL; ?>/contact.php"
           class="inline-block bg-accent-blue text-white font-semibold px-8 py-3 rounded-md hover:bg-blue-700 transition-colors text-lg mb-4">
            Contact Us
        </a>
        <p class="text-color-muted">
            You can also follow us on our social media channels for more updates and discussions.
        </p>
        
    </section>

</div>

<?php
require_once __DIR__ . '/src/templates/footer.php';
?>