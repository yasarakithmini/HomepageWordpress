/**
 * Homeschool Academy - Main JavaScript
 * Handles interactive elements and functionality
 */

(function($) {
    'use strict';

    $(document).ready(function() {
        
        // Main category navigation
        let currentCategoryIndex = 0;
        const categoryTabs = $('.workshop-category-tab');
        const totalCategories = categoryTabs.length;
        
        // Sub-category swipe functionality
        let currentSubCategoryIndex = 0;
        let subCategorySwipeStartX = 0;
        let subCategorySwipeEndX = 0;
        
        function updateCategoryNavigation() {
            if (window.innerWidth <= 768) {
                $('.workshop-category-nav-prev').toggle(currentCategoryIndex > 0);
                $('.workshop-category-nav-next').toggle(currentCategoryIndex < totalCategories - 1);
            }
        }
        
        function navigateCategory(direction) {
            if (direction === 'next' && currentCategoryIndex < totalCategories - 1) {
                currentCategoryIndex++;
            } else if (direction === 'prev' && currentCategoryIndex > 0) {
                currentCategoryIndex--;
            }
            
            const targetTab = categoryTabs.eq(currentCategoryIndex);
            targetTab.trigger('click');
            updateCategoryNavigation();
        }
        
        function updateSubCategoryIndicators(category) {
            if (window.innerWidth <= 768) {
                const subSections = $('.workshop-sub-section[data-category="' + category + '"].show');
                const indicatorsContainer = $('#workshop-sub-indicators');
                indicatorsContainer.empty();
                
                subSections.each(function(index) {
                    const indicator = $('<div>').addClass('workshop-sub-indicator');
                    if (index === 0) {
                        indicator.addClass('active');
                    }
                    indicatorsContainer.append(indicator);
                });
                
                currentSubCategoryIndex = 0;
                
                // Update workshop content carousel indicators
                updateWorkshopCarouselIndicators(category);
            }
        }
        
        function updateWorkshopCarouselIndicators(category) {
            if (window.innerWidth <= 768) {
                const subSections = $('.workshop-sub-section[data-category="' + category + '"].show');
                const activeSubSection = $('.workshop-sub-section[data-category="' + category + '"].show.active');
                const activeIndex = subSections.index(activeSubSection);
                
                $('.workshop-carousel-indicators').each(function() {
                    const container = $(this);
                    container.empty();
                    
                    subSections.each(function(index) {
                        const indicator = $('<div>').addClass('workshop-carousel-indicator');
                        if (index === activeIndex) {
                            indicator.addClass('active');
                        }
                        container.append(indicator);
                    });
                });
            }
        }
        
        $('.workshop-category-nav-prev').on('click', function() {
            navigateCategory('prev');
        });
        
        $('.workshop-category-nav-next').on('click', function() {
            navigateCategory('next');
        });
        
        $('.workshop-category-tab').on('click', function() {
            const category = $(this).data('category');
            currentCategoryIndex = categoryTabs.index($(this));
            $('.workshop-category-tab').removeClass('active');
            $(this).addClass('active');
            $('.workshop-sub-section').removeClass('show').removeClass('active');
            $('.workshop-sub-section[data-category="' + category + '"]').addClass('show');
            const firstSubSection = $('.workshop-sub-section[data-category="' + category + '"].show').first();
            if (firstSubSection.length) {
                firstSubSection.addClass('active');
                const workshop = firstSubSection.data('workshop');
                showWorkshopContent(workshop);
            }
            updateSubCategoryIndicators(category);
            updateCategoryNavigation();
            updateWorkshopCarouselIndicators(category);
        });
        
        function scrollToSubCategory(index, category) {
            const subSections = $('.workshop-sub-section[data-category="' + category + '"].show');
            if (subSections.length > 0) {
                const targetSection = subSections.eq(index);
                const container = $('#workshops-sub-sections-carousel');
                const scrollLeft = targetSection.position().left + container.scrollLeft() - (container.width() / 2) + (targetSection.width() / 2);
                
                container.animate({
                    scrollLeft: scrollLeft
                }, 300);
                
                $('.workshop-sub-indicator').removeClass('active');
                $('.workshop-sub-indicator').eq(index).addClass('active');
                currentSubCategoryIndex = index;
                
                // Update active sub-section and show content
                $('.workshop-sub-section[data-category="' + category + '"]').removeClass('active');
                targetSection.addClass('active');
                const workshop = targetSection.data('workshop');
                showWorkshopContent(workshop);
                updateWorkshopCarouselIndicators(category);
            }
        }
        
        // Touch swipe for sub-categories
        $('#workshops-sub-sections-carousel').on('touchstart', function(e) {
            subCategorySwipeStartX = e.originalEvent.touches[0].clientX;
        });
        
        $('#workshops-sub-sections-carousel').on('touchend', function(e) {
            subCategorySwipeEndX = e.originalEvent.changedTouches[0].clientX;
            handleSubCategorySwipe();
        });
        
        function handleSubCategorySwipe() {
            const swipeThreshold = 50;
            const diff = subCategorySwipeStartX - subCategorySwipeEndX;
            const activeCategory = $('.workshop-category-tab.active').data('category');
            const subSections = $('.workshop-sub-section[data-category="' + activeCategory + '"].show');
            const totalSubSections = subSections.length;
            
            if (Math.abs(diff) > swipeThreshold) {
                if (diff > 0 && currentSubCategoryIndex < totalSubSections - 1) {
                    // Swipe left - next
                    scrollToSubCategory(currentSubCategoryIndex + 1, activeCategory);
                } else if (diff < 0 && currentSubCategoryIndex > 0) {
                    // Swipe right - previous
                    scrollToSubCategory(currentSubCategoryIndex - 1, activeCategory);
                }
            }
        }
        
        // Click on indicators
        $(document).on('click', '.workshop-sub-indicator', function() {
            const index = $(this).index();
            const activeCategory = $('.workshop-category-tab.active').data('category');
            scrollToSubCategory(index, activeCategory);
        });
        
        // Update indicators on scroll
        $('#workshops-sub-sections-carousel').on('scroll', function() {
            const activeCategory = $('.workshop-category-tab.active').data('category');
            const subSections = $('.workshop-sub-section[data-category="' + activeCategory + '"].show');
            const container = $(this);
            const scrollLeft = container.scrollLeft();
            const containerWidth = container.width();
            
            subSections.each(function(index) {
                const section = $(this);
                const sectionLeft = section.position().left;
                const sectionWidth = section.width();
                
                if (sectionLeft >= -sectionWidth / 2 && sectionLeft <= containerWidth / 2) {
                    $('.workshop-sub-indicator').removeClass('active');
                    $('.workshop-sub-indicator').eq(index).addClass('active');
                    currentSubCategoryIndex = index;
                    
                    // Update active sub-section and show content
                    $('.workshop-sub-section[data-category="' + activeCategory + '"]').removeClass('active');
                    section.addClass('active');
                    const workshop = section.data('workshop');
                    showWorkshopContent(workshop);
                    updateWorkshopCarouselIndicators(activeCategory);
                }
            });
        });
        
        $('.workshop-sub-section').on('click', function() {
            const category = $(this).data('category');
            const workshop = $(this).data('workshop');
            $('.workshop-sub-section[data-category="' + category + '"]').removeClass('active');
            $(this).addClass('active');
            showWorkshopContent(workshop);
            updateWorkshopCarouselIndicators(category);
        });
        
        function showWorkshopContent(workshop) {
            $('.workshop-content').removeClass('active');
            $('.workshop-content[data-workshop="' + workshop + '"]').addClass('active');
            // Reset Learn More button state
            $('.workshop-content-toggleable').removeClass('expanded');
            $('.workshop-learn-more-btn').text('Learn More');
        }
        
        // Learn More button functionality
        $(document).on('click', '.workshop-learn-more-btn', function() {
            const content = $(this).closest('.workshop-content').find('.workshop-content-toggleable');
            const isExpanded = content.hasClass('expanded');
            
            if (isExpanded) {
                content.removeClass('expanded');
                $(this).text('Learn More');
            } else {
                content.addClass('expanded');
                $(this).text('Show Less');
            }
        });
        
        // Initialize default category
        if ($('.workshop-category-tab.active').length) {
            const defaultCategory = $('.workshop-category-tab.active').data('category');
            $('.workshop-sub-section[data-category="' + defaultCategory + '"]').addClass('show');
            const firstActive = $('.workshop-sub-section[data-category="' + defaultCategory + '"].show.active').first();
            if (firstActive.length) {
                showWorkshopContent(firstActive.data('workshop'));
            }
            updateSubCategoryIndicators(defaultCategory);
            updateCategoryNavigation();
            updateWorkshopCarouselIndicators(defaultCategory);
        }
        
        let currentTestimonial = 0;
        const testimonials = $('.testimonial-card');
        const totalTestimonials = testimonials.length;
        const cardsPerView = window.innerWidth < 768 ? 1 : 3;
        const totalPages = Math.ceil(totalTestimonials / cardsPerView);
        
        function updateCarouselIndicator() {
            $('#testimonial-current').text(Math.floor(currentTestimonial / cardsPerView) + 1);
            $('#testimonial-total').text(totalPages);
        }
        
        function moveCarousel(direction) {
            if (direction === 'next') {
                currentTestimonial = (currentTestimonial + cardsPerView) % totalTestimonials;
            } else {
                currentTestimonial = (currentTestimonial - cardsPerView + totalTestimonials) % totalTestimonials;
            }
            const translateX = -(currentTestimonial * (100 / cardsPerView));
            $('.testimonials-track').css('transform', `translateX(${translateX}%)`);
            updateCarouselIndicator();
        }
        
        $('#testimonial-next').on('click', function() {
            moveCarousel('next');
        });
        
        $('#testimonial-prev').on('click', function() {
            moveCarousel('prev');
        });
        
        updateCarouselIndicator();
        $('.testimonials-track').css('width', `${(totalTestimonials / cardsPerView) * 100}%`);
        
        $('#contact-form').on('submit', function(e) {
            e.preventDefault();
            
            const formData = {
                action: 'contact_form_submit',
                nonce: hsaData.nonce,
                first_name: $('#first_name').val(),
                last_name: $('#last_name').val(),
                phone: $('#phone').val(),
                email: $('#email').val(),
                message: $('#message').val()
            };
            
            $.ajax({
                url: hsaData.ajaxUrl,
                type: 'POST',
                data: formData,
                success: function(response) {
                    if (response.success) {
                        alert(response.data.message);
                        $('#contact-form')[0].reset();
                    } else {
                        alert(response.data.message);
                    }
                },
                error: function() {
                    alert('An error occurred. Please try again.');
                }
            });
        });
        
        $('a[href^="#"]').on('click', function(e) {
            const target = $(this.getAttribute('href'));
            if (target.length) {
                e.preventDefault();
                $('html, body').stop().animate({
                    scrollTop: target.offset().top - 100
                }, 1000);
            }
        });
        
        $('.mobile-menu-toggle').on('click', function() {
            $('.main-navigation').toggleClass('active');
        });
        
        let resizeTimer;
        $(window).on('resize', function() {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function() {
                location.reload();
            }, 250);
        });
        
    });
    
})(jQuery);

