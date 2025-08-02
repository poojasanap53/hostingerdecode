<?php
$page_title = "Privacy Policy"; // Set the page title
require_once __DIR__ . '/src/templates/header.php'; // Include header
?>

<div class="px-4 py-2 space-y-12 text-color-main prose dark:prose-invert max-w-3xl mx-auto">
    <header class="category-page-header border-b-2 border-accent-cyan pb-4 mb-8 py-16">
        <h1 class="text-4xl font-bold text-color-main">
            <?php echo $page_title; ?>
        </h1>
        <p class="text-color-muted text-sm mt-1">Last updated: <?php echo date("F j, Y"); ?></p>
    </header>

    <section>
        <h2>1. Introduction</h2>
        <p>Welcome to <?php echo htmlspecialchars(SITE_NAME); ?> ("us", "we", or "our"). We are committed to protecting your personal information and your right to privacy. If you have any questions or concerns about this privacy notice, or our practices with regards to your personal information, please contact us.</p>
        <p>This privacy notice describes how we might use your information if you visit our website at <?php echo htmlspecialchars(SITE_URL); ?> (the "Website").</p>
    </section>

    <section>
        <h2>2. Information We Collect</h2>
        <p>We may collect personal information that you voluntarily provide to us when you express an interest in obtaining information about us or our articles, when you participate in activities on the Website (such as posting comments, if applicable) or otherwise when you contact us.</p>
        <p>The personal information that we collect depends on the context of your interactions with us and the Website, the choices you make and the products and features you use. The personal information we collect may include the following:</p>
        <br>

        <ul>
            <li><strong>Information automatically collected:</strong> We may automatically collect certain information when you visit, use or navigate the Website. This information does not reveal your specific identity (like your name or contact information) but may include device and usage information, such as your IP address, browser and device characteristics, operating system, language preferences, referring URLs, device name, country, location, information about how and when you use our Website and other technical information. This information is primarily needed to maintain the security and operation of our Website, and for our internal analytics and reporting purposes.</li>
        </ul>
        <br>
        <p>Like many businesses, we also collect information through cookies and similar technologies. You can find out more about this in our Cookie Policy (if applicable, create a separate Cookie Policy page).</p>
    </section>

    <section>
        <h2>3. How We Use Your Information</h2>
        <p>We use personal information collected via our Website for a variety of business purposes described below. We process your personal information for these purposes in reliance on our legitimate business interests, in order to enter into or perform a contract with you, with your consent, and/or for compliance with our legal obligations. We indicate the specific processing grounds we rely on next to each purpose listed below.</p>
        <p>We use the information we collect or receive:</p>
        <ul class="list-disc p-4">
            <li>To send administrative information to you.</li>
            <li>To protect our Services.</li>
            <li>To enforce our terms, conditions and policies for business purposes, to comply with legal and regulatory requirements or in connection with our contract.</li>
            <li>To respond to legal requests and prevent harm.</li>
            <li>For other Business Purposes. We may use your information for other Business Purposes, such as data analysis, identifying usage trends, determining the effectiveness of our promotional campaigns and to evaluate and improve our Website, products, marketing and your experience.</li>
        </ul>
    </section>

    <section>
        <h2>4. Will Your Information Be Shared With Anyone?</h2>
        <p>We only share information with your consent, to comply with laws, to provide you with services, to protect your rights, or to fulfill business obligations.</p>
        <p>We may need to share your personal information in the following situations: Business Transfers, Affiliates, Business Partners (if applicable).</p>
    </section>

    <section>
        <h2>5. How Long Do We Keep Your Information?</h2>
        <p>We will only keep your personal information for as long as it is necessary for the purposes set out in this privacy notice, unless a longer retention period is required or permitted by law (such as tax, accounting or other legal requirements).</p>
    </section>

    <section>
        <h2>6. How Do We Keep Your Information Safe?</h2>
        <p>We aim to protect your personal information through a system of organizational and technical security measures. However, despite our safeguards and efforts to secure your information, no electronic transmission over the Internet or information storage technology can be guaranteed to be 100% secure.</p>
    </section>

    <section>
        <h2>7. Do We Collect Information From Minors?</h2>
        <p>We do not knowingly solicit data from or market to children under 18 years of age. By using the Website, you represent that you are at least 18 or that you are the parent or guardian of such a minor and consent to such minor dependent’s use of the Website.</p>
    </section>

    <section>
        <h2>8. What Are Your Privacy Rights?</h2>
        <p>In some regions (like the European Economic Area and the UK), you have certain rights under applicable data protection laws. These may include the right (i) to request access and obtain a copy of your personal information, (ii) to request rectification or erasure; (iii) to restrict the processing of your personal information; and (iv) if applicable, to data portability. In certain circumstances, you may also have the right to object to the processing of your personal information.</p>
        <p>If you are a resident in California, you are granted specific privacy rights regarding access to your personal information (CCPA).</p>
    </section>

    <section>
        <h2>9. Controls for Do-Not-Track Features</h2>
        <p>Most web browsers and some mobile operating systems and mobile applications include a Do-Not-Track ("DNT") feature or setting you can activate to signal your privacy preference not to have data about your online browsing activities monitored and collected. At this stage no uniform technology standard for recognizing and implementing DNT signals has been finalized. As such, we do not currently respond to DNT browser signals or any other mechanism that automatically communicates your choice not to be tracked online.</p>
    </section>

    <section>
        <h2>10. Updates to This Notice</h2>
        <p>We may update this privacy notice from time to time. The updated version will be indicated by an updated "Last updated" date and the updated version will be effective as soon as it is accessible. We encourage you to review this privacy notice frequently to be informed of how we are protecting your information.</p>
    </section>

    <section>
        <h2>11. How Can You Contact Us About This Notice?</h2>
        <p>If you have questions or comments about this notice, you may email us at admin@thefuturedecode.com</p>
        
    </section>
</div>

<?php
require_once __DIR__ . '/src/templates/footer.php'; // Include footer
?>