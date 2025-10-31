# Firebase App Check Setup Guide

## Overview
This guide helps you set up Firebase App Check with reCAPTCHA v3 and debug tokens to resolve "Missing or insufficient permissions" errors.

## Prerequisites
- Firebase project with Firestore enabled
- reCAPTCHA v3 site key
- Access to Firebase Console

## Step 1: Get reCAPTCHA Site Key

1. Go to https://www.google.com/recaptcha/admin
2. Sign in with your Google account
3. Click "+" to create a new site
4. Choose "reCAPTCHA v3"
5. Add your domains:
   - For development: `localhost`, `127.0.0.1`
   - For production: your actual domain
6. Accept terms and click "Submit"
7. Copy the "Site Key" (not Secret Key)

## Step 2: Configure Environment Variables

Add to your `.env` file:
```
FIREBASE_RECAPTCHA_SITE_KEY=your_recaptcha_site_key_here
```

## Step 3: Set Up Debug Tokens (Development)

### Option A: Firebase Console
1. Go to Firebase Console → App Check
2. Click "Get started"
3. Add debug token: `debug-token-your-project-id`
4. Save the configuration

### Option B: Firebase CLI
```bash
firebase apps:sdkconfig web
firebase appcheck:debug-tokens:add debug-token-your-project-id
```

## Step 4: Update Firebase Security Rules

In Firebase Console → Firestore → Rules, ensure your rules allow App Check:

```javascript
rules_version = '2';
service cloud.firestore {
  match /databases/{database}/documents {
    // Allow read/write if App Check is verified
    match /{document=**} {
      allow read, write: if request.auth != null && request.app != null;
    }
  }
}
```

## Step 5: Clear Cache and Restart

```bash
php artisan config:clear
php artisan cache:clear
```

## What Was Implemented

### 1. Enhanced App Check Initialization
- Async initialization with comprehensive logging
- reCAPTCHA v3 provider integration
- Debug token support for localhost
- Token validation and error handling

### 2. Firestore Wrapper Utility
- Ensures App Check is initialized before any Firestore calls
- Comprehensive logging for all listeners
- Automatic retry and error handling
- Project and token verification

### 3. Google Maps Integration
- Waits for App Check before loading Google Maps
- Uses Firestore wrapper for API key retrieval
- Proper async/await pattern with error handling

## Testing

### Check Console Logs
Look for these log messages:
- 🔐 App Check initialization
- ✅ App Check token obtained
- 🎯 Firestore Wrapper ready
- 📡 Listener registration
- ✅ Data received

### Verify App Check Status
```javascript
// In browser console
firebase.appCheck().getToken().then(token => {
    console.log('App Check token:', token.substring(0, 20) + '...');
});
```

### Test Firestore Access
```javascript
// Should work without permission errors
firebase.firestore().collection('test').get().then(snap => {
    console.log('Firestore access successful');
});
```

## Troubleshooting

### "Missing or insufficient permissions"
1. Verify reCAPTCHA site key is correct
2. Check App Check is enabled in Firebase Console
3. Ensure debug token is registered for localhost
4. Clear browser cache and reload

### "App Check not initialized"
1. Check reCAPTCHA site key in .env
2. Verify Firebase App Check script is loaded
3. Check console for initialization errors

### "Token refresh failed"
1. Verify reCAPTCHA domain configuration
2. Check network connectivity
3. Ensure site key matches domain

## Production Deployment

1. Update reCAPTCHA domains to include production domain
2. Remove debug token configuration
3. Update Firebase security rules
4. Test thoroughly in staging environment

## Security Notes

- Never expose reCAPTCHA secret key in client-side code
- Use environment variables for all sensitive configuration
- Regularly rotate App Check tokens
- Monitor App Check usage in Firebase Console
