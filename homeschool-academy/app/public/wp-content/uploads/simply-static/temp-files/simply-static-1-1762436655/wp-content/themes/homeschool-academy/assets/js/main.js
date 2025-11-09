/**
 * Homeschool Academy - Main JavaScript
 * Handles interactive elements and functionality
 */

(function($) {
    'use strict';

    $(document).ready(function() {
        
        $('.workshop-category-tab').on('click', function() {
            const category = $(this).data('category');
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
        });
        
        $('.workshop-sub-section').on('click', function() {
            const category = $(this).data('category');
            const workshop = $(this).data('workshop');
            $('.workshop-sub-section[data-category="' + category + '"]').removeClass('active');
            $(this).addClass('active');
            showWorkshopContent(workshop);
        });
        
        function showWorkshopContent(workshop) {
            $('.workshop-content').removeClass('active');
            $('.workshop-content[data-workshop="' + workshop + '"]').addClass('active');
        }
        
        // Initialize default category
        if ($('.workshop-category-tab.active').length) {
            const defaultCategory = $('.workshop-category-tab.active').data('category');
            $('.workshop-sub-section[data-category="' + defaultCategory + '"]').addClass('show');
            const firstActive = $('.workshop-sub-section[data-category="' + defaultCategory + '"].show.active').first();
            if (firstActive.length) {
                showWorkshopContent(firstActive.data('workshop'));
            }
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

