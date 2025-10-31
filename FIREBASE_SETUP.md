# Firebase App Check Setup Guide

## Problem

You're getting a Firebase permissions error: "Missing or insufficient permissions" because Firebase App Check is not properly configured with reCAPTCHA.

## Solution

### 1. Get a reCAPTCHA Site Key

1. Go to https://www.google.com/recaptcha/admin
2. Sign in with your Google account
3. Click the "+" button to create a new site
4. Choose "reCAPTCHA v3"
5. Add your domain (e.g., `localhost` for development)
6. Accept the terms and click "Submit"
7. Copy the "Site Key" (not the Secret Key)

### 2. Update Your Environment Variables

Add the following line to your `.env` file:

```
FIREBASE_RECAPTCHA_SITE_KEY=your_recaptcha_site_key_here
```

Replace `your_recaptcha_site_key_here` with the actual site key you got from step 1.

### 3. Clear Application Cache

Run these commands to clear any cached configurations:

```bash
php artisan config:clear
php artisan cache:clear
```

### 4. Restart Your Application

Restart your web server to ensure the new environment variable is loaded.

## What Was Updated

1. **Added Firebase App Check script** to `resources/views/layouts/footer.blade.php`
2. **Updated Firebase initialization** in `public/js/jquery.validate.js` to include App Check with reCAPTCHA
3. **Updated AppServiceProvider** to include the reCAPTCHA site key in cookies
4. **Created this setup guide** to help you configure the reCAPTCHA site key

## Testing

After completing the setup:

1. Clear your browser cache
2. Reload your application
3. Check the browser console for any Firebase errors
4. The "Missing or insufficient permissions" error should be resolved

## Notes

-   The reCAPTCHA site key is different from the secret key
-   For development, you can use `localhost` as your domain
-   For production, make sure to add your actual domain to the reCAPTCHA configuration
-   The App Check will only initialize if the reCAPTCHA site key is available
