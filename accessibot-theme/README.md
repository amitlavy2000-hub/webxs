# AccessiBot WordPress Theme

A modern, accessible WordPress theme for AccessiBot - AI-Powered Web Accessibility Solution. This theme features ACF (Advanced Custom Fields) integration for easy content management and is built with accessibility in mind.

## Features

- **Fully Responsive Design** - Works perfectly on all devices
- **ACF Integration** - Easy content management through WordPress admin
- **Accessibility First** - Built with WCAG 2.1 guidelines in mind
- **Modern UI/UX** - Clean, professional design with Tailwind CSS
- **SEO Optimized** - Clean code structure and semantic HTML
- **Performance Optimized** - Fast loading and optimized assets
- **Customizable** - Easy to modify colors, fonts, and content

## Requirements

- WordPress 5.0 or higher
- PHP 7.4 or higher
- Advanced Custom Fields Pro plugin (recommended) or ACF Free
- Modern web browser with JavaScript enabled

## Installation

1. **Download the theme files** to your computer
2. **Upload to WordPress**:
   - Go to your WordPress admin dashboard
   - Navigate to Appearance > Themes
   - Click "Add New" > "Upload Theme"
   - Choose the theme zip file and click "Install Now"
   - Activate the theme

3. **Install ACF Plugin**:
   - Go to Plugins > Add New
   - Search for "Advanced Custom Fields"
   - Install and activate the plugin

4. **Import ACF Fields**:
   - Go to Custom Fields > Tools
   - Click "Import Field Groups"
   - Upload the `acf-json` folder contents
   - Click "Import"

## Configuration

### Theme Options

1. Go to **AccessiBot Theme Options** in your WordPress admin
2. Configure the following sections:
   - **Hero Section** - Main banner content
   - **Features Section** - Product features
   - **Pricing Section** - Pricing plans
   - **Testimonials** - Customer reviews
   - **FAQ Section** - Frequently asked questions
   - **Footer Settings** - Footer content and links

### Customization

#### Colors
The theme uses CSS custom properties for easy color customization. Edit the `:root` variables in `style.css`:

```css
:root {
    --primary: #4f46e5;
    --primary-light: #6366f1;
    --primary-dark: #4338ca;
    --accent: #10b981;
    --dark: #1e293b;
    --light: #f8fafc;
}
```

#### Fonts
The theme uses Inter font family. To change fonts, update the `font-family` property in the body selector.

#### Images
- Upload images through the ACF fields in Theme Options
- Recommended image sizes:
  - Hero image: 1200x600px
  - Feature images: 400x300px
  - Testimonial avatars: 100x100px
  - Company logos: 120x40px

## File Structure

```
accessibot-theme/
├── style.css                 # Main stylesheet with theme info
├── index.php                 # Main template file
├── header.php                # Header template
├── footer.php                # Footer template
├── functions.php             # Theme functions and setup
├── js/
│   └── theme.js             # Theme JavaScript
├── template-parts/           # Reusable template parts
│   ├── accessibility-toolbar.php
│   ├── navigation.php
│   ├── hero-section.php
│   ├── trusted-by.php
│   ├── features-section.php
│   ├── how-it-works.php
│   ├── pricing-section.php
│   ├── testimonials-section.php
│   ├── faq-section.php
│   └── cta-section.php
└── acf-json/                # ACF field group definitions
    └── group_5f8a1b2c3d4e5.json
```

## ACF Field Groups

The theme includes the following ACF field groups:

1. **Hero Section** - Main banner content and call-to-action buttons
2. **Features Section** - Product features with icons and descriptions
3. **Pricing Section** - Pricing plans with features and pricing
4. **Testimonials Section** - Customer testimonials with ratings
5. **FAQ Section** - Frequently asked questions
6. **Footer Settings** - Footer content, links, and social media

## Accessibility Features

- **Keyboard Navigation** - Full keyboard accessibility
- **Screen Reader Support** - Proper ARIA labels and semantic HTML
- **High Contrast Mode** - Built-in contrast toggle
- **Font Size Adjustment** - User-controlled text sizing
- **Text-to-Speech** - Built-in read-aloud functionality
- **Focus Management** - Proper focus indicators
- **Color Contrast** - WCAG AA compliant color combinations

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Internet Explorer 11+ (limited support)

## Performance

- Optimized CSS and JavaScript
- Lazy loading for images
- Minified assets
- Efficient database queries
- Caching friendly

## Support

For support and customization requests, please contact the theme developer.

## Changelog

### Version 1.0.0
- Initial release
- ACF integration
- Responsive design
- Accessibility features
- Modern UI/UX

## License

This theme is licensed under the GPL v2 or later.

## Credits

- Tailwind CSS for styling framework
- Font Awesome for icons
- Unsplash for placeholder images
- WordPress community for inspiration
