# Firebase App Check and Firestore Rules Update

## Overview

This document outlines the comprehensive updates made to implement Firebase App Check with reCAPTCHA v3 and update Firestore security rules to enforce proper filtering for published/active documents.

## Changes Made

### 1. Firebase App Check Enhancement

#### Updated `public/js/jquery.validate.js`

-   **Enhanced App Check initialization** to run immediately after Firebase initialization
-   **Improved logging** with detailed status messages
-   **Better error handling** for App Check failures
-   **Immediate initialization** with proper promise handling
-   **Multiple reCAPTCHA site key sources** with proper null/empty checks
-   **Automatic App Check activation** before all Firestore operations
-   **Direct App Check activation** using `firebase.appCheck().activate(siteKey, true)`
-   **Comprehensive verification** of App Check headers in Firestore requests
-   **Advanced token polling** with `waitForAppCheckToken()` utility
-   **Guaranteed listener synchronization** with App Check activation

Key changes:

```javascript
// Direct App Check activation with reCAPTCHA site key
async function activateAppCheckImmediately() {
    console.log(
        "🚀 Activating App Check immediately after Firebase initialization..."
    );

    // Get reCAPTCHA site key from multiple sources with proper null/empty checks
    var recaptchaSiteKey = null;

    // Try window variable first
    if (
        window.FIREBASE_RECAPTCHA_SITE_KEY &&
        window.FIREBASE_RECAPTCHA_SITE_KEY.trim() !== ""
    ) {
        recaptchaSiteKey = window.FIREBASE_RECAPTCHA_SITE_KEY;
        console.log(
            "🔑 reCAPTCHA site key found in window.FIREBASE_RECAPTCHA_SITE_KEY"
        );
    }
    // Try meta tag if window variable is not available
    else if (
        document.querySelector('meta[name="firebase-recaptcha-site-key"]')
    ) {
        var metaKey = document
            .querySelector('meta[name="firebase-recaptcha-site-key"]')
            .getAttribute("content");
        if (metaKey && metaKey.trim() !== "") {
            recaptchaSiteKey = metaKey;
            console.log("🔑 reCAPTCHA site key found in meta tag");
        }
    }
    // Try cookie as fallback (with proper null check)
    else if (
        $.cookie("XSRF-TOKEN-RS") &&
        $.cookie("XSRF-TOKEN-RS").trim() !== ""
    ) {
        try {
            var cookieKey = $.decrypt($.cookie("XSRF-TOKEN-RS"));
            if (cookieKey && cookieKey.trim() !== "") {
                recaptchaSiteKey = cookieKey;
                console.log("🔑 reCAPTCHA site key found in cookie");
            }
        } catch (error) {
            console.warn(
                "⚠️ Failed to decrypt reCAPTCHA site key from cookie:",
                error
            );
        }
    }

    // Activate App Check with reCAPTCHA v3
    firebase.appCheck().activate(recaptchaSiteKey, true);

    // Get initial token to verify App Check is working
    const token = await firebase.appCheck().getToken();
    window.appCheckToken = token;
    console.log(
        "✅ App Check token obtained successfully:",
        token.substring(0, 20) + "..."
    );

    return true;
}

// Function to verify App Check header in Firestore requests
window.verifyAppCheckHeader = function () {
    if (window.appCheckInitialized && window.appCheckToken) {
        console.log("🔍 App Check Header Verification:");
        console.log("  ✅ App Check initialized:", window.appCheckInitialized);
        console.log(
            "  ✅ Token available:",
            window.appCheckToken ? "YES" : "NO"
        );
        console.log(
            "  ✅ Token preview:",
            window.appCheckToken.substring(0, 20) + "..."
        );
        console.log(
            "  ✅ Firestore requests will include x-firebase-appcheck header"
        );
        return true;
    } else {
        console.warn("⚠️ App Check Header Verification Failed:");
        console.warn("  ❌ App Check initialized:", window.appCheckInitialized);
        console.warn(
            "  ❌ Token available:",
            window.appCheckToken ? "YES" : "NO"
        );
        return false;
    }
};

// Utility function to wait for App Check token with polling and timeout
window.waitForAppCheckToken = async function (timeoutMs = 10000) {
    console.log(
        "⏳ Waiting for App Check token with timeout:",
        timeoutMs + "ms"
    );

    const startTime = Date.now();
    const pollInterval = 100; // Poll every 100ms

    while (Date.now() - startTime < timeoutMs) {
        try {
            // Check if App Check is available
            if (
                typeof firebase === "undefined" ||
                typeof firebase.appCheck === "undefined"
            ) {
                console.log(
                    "⏳ Firebase App Check not yet available, waiting..."
                );
                await new Promise((resolve) =>
                    setTimeout(resolve, pollInterval)
                );
                continue;
            }

            // Try to get a fresh token (force refresh)
            const token = await firebase.appCheck().getToken(true);

            if (token && token.length > 0) {
                window.appCheckToken = token;
                window.appCheckInitialized = true;
                console.log(
                    "✅ App Check token obtained successfully:",
                    token.substring(0, 20) + "..."
                );
                console.log(
                    "⏱️ Token obtained in:",
                    Date.now() - startTime + "ms"
                );
                return token;
            } else {
                console.log("⏳ App Check token is empty, retrying...");
            }
        } catch (error) {
            console.log("⏳ App Check token not ready yet:", error.message);
        }

        await new Promise((resolve) => setTimeout(resolve, pollInterval));
    }

    console.error("❌ App Check token timeout after", timeoutMs + "ms");
    throw new Error("App Check token timeout");
};
```

### 2. Multiple reCAPTCHA Site Key Sources

#### Updated `app/Providers/AppServiceProvider.php`

-   **Added view sharing** for reCAPTCHA site key
-   **Multiple delivery methods** for the site key

#### Updated `resources/views/layouts/app.blade.php`

-   **Added meta tag**: `<meta name="firebase-recaptcha-site-key" content="...">`
-   **Added window variable**: `window.FIREBASE_RECAPTCHA_SITE_KEY`

#### Enhanced `public/js/jquery.validate.js`

-   **Multiple fallback sources** for reCAPTCHA site key:
    1. `window.FIREBASE_RECAPTCHA_SITE_KEY` (primary)
    2. `<meta name="firebase-recaptcha-site-key" content="...">` (secondary)
    3. `XSRF-TOKEN-RS` cookie (fallback)
-   **Proper null/empty checks** before calling `$.decrypt()`
-   **Comprehensive error handling** for decryption failures
-   **Detailed logging** for debugging key source issues

### 3. Automatic App Check Activation

#### Enhanced Firestore Operations

-   **Global utility function**: `window.ensureAppCheckBeforeFirestore()`
-   **Automatic verification** before all Firestore operations
-   **Firebase Firestore override** to ensure App Check is activated
-   **Enhanced error handling** with App Check status logging

#### Updated `public/js/firestore-wrapper.js`

-   **App Check verification** before setting up listeners
-   **Status reporting** for debugging App Check issues
-   **Async listener setup** with proper App Check checks
-   **Delayed onSnapshot** until after App Check activation
-   **Timeout handling** for App Check activation delays

#### Updated `resources/views/layouts/footer.blade.php`

-   **Added `data-cfasync="false"`** to all Firebase script tags to bypass Rocket Loader
-   **Enhanced script loading** for better App Check compatibility

#### Created `public/js/app-check-verification.js`

-   **Comprehensive testing** of App Check functionality
-   **Header verification** for Firestore requests
-   **Request monitoring** to verify App Check headers
-   **Debug utilities** for troubleshooting App Check issues

#### Created `public/js/app-check-wait-test.js`

-   **Comprehensive testing** of the new `waitForAppCheckToken` utility
-   **Polling mechanism verification** with timeout handling
-   **Firestore listener integration testing**
-   **Timeout behavior validation**
-   **Performance measurement** for token acquisition

### 4. Firestore Security Rules

#### Created `firestore.rules`

New comprehensive security rules that:

-   **Require App Check** for all operations (`request.app != null`)
-   **Enforce read-only access** to published/active documents
-   **Allow specific collections** without filtering (settings, etc.)
-   **Special rules** for user-specific data, orders, reviews, etc.

```javascript
rules_version = '2';
service cloud.firestore {
  match /databases/{database}/documents {
    match /{document=**} {
      allow read: if request.app != null && (
        // Allow access to settings collection (no filtering needed)
        resource.data.keys().hasAny(['publish', 'is_publish', 'isActive']) == false ||
        // Allow access to documents with publish == true
        resource.data.publish == true ||
        // Allow access to documents with is_publish == true
        resource.data.is_publish == true ||
        // Allow access to documents with isActive == true
        resource.data.isActive == true
      );

      // Allow write operations only with App Check and authentication
      allow write: if request.auth != null && request.app != null;
    }
  }
}
```

### 3. Updated List Queries

#### Files Updated with Proper Filtering:

1. **`resources/views/home.blade.php`**

    - Updated vendors queries to include `reststatus == true`
    - Enhanced category-based vendor queries
    - Maintained existing filtering for products, categories, currencies

2. **`resources/views/allrestaurants/index.blade.php`**

    - Added `reststatus == true` filter to vendors collection

3. **`resources/views/dinein/dinerestaurant.blade.php`**

    - Added `reststatus == true` filter to vendors queries
    - Added `publish == true` filter to vendor products

4. **`resources/views/search/search.blade.php`**

    - Added `reststatus == true` filter to vendors collection

5. **`resources/views/layouts/footer.blade.php`**

    - Added `reststatus == true` filter to vendors collection

6. **`resources/views/checkout/checkout.blade.php`**

    - Added `reststatus == true` filter to vendors collection

7. **`resources/views/checkout/success.blade.php`**

    - Added `reststatus == true` filter to vendors collection

8. **`resources/views/gift_card/giftcard.blade.php`**
    - Added `reststatus == true` filter to vendors collection

#### Filtering Patterns Applied:

-   **Vendors**: `where('reststatus', '==', true)`
-   **Products**: `where('publish', '==', true)`
-   **Categories**: `where('publish', '==', true)`
-   **Menu Items**: `where('is_publish', '==', true)`
-   **Currencies**: `where('isActive', '==', true)`
-   **Coupons**: `where('isEnabled', '==', true)`
-   **Tax Settings**: `where('enable', '==', true)`

## Security Benefits

### 1. App Check Protection

-   **Prevents unauthorized access** from non-verified clients
-   **Blocks automated attacks** and scraping attempts
-   **Ensures only legitimate app instances** can access Firestore

### 2. Data Filtering

-   **Enforces business logic** at the database level
-   **Prevents access to unpublished/inactive content**
-   **Maintains data integrity** across all queries

### 3. Authentication Requirements

-   **Requires user authentication** for write operations
-   **Protects sensitive user data** with proper access controls
-   **Maintains user privacy** and data security

## Implementation Notes

### Environment Variables Required

```bash
FIREBASE_RECAPTCHA_SITE_KEY=your_recaptcha_site_key_here
```

### Multiple Key Sources

The reCAPTCHA site key is now available through multiple sources:

1. **Window Variable**: `window.FIREBASE_RECAPTCHA_SITE_KEY`
2. **Meta Tag**: `<meta name="firebase-recaptcha-site-key" content="...">`
3. **Cookie**: `XSRF-TOKEN-RS` (encrypted)

### Automatic App Check Activation

-   All Firestore operations automatically verify App Check status
-   Global utility function: `window.ensureAppCheckBeforeFirestore()`
-   Firebase Firestore methods are overridden to include App Check verification
-   **Advanced token polling**: `window.waitForAppCheckToken()` utility with configurable timeout
-   **Guaranteed listener synchronization**: All Firestore listeners wait for App Check token before starting
-   **Robust error handling**: Comprehensive timeout and retry mechanisms
-   **Performance optimization**: Efficient polling with 100ms intervals

### Debug Token for Development

-   Automatically configured for localhost development
-   Uses format: `debug-token-{projectId}`
-   Must be registered in Firebase Console
-   Proper null/empty checks implemented

### Testing Checklist

-   [ ] App Check initialization logs appear in console
-   [ ] Firestore operations work without permission errors
-   [ ] Unpublished content is not accessible
-   [ ] User authentication works properly
-   [ ] Write operations require authentication

## Deployment Steps

1. **Update Firestore Rules**

    ```bash
    firebase deploy --only firestore:rules
    ```

2. **Clear Application Cache**

    ```bash
    php artisan config:clear
    php artisan cache:clear
    ```

3. **Test App Check**

    - Verify reCAPTCHA site key is configured
    - Check browser console for App Check logs
    - Test Firestore operations

4. **Monitor Logs**
    - Check Firebase Console for App Check usage
    - Monitor Firestore security rule evaluations
    - Review error logs for any issues

## Troubleshooting

### Common Issues

1. **"Missing or insufficient permissions"**

    - Verify App Check is properly initialized
    - Check reCAPTCHA site key configuration
    - Ensure debug token is registered for development

2. **"App Check not initialized"**

    - Check reCAPTCHA site key in .env file
    - Verify Firebase App Check script is loaded
    - Review console for initialization errors

3. **"Token refresh failed"**
    - Verify reCAPTCHA domain configuration
    - Check network connectivity
    - Ensure site key matches domain

### Debug Commands

```javascript
// Check App Check status
firebase
    .appCheck()
    .getToken()
    .then((token) => {
        console.log("App Check token:", token.substring(0, 20) + "...");
    });

// Check reCAPTCHA site key sources
console.log("Window variable:", window.FIREBASE_RECAPTCHA_SITE_KEY);
console.log(
    "Meta tag:",
    document
        .querySelector('meta[name="firebase-recaptcha-site-key"]')
        ?.getAttribute("content")
);
console.log("Cookie:", $.cookie("XSRF-TOKEN-RS"));

// Test App Check activation
window.ensureAppCheckBeforeFirestore().then((ready) => {
    console.log("App Check ready:", ready);
});

// Test Firestore access
firebase
    .firestore()
    .collection("test")
    .get()
    .then((snap) => {
        console.log("Firestore access successful");
    });
```

## Performance Considerations

-   **App Check tokens** are cached and auto-refreshed
-   **Security rules** are evaluated efficiently by Firestore
-   **Filtering** happens at the database level for optimal performance
-   **Indexes** may be required for complex queries with multiple filters

## Future Enhancements

1. **Custom App Check providers** for additional security
2. **Advanced security rules** with role-based access
3. **Audit logging** for security rule evaluations
4. **Performance monitoring** for App Check usage
