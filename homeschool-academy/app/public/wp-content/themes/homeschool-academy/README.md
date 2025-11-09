# Homeschool Academy WordPress Theme

A custom WordPress theme designed to match the exact Figma design specifications for Homeschool Academy. This theme demonstrates professional code structure, attention to detail, and pixel-perfect UI replication.

## Theme Structure

```
homeschool-academy/
├── assets/
│   ├── css/
│   │   └── custom.css          # Additional custom styles
│   ├── js/
│   │   └── main.js             # Interactive functionality
│   └── images/                 # Theme images and assets
├── parts/                       # Template parts (if needed)
├── templates/                  # Page templates
├── footer.php                   # Footer template
├── functions.php                # Theme functions and setup
├── front-page.php               # Homepage template
├── header.php                   # Header template
├── index.php                    # Main template fallback
├── style.css                    # Main stylesheet
└── README.md                    # This file

```

## Features

### Sections Implemented

1. **Top Bar** - Dark blue header with social links and login options
2. **Main Navigation** - White header with logo, navigation menu, and CTA buttons
3. **Hero Section** - "Level 1 - Growing In Confidence And Curiosity" with decorative elements
4. **Included Workshops** - Category tabs (Literacy, Numeracy, STEM) with workshop cards
5. **Book Club Section** - Detailed workshop information with features list
6. **Why Parents Love** - Benefits section with image and bullet points
7. **Pricing Section** - Individual Pack and Parent Empowerment Pack cards
8. **Testimonials** - Carousel of customer testimonials with Google reviews
9. **Featured In** - Media logos section
10. **Contact Section** - Contact information and inquiry form
11. **Call to Action** - CTA section before footer
12. **Footer** - Logo, navigation, disclaimer, and copyright

### Interactive Features

- Category tab switching for workshops
- Testimonials carousel with navigation
- Contact form with AJAX submission
- Responsive design for mobile and desktop
- Smooth scrolling navigation

## Customization

### Colors

The theme uses the following color palette:
- Primary Dark Blue: `#1A1A3A` / `#1A202C`
- Yellow Highlight: `#FFEB3B`
- Light Blue Background: `#E0F2F7` (testimonials)
- Beige Background: `#F8F0E3` (parents love section)

### Typography

- Font Family: System fonts stack (San Francisco, Segoe UI, Roboto, etc.)
- Headings: Bold (700)
- Body: Regular (400)

## Installation

1. Upload the theme folder to `/wp-content/themes/`
2. Activate the theme through WordPress admin (Appearance > Themes)
3. Set a static front page (Settings > Reading)
4. Configure the primary menu (Appearance > Menus)
5. Upload logo (Appearance > Customize > Site Identity)

## Custom Post Types

The theme includes two custom post types:
- **Testimonials** - For managing customer testimonials
- **Workshops** - For managing workshop content

## Requirements

- WordPress 6.0 or higher
- PHP 7.4 or higher
- jQuery (included with WordPress)

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers

## Notes

- All images should be placed in `/assets/images/`
- Logo should be uploaded via WordPress Customizer
- The contact form requires AJAX functionality (already implemented)
- Testimonials can be managed through the custom post type

## Developer Notes

This theme demonstrates:
- Clean, organized code structure
- WordPress best practices
- Responsive design implementation
- Interactive JavaScript functionality
- Attention to design detail
- Pixel-perfect UI replication

