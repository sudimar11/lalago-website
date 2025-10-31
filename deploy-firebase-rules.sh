#!/bin/bash

# Firebase App Check and Rules Deployment Script
# This script helps deploy Firestore rules and verify the setup

echo "🚀 Starting Firebase App Check and Rules Deployment..."

# Check if Firebase CLI is installed
if ! command -v firebase &> /dev/null; then
    echo "❌ Firebase CLI is not installed. Please install it first:"
    echo "npm install -g firebase-tools"
    exit 1
fi

# Check if user is logged in to Firebase
if ! firebase projects:list &> /dev/null; then
    echo "❌ Not logged in to Firebase. Please login first:"
    echo "firebase login"
    exit 1
fi

echo "✅ Firebase CLI is ready"

# Deploy Firestore rules
echo "📋 Deploying Firestore security rules..."
firebase deploy --only firestore:rules

if [ $? -eq 0 ]; then
    echo "✅ Firestore rules deployed successfully"
else
    echo "❌ Failed to deploy Firestore rules"
    exit 1
fi

# Clear Laravel cache
echo "🧹 Clearing Laravel cache..."
php artisan config:clear
php artisan cache:clear

echo "✅ Cache cleared"

# Check environment variables
echo "🔍 Checking environment variables..."

if [ -z "$FIREBASE_RECAPTCHA_SITE_KEY" ]; then
    echo "⚠️  WARNING: FIREBASE_RECAPTCHA_SITE_KEY is not set"
    echo "   Please add it to your .env file:"
    echo "   FIREBASE_RECAPTCHA_SITE_KEY=your_recaptcha_site_key_here"
else
    echo "✅ FIREBASE_RECAPTCHA_SITE_KEY is configured"
fi

# Display next steps
echo ""
echo "🎯 Deployment completed successfully!"
echo ""
echo "📋 Next steps:"
echo "1. Verify reCAPTCHA site key is configured in .env file"
echo "2. Test the application in your browser"
echo "3. Check browser console for App Check logs"
echo "4. Verify Firestore operations work without permission errors"
echo ""
echo "🔍 To test App Check, open browser console and run:"
echo "   firebase.appCheck().getToken().then(token => console.log('App Check token:', token.substring(0, 20) + '...'));"
echo ""
echo "📊 Monitor App Check usage in Firebase Console:"
echo "   https://console.firebase.google.com/project/YOUR_PROJECT/appcheck"
echo ""
echo "📚 For troubleshooting, see: FIREBASE_APP_CHECK_AND_RULES_UPDATE.md"


