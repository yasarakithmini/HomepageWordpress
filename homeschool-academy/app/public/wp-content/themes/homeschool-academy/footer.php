<!-- Call to Action Section -->
<section class="cta-section">
    <div class="cta-content">
        <h2 class="cta-title">Ready to start your child's journey?</h2>
        <div class="cta-buttons">
            <a href="#" class="cta-btn-enroll">Enroll Now</a>
            <a href="#" class="cta-btn-call">Book a Call</a>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="site-footer">
    <div class="footer-container">
        <!-- Decorative Element - Right Side Corner -->
        <div class="footer-decorative">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/design7.png" alt="Decorative Element" class="footer-decorative-img">
        </div>
        
        <div class="footer-logo-section">
            <?php if (has_custom_logo()) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.png" alt="<?php bloginfo('name'); ?>" class="footer-logo">
            <?php endif; ?>
        </div>
        
        <div class="footer-column">
            <h4 class="footer-heading">Homeschool</h4>
            <ul class="footer-links">
                <li><a href="#">Why Homeschool</a></li>
                <li><a href="#">Work With Us</a></li>
                <li><a href="#">Contact Us</a></li>
                <li><a href="#">Workshop Login</a></li>
            </ul>
        </div>
        
        <div class="footer-column">
            <h4 class="footer-heading">Program & pricing</h4>
            <ul class="footer-links">
                <li><a href="#">Join Today</a></li>
                <li><a href="#">Programs & Pricing</a></li>
                <li><a href="#">Family Membership</a></li>
                <li><a href="#">FAQs</a></li>
            </ul>
        </div>
        
        <div class="footer-column">
            <h4 class="footer-heading">Get in touch</h4>
            <ul class="footer-contact">
                <li>Call: 1800-ACADEMY</li>
                <li>Hours: Mon-Fri 9:00AM - 5:00PM</li>
            </ul>
        </div>
    </div>
    
    <!-- Separator Line -->
    <div class="footer-separator"></div>
    
    <div class="footer-disclaimer">
        <p><strong>Disclaimer –</strong> Homeschool Academy Tutoring operates as an intermediary provider offering educational support services to registered homeschooling families. We do not function as a school and do not deliver full-time educational programs. All tutors are engaged as independent contractors. Educational responsibility, including curriculum decisions and registration, remains solely with the parent or legal guardian, in accordance with the Victorian Education and Training Reform Act 2006, New South Wales Education Act 1990 (Governed by NESA - NSW Education Standards Authority), Queensland Education (General Provisions) Act 2006, South Australian Education and Children's Services Act 2019, Western Australia School Education Act 1999, Tasmania Education Act 2000, ACT Education Act 2004 and the Northern Territory Education Act 2015.</p>
        <p>Our role is to facilitate access to tutoring and learning resources that support home-based education.</p>
    </div>
    
    <div class="footer-bottom">
        <div class="footer-bottom-line">
            <div class="footer-bottom-left">
                <a href="<?php echo home_url('/privacy-policy'); ?>">Privacy Policy</a> | <a href="<?php echo home_url('/terms-conditions'); ?>">Terms & Conditions</a>
            </div>
            <div class="footer-bottom-right">
                &copy; 2021 – 2025 Homeschool Academy Tutoring. All rights reserved.
            </div>
        </div>
        <div class="footer-bottom-separator"></div>
        <div class="footer-bottom-line">
            <div class="footer-bottom-right">
                Website Design & Development by Tactik
            </div>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>

