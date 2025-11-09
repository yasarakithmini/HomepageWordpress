<?php
/**
 * Template Name: Front Page
 * The main homepage template
 *
 * @package Homeschool_Academy
 */

get_header();
?>

<!-- Hero Section -->
<section class="hero-section" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/img1.png');">
    <div class="hero-content">
        <div class="hero-text-box">
            <div class="hero-text-box-content">
                <!-- Design Element -->
                <div class="hero-design-element">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/design-element.png" alt="Design Element" class="design-element-img">
                </div>
                <span class="level-badge">Level 1</span>
                <h1 class="hero-title">
                    <span class="title-line">Growing In Confidence</span>
                    <span class="title-line">And Curiosity</span>
                </h1>
                <p class="hero-description">Confident Beginnings. Live, engaging workshops aligned to the Australian Curriculum.</p>
                <a href="<?php echo home_url('/enroll'); ?>" class="btn-enroll-now">Enroll Now</a>
            </div>
        </div>
    </div>
</section>

<!-- Included Workshops Section -->
<section class="workshops-section">
    <!-- Decorative Element - Top Left -->
    <div class="workshops-decorative-element">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/group-21.png" alt="Decorative Element" class="workshops-decorative-img">
    </div>
    
    <div class="workshops-container">
        <h2 class="workshops-section-title">
            <span class="workshops-title-line-1">Included</span>
            <span class="workshops-title-line-2">Workshops</span>
        </h2>
        <p class="workshops-section-description">Our Grade 1 program gives students access to a rich variety of engaging workshops covering literacy, numeracy, science, and creative arts.</p>
        
        <!-- Main Category Tabs -->
        <div class="workshops-category-tabs-wrapper">
            <button class="workshop-category-nav workshop-category-nav-prev" aria-label="Previous category">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M15 18l-6-6 6-6"/>
                </svg>
            </button>
            <div class="workshops-category-tabs">
                <button class="workshop-category-tab active" data-category="literacy">Literacy</button>
                <button class="workshop-category-tab" data-category="numeracy">Numeracy</button>
                <button class="workshop-category-tab" data-category="stem">STEM</button>
            </div>
            <button class="workshop-category-nav workshop-category-nav-next" aria-label="Next category">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 18l6-6-6-6"/>
                </svg>
            </button>
        </div>
        
        <!-- Sub-Section Buttons -->
        <div class="workshops-sub-sections-wrapper">
            <div class="workshops-sub-sections" id="workshops-sub-sections-carousel">
                <button class="workshop-sub-section show active" data-category="literacy" data-workshop="book-club">Book Club – Phonics, Fluency & Comprehension</button>
                <button class="workshop-sub-section show" data-category="literacy" data-workshop="writers-workshop">The Writers Workshop – Where Young Authors Come to Life!</button>
                <button class="workshop-sub-section show" data-category="literacy" data-workshop="kids-take-over">Kids Take Over – Responding to Literature</button>
                <button class="workshop-sub-section show" data-category="literacy" data-workshop="all-about-words">All About Words</button>
                <button class="workshop-sub-section" data-category="numeracy" data-workshop="math-masters">Math Masters – Numbers & Algebra</button>
                <button class="workshop-sub-section" data-category="numeracy" data-workshop="math-discovery">Math Discovery – Measurement & Space</button>
                <button class="workshop-sub-section" data-category="numeracy" data-workshop="what-are-odds">What Are the Odds? - Gamified Math</button>
                <button class="workshop-sub-section" data-category="stem" data-workshop="curiosity-lab">The Curiosity Lab – Practical Science Experiments</button>
                <button class="workshop-sub-section" data-category="stem" data-workshop="little-green-thumb">Little Green Thumb – Grow Your Own Food!</button>
            </div>
            <!-- Sub-category indicators (swipe dots) -->
            <div class="workshop-sub-indicators" id="workshop-sub-indicators"></div>
        </div>
        
        <!-- Content Area -->
        <div class="workshops-content-area">
            <!-- Book Club Content -->
            <div class="workshop-content active" data-workshop="book-club">
                <div class="workshop-content-text">
                    <h2 class="workshop-content-title">Book Club – Phonics, Fluency & Comprehension</h2>
                    <h3 class="workshop-content-subtitle">Build confident readers through fun, interactive reading adventures!</h3>
                    <p class="workshop-content-description">Our Book Club is more than just reading stories – it's about helping your child develop strong literacy skills in a way that's engaging, encouraging, and curriculum-aligned.</p>
                    
                    <div class="workshop-content-toggleable">
                    <div class="workshop-features-box">
                        <div class="workshop-features-inner">
                            <ul class="workshop-features-list">
                                <li class="workshop-feature-item">
                                    <div class="workshop-feature-icon icon-1">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon1.png" alt="Icon" class="feature-icon-img">
                                    </div>
                                    <span>Strengthen phonics foundations</span>
                                </li>
                                <li class="workshop-feature-item">
                                    <div class="workshop-feature-icon icon-2">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon2.png" alt="Icon" class="feature-icon-img">
                                    </div>
                                    <span>Build fluency and expression</span>
                                </li>
                                <li class="workshop-feature-item">
                                    <div class="workshop-feature-icon icon-3">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon3.png" alt="Icon" class="feature-icon-img">
                                    </div>
                                    <span>Develop comprehension and critical thinking</span>
                                </li>
                                <li class="workshop-feature-item">
                                    <div class="workshop-feature-icon icon-4">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon4.png" alt="Icon" class="feature-icon-img">
                                    </div>
                                    <span>Explore stories together in a supportive group setting</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    </div>
                </div>
                <div class="workshop-content-image">
                    <div class="workshop-content-image-wrapper">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/img2.jpg" alt="Book Club" class="workshop-img">
                    </div>
                </div>
                <!-- Mobile Carousel Controls -->
                <div class="workshop-mobile-controls mobile-only">
                    <div class="workshop-carousel-indicators" id="workshop-carousel-indicators"></div>
                    <button class="workshop-learn-more-btn">Learn More</button>
                    <div class="workshop-controls-wrapper">
                        <button class="workshop-nav-btn workshop-nav-prev" aria-label="Previous">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M15 18l-6-6 6-6"/>
                            </svg>
                        </button>
                        <button class="workshop-nav-btn workshop-nav-next" aria-label="Next">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M9 18l6-6-6-6"/>
                            </svg>
                        </button>
                    </div>
                </div>
                </div>
            </div>
            
            <!-- Writers Workshop Content -->
            <div class="workshop-content" data-workshop="writers-workshop">
                <div class="workshop-content-text">
                    <h2 class="workshop-content-title">The Writers Workshop – Where Young Authors Come to Life!</h2>
                    <h3 class="workshop-content-subtitle">Transform your child into a confident, creative writer!</h3>
                    <p class="workshop-content-description">Our Writers Workshop sparks creativity, builds confidence, and helps children discover the joy of expressing themselves through words.</p>
                    
                    <div class="workshop-content-toggleable">
                    <div class="workshop-features-box">
                        <div class="workshop-features-inner">
                            <ul class="workshop-features-list">
                                <li class="workshop-feature-item">
                                    <div class="workshop-feature-icon icon-writers-1">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon1.png" alt="Icon" class="feature-icon-img">
                                    </div>
                                    <span>Spark creativity through storytelling</span>
                                </li>
                                <li class="workshop-feature-item">
                                    <div class="workshop-feature-icon icon-writers-2">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon2.png" alt="Icon" class="feature-icon-img">
                                    </div>
                                    <span>Strengthen grammar and sentence structure</span>
                                </li>
                                <li class="workshop-feature-item">
                                    <div class="workshop-feature-icon icon-writers-3">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon3.png" alt="Icon" class="feature-icon-img">
                                    </div>
                                    <span>Improve handwriting and presentation</span>
                                </li>
                                <li class="workshop-feature-item">
                                    <div class="workshop-feature-icon icon-writers-4">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon4.png" alt="Icon" class="feature-icon-img">
                                    </div>
                                    <span>Learn storytelling techniques and narrative structure</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    </div>
                </div>
                <div class="workshop-content-image">
                    <div class="workshop-content-image-wrapper">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/img3.png" alt="Writers Workshop"                         class="workshop-img">
                    </div>
                </div>
                <!-- Mobile Carousel Controls -->
                <div class="workshop-mobile-controls mobile-only">
                    <div class="workshop-carousel-indicators" id="workshop-carousel-indicators"></div>
                    <button class="workshop-learn-more-btn">Learn More</button>
                    <div class="workshop-controls-wrapper">
                        <button class="workshop-nav-btn workshop-nav-prev" aria-label="Previous">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M15 18l-6-6 6-6"/>
                            </svg>
                        </button>
                        <button class="workshop-nav-btn workshop-nav-next" aria-label="Next">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M9 18l6-6-6-6"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Kids Take Over Content -->
            <div class="workshop-content" data-workshop="kids-take-over">
                <div class="workshop-content-text">
                    <h2 class="workshop-content-title">Kids Take Over – Responding to Literature</h2>
                    <h3 class="workshop-content-subtitle">Where young readers become active participants in storytelling!</h3>
                    <p class="workshop-content-description">This workshop encourages children to engage deeply with stories, share their thoughts, and express their ideas through creative activities.</p>
                    
                    <div class="workshop-content-toggleable">
                    <div class="workshop-features-box">
                        <div class="workshop-features-inner">
                            <ul class="workshop-features-list">
                                <li class="workshop-feature-item">
                                    <div class="workshop-feature-icon icon-kids-1">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon1.png" alt="Icon" class="feature-icon-img">
                                    </div>
                                    <span>Explore characters and their motivations</span>
                                </li>
                                <li class="workshop-feature-item">
                                    <div class="workshop-feature-icon icon-kids-2">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon2.png" alt="Icon" class="feature-icon-img">
                                    </div>
                                    <span>Respond through art, drama, and discussion</span>
                                </li>
                                <li class="workshop-feature-item">
                                    <div class="workshop-feature-icon icon-kids-3">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon3.png" alt="Icon" class="feature-icon-img">
                                    </div>
                                    <span>Build comprehension through active engagement</span>
                                </li>
                                <li class="workshop-feature-item">
                                    <div class="workshop-feature-icon icon-kids-4">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon4.png" alt="Icon" class="feature-icon-img">
                                    </div>
                                    <span>Share ideas and perspectives with peers</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    </div>
                </div>
                <div class="workshop-content-image">
                    <div class="workshop-content-image-wrapper">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/img4.png" alt="Kids Take Over"                         class="workshop-img">
                    </div>
                </div>
                <!-- Mobile Carousel Controls -->
                <div class="workshop-mobile-controls mobile-only">
                    <div class="workshop-carousel-indicators" id="workshop-carousel-indicators"></div>
                    <button class="workshop-learn-more-btn">Learn More</button>
                    <div class="workshop-controls-wrapper">
                        <button class="workshop-nav-btn workshop-nav-prev" aria-label="Previous">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M15 18l-6-6 6-6"/>
                            </svg>
                        </button>
                        <button class="workshop-nav-btn workshop-nav-next" aria-label="Next">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M9 18l6-6-6-6"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- All About Words Content -->
            <div class="workshop-content" data-workshop="all-about-words">
                <div class="workshop-content-text">
                    <h2 class="workshop-content-title">All About Words</h2>
                    <h3 class="workshop-content-subtitle">Master vocabulary, spelling, and word play!</h3>
                    <p class="workshop-content-description">This comprehensive workshop helps children build a strong vocabulary foundation, improve spelling, and discover the fun side of language.</p>
                    
                    <div class="workshop-content-toggleable">
                    <div class="workshop-features-box">
                        <div class="workshop-features-inner">
                            <ul class="workshop-features-list">
                                <li class="workshop-feature-item">
                                    <div class="workshop-feature-icon icon-words-1">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon1.png" alt="Icon" class="feature-icon-img">
                                    </div>
                                    <span>Master spelling patterns and rules</span>
                                </li>
                                <li class="workshop-feature-item">
                                    <div class="workshop-feature-icon icon-words-2">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon2.png" alt="Icon" class="feature-icon-img">
                                    </div>
                                    <span>Expand vocabulary through context</span>
                                </li>
                                <li class="workshop-feature-item">
                                    <div class="workshop-feature-icon icon-words-3">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon3.png" alt="Icon" class="feature-icon-img">
                                    </div>
                                    <span>Explore word families and relationships</span>
                                </li>
                                <li class="workshop-feature-item">
                                    <div class="workshop-feature-icon icon-words-4">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon4.png" alt="Icon" class="feature-icon-img">
                                    </div>
                                    <span>Practice using words in context</span>
                                </li>
                                <li class="workshop-feature-item">
                                    <div class="workshop-feature-icon icon-words-5">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon1.png" alt="Icon" class="feature-icon-img">
                                    </div>
                                    <span>Builds language confidence</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    </div>
                </div>
                <div class="workshop-content-image">
                    <div class="workshop-content-image-wrapper">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/img5.png" alt="All About Words"                         class="workshop-img">
                    </div>
                </div>
                <!-- Mobile Carousel Controls -->
                <div class="workshop-mobile-controls mobile-only">
                    <div class="workshop-carousel-indicators" id="workshop-carousel-indicators"></div>
                    <button class="workshop-learn-more-btn">Learn More</button>
                    <div class="workshop-controls-wrapper">
                        <button class="workshop-nav-btn workshop-nav-prev" aria-label="Previous">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M15 18l-6-6 6-6"/>
                            </svg>
                        </button>
                        <button class="workshop-nav-btn workshop-nav-next" aria-label="Next">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M9 18l6-6-6-6"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Math Masters Content -->
            <div class="workshop-content" data-workshop="math-masters">
                <div class="workshop-content-text">
                    <h2 class="workshop-content-title">Math Masters – Numbers & Algebra</h2>
                    <h3 class="workshop-content-subtitle">Build strong number sense and algebraic thinking!</h3>
                    <p class="workshop-content-description">This workshop helps children develop a deep understanding of numbers, operations, and early algebraic concepts through hands-on activities.</p>
                    
                    <div class="workshop-content-toggleable">
                    <div class="workshop-features-box">
                        <div class="workshop-features-inner">
                            <ul class="workshop-features-list">
                                <li class="workshop-feature-item">
                                    <div class="workshop-feature-icon icon-math-1">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon1.png" alt="Icon" class="feature-icon-img">
                                    </div>
                                    <span>Master number operations</span>
                                </li>
                                <li class="workshop-feature-item">
                                    <div class="workshop-feature-icon icon-math-2">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon2.png" alt="Icon" class="feature-icon-img">
                                    </div>
                                    <span>Understand place value and patterns</span>
                                </li>
                                <li class="workshop-feature-item">
                                    <div class="workshop-feature-icon icon-math-3">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon3.png" alt="Icon" class="feature-icon-img">
                                    </div>
                                    <span>Explore early algebra concepts</span>
                                </li>
                                <li class="workshop-feature-item">
                                    <div class="workshop-feature-icon icon-math-4">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon4.png" alt="Icon" class="feature-icon-img">
                                    </div>
                                    <span>Solve problems with confidence</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    </div>
                </div>
                <div class="workshop-content-image">
                    <div class="workshop-content-image-wrapper">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/img6.png" alt="Math Masters"                         class="workshop-img">
                    </div>
                </div>
                <!-- Mobile Carousel Controls -->
                <div class="workshop-mobile-controls mobile-only">
                    <div class="workshop-carousel-indicators" id="workshop-carousel-indicators"></div>
                    <button class="workshop-learn-more-btn">Learn More</button>
                    <div class="workshop-controls-wrapper">
                        <button class="workshop-nav-btn workshop-nav-prev" aria-label="Previous">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M15 18l-6-6 6-6"/>
                            </svg>
                        </button>
                        <button class="workshop-nav-btn workshop-nav-next" aria-label="Next">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M9 18l6-6-6-6"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Math Discovery Content -->
            <div class="workshop-content" data-workshop="math-discovery">
                <div class="workshop-content-text">
                    <h2 class="workshop-content-title">Math Discovery – Measurement & Space</h2>
                    <h3 class="workshop-content-subtitle">Explore the world through measurement and geometry!</h3>
                    <p class="workshop-content-description">Children discover the practical side of math as they measure, compare, and explore shapes and spaces in the world around them.</p>
                    
                    <div class="workshop-content-toggleable">
                    <div class="workshop-features-box">
                        <div class="workshop-features-inner">
                            <ul class="workshop-features-list">
                                <li class="workshop-feature-item">
                                    <div class="workshop-feature-icon icon-discovery-1">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon1.png" alt="Icon" class="feature-icon-img">
                                    </div>
                                    <span>Learn measurement concepts</span>
                                </li>
                                <li class="workshop-feature-item">
                                    <div class="workshop-feature-icon icon-discovery-2">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon2.png" alt="Icon" class="feature-icon-img">
                                    </div>
                                    <span>Explore 2D and 3D shapes</span>
                                </li>
                                <li class="workshop-feature-item">
                                    <div class="workshop-feature-icon icon-discovery-3">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon3.png" alt="Icon" class="feature-icon-img">
                                    </div>
                                    <span>Understand spatial relationships</span>
                                </li>
                                <li class="workshop-feature-item">
                                    <div class="workshop-feature-icon icon-discovery-4">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon4.png" alt="Icon" class="feature-icon-img">
                                    </div>
                                    <span>Apply math to real-world situations</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    </div>
                </div>
                <div class="workshop-content-image">
                    <div class="workshop-content-image-wrapper">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/img7.png" alt="Math Discovery"                         class="workshop-img">
                    </div>
                </div>
                <!-- Mobile Carousel Controls -->
                <div class="workshop-mobile-controls mobile-only">
                    <div class="workshop-carousel-indicators" id="workshop-carousel-indicators"></div>
                    <button class="workshop-learn-more-btn">Learn More</button>
                    <div class="workshop-controls-wrapper">
                        <button class="workshop-nav-btn workshop-nav-prev" aria-label="Previous">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M15 18l-6-6 6-6"/>
                            </svg>
                        </button>
                        <button class="workshop-nav-btn workshop-nav-next" aria-label="Next">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M9 18l6-6-6-6"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- What Are the Odds Content -->
            <div class="workshop-content" data-workshop="what-are-odds">
                <div class="workshop-content-text">
                    <h2 class="workshop-content-title">What Are the Odds? - Gamified Math</h2>
                    <h3 class="workshop-content-subtitle">Make math fun with games and probability!</h3>
                    <p class="workshop-content-description">This engaging workshop introduces probability and chance through interactive games, making math concepts accessible and enjoyable.</p>
                    
                    <div class="workshop-content-toggleable">
                    <div class="workshop-features-box">
                        <div class="workshop-features-inner">
                            <ul class="workshop-features-list">
                                <li class="workshop-feature-item">
                                    <div class="workshop-feature-icon icon-odds-1">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon1.png" alt="Icon" class="feature-icon-img">
                                    </div>
                                    <span>Explore probability through games</span>
                                </li>
                                <li class="workshop-feature-item">
                                    <div class="workshop-feature-icon icon-odds-2">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon2.png" alt="Icon" class="feature-icon-img">
                                    </div>
                                    <span>Make predictions and test outcomes</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    </div>
                </div>
                <div class="workshop-content-image">
                    <div class="workshop-content-image-wrapper">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/img8.png" alt="What Are the Odds"                         class="workshop-img">
                    </div>
                </div>
                <!-- Mobile Carousel Controls -->
                <div class="workshop-mobile-controls mobile-only">
                    <div class="workshop-carousel-indicators" id="workshop-carousel-indicators"></div>
                    <button class="workshop-learn-more-btn">Learn More</button>
                    <div class="workshop-controls-wrapper">
                        <button class="workshop-nav-btn workshop-nav-prev" aria-label="Previous">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M15 18l-6-6 6-6"/>
                            </svg>
                        </button>
                        <button class="workshop-nav-btn workshop-nav-next" aria-label="Next">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M9 18l6-6-6-6"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Curiosity Lab Content -->
            <div class="workshop-content" data-workshop="curiosity-lab">
                <div class="workshop-content-text">
                    <h2 class="workshop-content-title">The Curiosity Lab – Practical Science Experiments</h2>
                    <h3 class="workshop-content-subtitle">Spark scientific curiosity through hands-on experiments!</h3>
                    <p class="workshop-content-description">Children become young scientists as they explore the world through safe, engaging experiments that bring science concepts to life.</p>
                    
                    <div class="workshop-content-toggleable">
                    <div class="workshop-features-box">
                        <div class="workshop-features-inner">
                            <ul class="workshop-features-list">
                                <li class="workshop-feature-item">
                                    <div class="workshop-feature-icon icon-curiosity-1">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon1.png" alt="Icon" class="feature-icon-img">
                                    </div>
                                    <span>Conduct safe, hands-on experiments</span>
                                </li>
                                <li class="workshop-feature-item">
                                    <div class="workshop-feature-icon icon-curiosity-2">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon2.png" alt="Icon" class="feature-icon-img">
                                    </div>
                                    <span>Make observations and predictions</span>
                                </li>
                                <li class="workshop-feature-item">
                                    <div class="workshop-feature-icon icon-curiosity-3">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon3.png" alt="Icon" class="feature-icon-img">
                                    </div>
                                    <span>Learn scientific method and inquiry</span>
                                </li>
                                <li class="workshop-feature-item">
                                    <div class="workshop-feature-icon icon-curiosity-4">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon4.png" alt="Icon" class="feature-icon-img">
                                    </div>
                                    <span>Connect science to everyday life</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    </div>
                </div>
                <div class="workshop-content-image">
                    <div class="workshop-content-image-wrapper">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/img9.png" alt="Curiosity Lab"                         class="workshop-img">
                    </div>
                </div>
                <!-- Mobile Carousel Controls -->
                <div class="workshop-mobile-controls mobile-only">
                    <div class="workshop-carousel-indicators" id="workshop-carousel-indicators"></div>
                    <button class="workshop-learn-more-btn">Learn More</button>
                    <div class="workshop-controls-wrapper">
                        <button class="workshop-nav-btn workshop-nav-prev" aria-label="Previous">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M15 18l-6-6 6-6"/>
                            </svg>
                        </button>
                        <button class="workshop-nav-btn workshop-nav-next" aria-label="Next">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M9 18l6-6-6-6"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Little Green Thumb Content -->
            <div class="workshop-content" data-workshop="little-green-thumb">
                <div class="workshop-content-text">
                    <h2 class="workshop-content-title">Little Green Thumb – Grow Your Own Food!</h2>
                    <h3 class="workshop-content-subtitle">Learn about plants, growth, and sustainability!</h3>
                    <p class="workshop-content-description">This hands-on workshop teaches children about plant life cycles, gardening basics, and the importance of growing food sustainably.</p>
                    
                    <div class="workshop-content-toggleable">
                    <div class="workshop-features-box">
                        <div class="workshop-features-inner">
                            <ul class="workshop-features-list">
                                <li class="workshop-feature-item">
                                    <div class="workshop-feature-icon icon-green-1">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon1.png" alt="Icon" class="feature-icon-img">
                                    </div>
                                    <span>Learn about plant life cycles</span>
                                </li>
                                <li class="workshop-feature-item">
                                    <div class="workshop-feature-icon icon-green-2">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon2.png" alt="Icon" class="feature-icon-img">
                                    </div>
                                    <span>Discover what plants need to grow</span>
                                </li>
                                <li class="workshop-feature-item">
                                    <div class="workshop-feature-icon icon-green-3">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon3.png" alt="Icon" class="feature-icon-img">
                                    </div>
                                    <span>Practice gardening skills</span>
                                </li>
                                <li class="workshop-feature-item">
                                    <div class="workshop-feature-icon icon-green-4">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon4.png" alt="Icon" class="feature-icon-img">
                                    </div>
                                    <span>Understand sustainability and food sources</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    </div>
                </div>
                <div class="workshop-content-image">
                    <div class="workshop-content-image-wrapper">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/img10.png" alt="Little Green Thumb"                         class="workshop-img">
                    </div>
                </div>
                <!-- Mobile Carousel Controls -->
                <div class="workshop-mobile-controls mobile-only">
                    <div class="workshop-carousel-indicators" id="workshop-carousel-indicators"></div>
                    <button class="workshop-learn-more-btn">Learn More</button>
                    <div class="workshop-controls-wrapper">
                        <button class="workshop-nav-btn workshop-nav-prev" aria-label="Previous">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M15 18l-6-6 6-6"/>
                            </svg>
                        </button>
                        <button class="workshop-nav-btn workshop-nav-next" aria-label="Next">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M9 18l6-6-6-6"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Parents Love Section -->
<section class="parents-love-section">
    <div class="parents-love-container">
        <div class="parents-love-content-box">
            <div class="parents-love-text">
                <!-- Decorative Element -->
                <div class="parents-love-decorative">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/design2.png" alt="Decorative Element" class="parents-love-decorative-img">
                </div>
                <h2 class="parents-love-title">
                    <span class="parents-love-title-desktop">Why <span class="highlight-yellow">parents love</span> our programs</span>
                    <span class="parents-love-title-mobile">
                        <span class="parents-love-title-line-1">
                            Why parents love our
                        </span>
                        <span class="parents-love-title-line-2">
                            programs
                            <span class="parents-love-icon-inline">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/img12.png" alt="Backpack Icon" class="parents-love-icon-img-inline">
                            </span>
                        </span>
                    </span>
                </h2>
                <ul class="parents-love-features">
                    <li class="parents-love-feature-item">
                        <span>Live, interactive workshops with peer engagement</span>
                    </li>
                    <li class="parents-love-feature-item">
                        <span>Recordings available for flexible learning</span>
                    </li>
                    <li class="parents-love-feature-item">
                        <span>Personalised placement based on ability, not age</span>
                    </li>
                    <li class="parents-love-feature-item">
                        <span>Australian Curriculum aligned</span>
                    </li>
                    <li class="parents-love-feature-item">
                        <span>Builds confidence, creativity, and real-world skills</span>
                    </li>
                </ul>
                <!-- Backpack Icon positioned between list and image -->
                <div class="parents-love-icon">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/img12.png" alt="Backpack Icon" class="parents-love-icon-img">
                </div>
            </div>
            <div class="parents-love-image">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/img11.png" alt="Parents Love Our Programs" class="parents-love-img">
            </div>
        </div>
    </div>
</section>

<!-- Pricing Section -->
<section class="pricing-section">
    <!-- Decorative Element - Right Side (Teal brush stroke with pink arrow) -->
    <div class="pricing-decorative-right">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/design4.png" alt="Decorative Element" class="pricing-decorative-right-img">
    </div>
    
    <h2 class="pricing-title">
        <span class="pricing-title-line-1">No <span class="highlight-yellow">hidden fees</span>,</span>
        <span class="pricing-title-line-2"><span class="pricing-title-regular">just one simple price.</span></span>
    </h2>
    
    <!-- Decorative Elements: Girl and Star -->
    <div class="pricing-decorative-girl">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/img13.png" alt="Child" class="pricing-girl-img">
    </div>
    <div class="pricing-decorative-star">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/star-shape.png" alt="Star" class="pricing-star-img">
    </div>
    
    <div class="pricing-cards">
        <div class="pricing-card">
            <h3 class="pricing-card-title">Individual Pack</h3>
            <div class="pricing-amount-wrapper">
                <span class="pricing-amount">$49.99</span>
                <span class="pricing-period">/ Workshop</span>
            </div>
            <!-- Decorative Element -->
            <div class="pricing-card-decorative">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/design3.png" alt="Decorative Element" class="pricing-card-decorative-img">
            </div>
            
            <ul class="pricing-features">
                <li>
                    <span class="check-icon"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon-tick.png" alt="Check" class="icon-img"></span>
                    <span>The quote is for only one workshop (you can choose your desired one)</span>
                </li>
                <li>
                    <span class="check-icon"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon-tick.png" alt="Check" class="icon-img"></span>
                    <span>10 Week Program</span>
                </li>
                <li>
                    <span class="check-icon"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon-tick.png" alt="Check" class="icon-img"></span>
                    <span>2 sessions per week</span>
                </li>
                <li>
                    <span class="cross-icon"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon-x.png" alt="Cross" class="icon-img"></span>
                    <span>Offers wide range of workshops</span>
                </li>
                <li>
                    <span class="cross-icon"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon-x.png" alt="Cross" class="icon-img"></span>
                    <span>Includes up to 16 live sessions</span>
                </li>
                <li>
                    <span class="cross-icon"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon-x.png" alt="Cross" class="icon-img"></span>
                    <span>Total Term 3 Cost (10 weeks): $831.80 – <strong>Save $554!</strong></span>
                </li>
            </ul>
            
            <a href="<?php echo home_url('/enroll'); ?>" class="btn-primary">Enroll Now</a>
        </div>
        
        <div class="pricing-card">
            <h3 class="pricing-card-title">Parent Empowerment Pack</h3>
            <div class="pricing-amount-wrapper">
                <span class="pricing-amount">$83.18</span>
                <span class="pricing-period">/ Week</span>
            </div>
            <!-- Decorative Element -->
            <div class="pricing-card-decorative">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/design3.png" alt="Decorative Element" class="pricing-card-decorative-img">
            </div>
            <p class="pricing-original-price">
                <span class="pricing-strikethrough">$138.63/week</span> 
                <strong class="pricing-savings">(Save $55.45)</strong>
            </p>
            
            <ul class="pricing-features">
                <li>
                    <span class="check-icon"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon-tick.png" alt="Check" class="icon-img"></span>
                    <span>The quote is only weekly basis for the first 20 families.</span>
                </li>
                <li>
                    <span class="check-icon"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon-tick.png" alt="Check" class="icon-img"></span>
                    <span>Offers wide range of workshops</span>
                </li>
                <li>
                    <span class="check-icon"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon-tick.png" alt="Check" class="icon-img"></span>
                    <span>10 Week Program</span>
                </li>
                <li>
                    <span class="check-icon"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon-tick.png" alt="Check" class="icon-img"></span>
                    <span>2 sessions per week</span>
                </li>
                <li>
                    <span class="check-icon"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon-tick.png" alt="Check" class="icon-img"></span>
                    <span>Includes up to 16 live sessions</span>
                </li>
                <li>
                    <span class="check-icon"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon-tick.png" alt="Check" class="icon-img"></span>
                    <span>Total Term 3 Cost (10 weeks): $831.80 – <strong>Save $554!</strong></span>
                </li>
            </ul>
            
            <a href="<?php echo home_url('/enroll'); ?>" class="btn-primary">Enroll Now</a>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="testimonials-section">
    <!-- Decorative Element - Top Left -->
    <div class="testimonials-decorative-top-left">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/design10.png" alt="Decorative Element" class="testimonials-decorative-top-left-img">
    </div>
    <div class="testimonials-container">
        <div class="testimonials-header">
            <h2 class="testimonials-title">
                <span class="testimonials-title-line testimonials-title-line-1"><span class="highlight-yellow">Validated</span> by parents,</span>
                <span class="testimonials-title-line testimonials-title-line-2"><span class="highlight-yellow">loved by</span> students</span>
            </h2>
            <p class="testimonials-intro">
                At Home School Academy, we're proud to see the difference our programs make in families' lives. Parents
            </p>
        </div>
        
        <div class="testimonials-carousel">
            <div class="testimonials-track" id="testimonials-track">
                <div class="testimonial-card">
                    <div class="testimonial-header">
                        <div class="testimonial-stars">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="#17163E">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="#17163E">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="#17163E">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="#17163E">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="#17163E">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                        </div>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo-google.png" alt="Google" class="testimonial-google-logo">
                    </div>
                    <h4 class="testimonial-headline">Provides high-quality, interactive online lessons</h4>
                    <p class="testimonial-text">
                        Enrolling our son was the best decision we've made for his education. The tutors deliver engaging, curriculum-aligned content that supports home-based learners far more effectively than traditional overcrowded classrooms.
                    </p>
                    <div class="testimonial-separator"></div>
                    <div class="testimonial-author">Emma Williams</div>
                    <div class="testimonial-decorative">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/design9.png" alt="Decorative Element" class="testimonial-decorative-img">
                    </div>
                </div>
                
                <div class="testimonial-card">
                    <div class="testimonial-header">
                        <div class="testimonial-stars">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="#17163E">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="#17163E">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="#17163E">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="#17163E">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="#17163E">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                        </div>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo-google.png" alt="Google" class="testimonial-google-logo">
                    </div>
                    <h4 class="testimonial-headline">We are so blessed to have found this</h4>
                    <p class="testimonial-text">
                        Our daughter is doing so well, happily attends her online lessons and is thriving. Her confidence was completely gone and is slowly coming back. The teachers are fantastic and we feel this break has been the best thing possible for our family.
                    </p>
                    <div class="testimonial-separator"></div>
                    <div class="testimonial-author">Beth Cheney</div>
                    <div class="testimonial-decorative">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/design9.png" alt="Decorative Element" class="testimonial-decorative-img">
                    </div>
                </div>
                
                <div class="testimonial-card">
                    <div class="testimonial-header">
                        <div class="testimonial-stars">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="#17163E">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="#17163E">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="#17163E">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="#17163E">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="#17163E">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                        </div>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo-google.png" alt="Google" class="testimonial-google-logo">
                    </div>
                    <h4 class="testimonial-headline">I'm very happy with this program!</h4>
                    <p class="testimonial-text">
                        The educators are incredibly helpful and supportive. It's a fantastic initiative - well done to everyone involved in putting it together. I highly recommend it to anyone looking for a home schooling environment combined with the...
                    </p>
                    <div class="testimonial-separator"></div>
                    <div class="testimonial-author">Anna Star</div>
                    <div class="testimonial-decorative">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/design9.png" alt="Decorative Element" class="testimonial-decorative-img">
                    </div>
                </div>
                
                <div class="testimonial-card">
                    <div class="testimonial-header">
                        <div class="testimonial-stars">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="#17163E">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="#17163E">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="#17163E">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="#17163E">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="#17163E">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                        </div>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo-google.png" alt="Google" class="testimonial-google-logo">
                    </div>
                    <h4 class="testimonial-headline">Love love love!</h4>
                    <p class="testimonial-text">
                        My kids truly get a quality education as we have incorporated HSA workshops into our personalised learning plans. I highly recommend them. As a homeschool parent you don't have to strive and struggle and do it all yourself!
                    </p>
                    <div class="testimonial-separator"></div>
                    <div class="testimonial-author">Emma Williams</div>
                    <div class="testimonial-decorative">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/design9.png" alt="Decorative Element" class="testimonial-decorative-img">
                    </div>
                </div>
            </div>
            
            <div class="testimonials-nav-arrows">
                <button class="testimonials-arrow testimonials-arrow-left" id="testimonial-prev">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/arrow.png" alt="Previous" class="testimonial-arrow-img testimonial-arrow-left-img">
                </button>
                <button class="testimonials-arrow testimonials-arrow-right" id="testimonial-next">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/arrow.png" alt="Next" class="testimonial-arrow-img testimonial-arrow-right-img">
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Featured In Section -->
<section class="featured-section">
    <!-- Left Decorative Element -->
    <div class="featured-decorative-left">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/design5.png" alt="Decorative Element" class="featured-decorative-left-img">
    </div>
    
    <!-- Right Decorative Element -->
    <div class="featured-decorative-right">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/design6.png" alt="Decorative Element" class="featured-decorative-right-img">
    </div>
    
    <div class="featured-content">
        <div class="featured-title-wrapper">
            <div class="featured-book-left featured-book-mobile">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/design11.png" alt="Book Design" class="featured-book-img">
            </div>
            <h2 class="featured-title">Featured In</h2>
            <div class="featured-book-right featured-book-mobile">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/design12.png" alt="Book Design" class="featured-book-img">
            </div>
        </div>
        <div class="featured-logos">
            <div class="featured-book-left featured-book-desktop">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/design11.png" alt="Book Design" class="featured-book-img">
            </div>
            <div class="featured-logo">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/graphic.png" alt="9NEWS" class="featured-logo-img">
            </div>
            <div class="featured-logo">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/graphic2.png" alt="A Current Affair" class="featured-logo-img">
            </div>
            <div class="featured-book-right featured-book-desktop">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/design12.png" alt="Book Design" class="featured-book-img">
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="contact-section">
    <div class="contact-content">
        <div class="contact-info">
            <!-- Decorative Element -->
            <div class="contact-decorative">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/design8.png" alt="Decorative Element" class="contact-decorative-img">
            </div>
            
            <h2>Interested in <span class="highlight-yellow">homeschooling?</span></h2>
            
            <div class="contact-item">
                <svg class="contact-icon" width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
                </svg>
                <div class="contact-item-content">
                    <div class="contact-item-label">Phone Support</div>
                    <div class="contact-item-value">1800 - Academy</div>
                </div>
            </div>
            
            <div class="contact-item">
                <svg class="contact-icon" width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                </svg>
                <div class="contact-item-content">
                    <div class="contact-item-label">Email Us</div>
                    <div class="contact-item-value">info@homeschoolacademytutoring.com</div>
                </div>
            </div>
            
            <div class="contact-item">
                <svg class="contact-icon" width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                </svg>
                <div class="contact-item-content">
                    <div class="contact-item-label">Address</div>
                    <div class="contact-item-value">435 Nepean highway Frankston</div>
                </div>
            </div>
            
            <div class="contact-item">
                <svg class="contact-icon" width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/>
                </svg>
                <div class="contact-item-content">
                    <div class="contact-item-label">Office Hours</div>
                    <div class="contact-item-value">Monday-Friday: 9:00AM - 5:00PM</div>
                </div>
            </div>
            
            <h3 class="social-media-heading">Social Media</h3>
            <div class="social-media-icons">
                <a href="https://www.facebook.com" target="_blank" rel="noopener noreferrer" class="social-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                    </svg>
                </a>
                <a href="https://www.instagram.com" target="_blank" rel="noopener noreferrer" class="social-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                    </svg>
                </a>
                <a href="https://www.linkedin.com" target="_blank" rel="noopener noreferrer" class="social-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                    </svg>
                </a>
                <a href="https://www.youtube.com" target="_blank" rel="noopener noreferrer" class="social-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                    </svg>
                </a>
            </div>
        </div>
        
        <div class="contact-form-box">
            <h3>Get in touch</h3>
            <p>Fill out our inquiry form and we'll be in touch with you shortly</p>
            
            <form class="contact-form" id="contact-form">
                <div class="form-group">
                    <input type="text" id="first_name" name="first_name" placeholder="First Name*" required>
                </div>
                
                <div class="form-group">
                    <input type="text" id="last_name" name="last_name" placeholder="Last Name*" required>
                </div>
                
                <div class="form-group">
                    <input type="tel" id="phone" name="phone" placeholder="Phone Number*" required>
                </div>
                
                <div class="form-group">
                    <input type="email" id="email" name="email" placeholder="Email*" required>
                </div>
                
                <div class="form-group">
                    <label for="message">Why Homeschooling?</label>
                    <textarea id="message" name="message" rows="4"></textarea>
                </div>
                
                <button type="submit" class="btn-primary">Submit Enquiry</button>
            </form>
        </div>
    </div>
</section>

<?php get_footer(); ?>

