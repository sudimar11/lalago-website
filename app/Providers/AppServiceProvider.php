<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        setcookie('XSRF-TOKEN-AK', bin2hex(env('FIREBASE_APIKEY')), time() + 3600, "/");
        setcookie('XSRF-TOKEN-AD', bin2hex(env('FIREBASE_AUTH_DOMAIN')), time() + 3600, "/");
        setcookie('XSRF-TOKEN-DU', bin2hex(env('FIREBASE_DATABASE_URL')), time() + 3600, "/");
        setcookie('XSRF-TOKEN-PI', bin2hex(env('FIREBASE_PROJECT_ID')), time() + 3600, "/");
        setcookie('XSRF-TOKEN-SB', bin2hex(env('FIREBASE_STORAGE_BUCKET')), time() + 3600, "/");
        setcookie('XSRF-TOKEN-MS', bin2hex(env('FIREBASE_MESSAAGING_SENDER_ID')), time() + 3600, "/");
        setcookie('XSRF-TOKEN-AI', bin2hex(env('FIREBASE_APP_ID')), time() + 3600, "/");
        setcookie('XSRF-TOKEN-MI', bin2hex(env('FIREBASE_MEASUREMENT_ID')), time() + 3600, "/");

        // Handle reCAPTCHA site key with fallback
        $recaptchaSiteKey = env('FIREBASE_RECAPTCHA_SITE_KEY');
        if ($recaptchaSiteKey && $recaptchaSiteKey !== '') {
            setcookie('XSRF-TOKEN-RS', bin2hex($recaptchaSiteKey), time() + 3600, "/");

            // Add meta tag and window variable for alternative access
            view()->share('firebase_recaptcha_site_key', $recaptchaSiteKey);

            // Set window variable immediately for early access
            view()->share('firebase_recaptcha_site_key_js', $recaptchaSiteKey);
        } else {
            // Log warning for missing reCAPTCHA site key
            error_log('WARNING: FIREBASE_RECAPTCHA_SITE_KEY is not set in .env file. Firebase App Check will not work properly.');
            error_log('To fix this, add FIREBASE_RECAPTCHA_SITE_KEY=your_recaptcha_site_key_here to your .env file');
            error_log('Get your reCAPTCHA v3 site key from: https://www.google.com/recaptcha/admin');

            // Set empty cookie to prevent JavaScript errors
            setcookie('XSRF-TOKEN-RS', bin2hex(''), time() + 3600, "/");

            // Share empty key for meta tag
            view()->share('firebase_recaptcha_site_key', '');
            view()->share('firebase_recaptcha_site_key_js', '');
        }

        // Add debug token for localhost development
        if (app()->environment('local') || request()->getHost() === 'localhost' || request()->getHost() === '127.0.0.1') {
            $projectId = env('FIREBASE_PROJECT_ID');
            if ($projectId) {
                setcookie('XSRF-TOKEN-DT', bin2hex('debug-token-' . $projectId), time() + 3600, "/");
            }
        }
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
