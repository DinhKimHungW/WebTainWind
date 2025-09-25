# Tech Company Theme

A custom WordPress theme developed for a technology company website. This theme is built from scratch with a focus on performance, responsiveness, and ease of use. It features a single-page homepage layout with editable sections via the WordPress Customizer and uses Tailwind CSS for styling.

## Features

*   **Custom WordPress Theme:** Built from the ground up, with no page builders.
*   **Tailwind CSS:** All styling is done with the modern, utility-first Tailwind CSS framework.
*   **Responsive Design:** Looks great on desktops, tablets, and mobile devices.
*   **Editable Homepage:** All content on the homepage is easily editable through the WordPress Customizer (**Appearance > Customize > Homepage Settings**).
*   **Performance Optimized:** Includes minification for CSS and JavaScript assets. Lazy loading for images is handled automatically by WordPress.
*   **Custom Blog Templates:** Includes templates for a blog archive page and single posts.
*   **Contact Form 7 Integration:** Styled and ready for use with the Contact Form 7 plugin.

## Requirements

*   WordPress 5.5 or higher
*   PHP 7.4 or higher
*   [Node.js and npm](https://nodejs.org/en/) (for the build process)

## Installation

1.  **Download the Theme:** Download the theme files as a `.zip` archive.
2.  **Upload to WordPress:**
    *   In your WordPress admin panel, navigate to **Appearance > Themes**.
    *   Click **Add New**, then **Upload Theme**.
    *   Choose the `tech-company-theme.zip` file and click **Install Now**.
    *   Activate the theme.

## Setup and Configuration

### 1. Install Required Plugin

This theme requires the **Contact Form 7** plugin for the contact section.

*   Navigate to **Plugins > Add New**.
*   Search for "Contact Form 7".
*   Install and activate the plugin.

### 2. Run the Build Process

To compile the theme's CSS and JavaScript assets, you need to run the build process.

1.  **Navigate to the Theme Directory:** Open a terminal and navigate to the theme's root directory (`/wp-content/themes/tech-company-theme/`).
2.  **Install Dependencies:** Run the following command to install the necessary Node.js packages:
    ```bash
    npm install
    ```
3.  **Build Assets:** Run the following command to compile the Tailwind CSS and minify the JavaScript:
    ```bash
    npm run build
    ```
    This will generate `dist/output.css` and `dist/js/main.min.js`, which are the files loaded by the theme.

### 3. Configure the Homepage

All content on the homepage can be edited from the WordPress Customizer.

*   Navigate to **Appearance > Customize**.
*   Open the **Homepage Settings** panel.
*   Here you will find sections to edit the Hero, About Us, Services, and other homepage areas. You can change text and upload images directly from this interface.

### 4. Set up the Contact Form

1.  **Create a Form:** In your WordPress admin, go to **Contact > Add New** to create your contact form. The required fields are:
    *   Full Name (`[text* your-name]`)
    *   Email (`[email* your-email]`)
    *   Phone (`[tel* your-phone]`)
    *   Service of Interest (dropdown - `[select* your-service "Phát triển Website" "Digital Marketing" "Giải pháp Doanh nghiệp"]`)
    *   Message (`[textarea* your-message]`)
2.  **Get the Shortcode:** After saving the form, Contact Form 7 will provide you with a shortcode (e.g., `[contact-form-7 id="123" title="Contact Form 1"]`).
3.  **Update the Theme:** The theme uses a placeholder shortcode. You will need to replace it with your own. The theme will automatically apply the necessary styles.

### 5. Managing Services and Testimonials (Recommended)

The Services and Testimonials sections are currently implemented with static placeholder content directly in the `front-page.php` template. For easier management of these repeating items, we highly recommend using the [Advanced Custom Fields (ACF)](https://www.advancedcustomfields.com/) plugin. You can create a "Repeater" field in ACF to allow clients to easily add, edit, and remove services or testimonials from the WordPress admin panel.

---
*This theme was developed by Jules.*
