# AccessiBot Theme - Quick Installation Guide

## 🚀 Quick Setup (5 minutes)

### Step 1: Upload Theme
1. Copy the entire `accessibot-theme` folder to your WordPress site's `/wp-content/themes/` directory
2. The folder should be at: `/wp-content/themes/accessibot-theme/`

### Step 2: Activate Theme
1. Go to your WordPress admin dashboard
2. Navigate to **Appearance → Themes**
3. Find "AccessiBot" theme and click **Activate**

### Step 3: Test the Theme
1. Visit your website's front page
2. You should see the AccessiBot landing page with:
   - Accessibility toolbar at the top
   - Navigation menu
   - Hero section with blue styling
   - Features section
   - Call-to-action section

## 🔧 If Styles Don't Load

### Option 1: Check Network Connection
- The theme loads Tailwind CSS from CDN
- Make sure your server has internet access
- Check browser console for any network errors

### Option 2: Use Fallback CSS
- The theme includes a fallback CSS file (`css/tailwind-fallback.css`)
- This should load automatically if the CDN fails
- Basic styling should still work

### Option 3: Manual CDN Check
- Open browser developer tools (F12)
- Check if `https://cdn.tailwindcss.com` loads in the Network tab
- If it fails, the fallback CSS should take over

## 🎨 What You Should See

### Working Theme Should Show:
- ✅ Blue and white color scheme
- ✅ Responsive layout (try resizing browser)
- ✅ Hover effects on buttons and links
- ✅ Proper spacing and typography
- ✅ Font Awesome icons
- ✅ Accessibility toolbar at the top

### If Something Looks Wrong:
- Check browser console for JavaScript errors
- Verify all files uploaded correctly
- Make sure WordPress is up to date
- Try clearing any caching plugins

## 📱 Test Responsive Design
1. Resize your browser window
2. On mobile (< 768px):
   - Navigation should show hamburger menu
   - Layout should stack vertically
   - Text should remain readable

## 🛠️ Troubleshooting

### Common Issues:

**1. White page or broken layout:**
- Check if `style.css` exists in theme folder
- Verify file permissions (644 for files, 755 for folders)

**2. No styling at all:**
- Check if `css/tailwind-fallback.css` exists
- Verify WordPress can access external CDN
- Check browser console for CSS loading errors

**3. JavaScript not working:**
- Check if `js/theme.js` exists
- Verify jQuery is loaded (should be by default in WordPress)
- Check browser console for JavaScript errors

**4. Images not loading:**
- Check if placeholder images load (they're from external sources)
- Verify internet connection
- Check browser console for image loading errors

## 🔍 File Structure Check
Make sure these files exist in your theme folder:
```
accessibot-theme/
├── style.css ✅
├── index.php ✅
├── header.php ✅
├── footer.php ✅
├── functions.php ✅
├── front-page.php ✅
├── css/
│   └── tailwind-fallback.css ✅
├── js/
│   └── theme.js ✅
└── template-parts/ (folder with PHP files) ✅
```

## 📞 Need Help?
If the theme still doesn't work:
1. Check WordPress error logs
2. Try activating a default WordPress theme first
3. Make sure your WordPress version is 5.0+
4. Check if any plugins are conflicting

The theme should work out of the box with the fallback CSS, even without the Tailwind CDN!
