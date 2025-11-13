@include('auth.default')

<?php
$countries = file_get_contents(asset('countriesdata.json'));
$countries = json_decode($countries);
$countries = (array) $countries;
$newcountries = array();
$newcountriesjs = array();
foreach ($countries as $keycountry => $valuecountry) {
    $newcountries[$valuecountry->phoneCode] = $valuecountry;
    $newcountriesjs[$valuecountry->phoneCode] = $valuecountry->code;
}
?>
<link href="{{ asset('vendor/select2/dist/css/select2.min.css')}}" rel="stylesheet">
<link href="{{ asset('/css/font-awesome.min.css')}}" rel="stylesheet">
<style>
    /* Spinner styles */
    .btn-loading {
        position: relative;
        pointer-events: none;
        opacity: 0.7;
    }

    .spinner {
        display: inline-block;
        width: 20px;
        height: 20px;
        border: 3px solid rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        border-top-color: #fff;
        animation: spin 0.8s linear infinite;
        margin-right: 8px;
        vertical-align: middle;
    }

    @keyframes spin {
        to {
            transform: rotate(360deg);
        }
    }

    .btn-text {
        vertical-align: middle;
    }
</style>
<div class="login-page vh-100">
    <div class="d-flex align-items-center justify-content-center vh-100">
        <div class="col-md-6">
            <div class="col-10 mx-auto card p-3">
                <h3 class="text-dark my-0 mb-3">{{trans('lang.login')}}</h3>
                <p class="text-50">{{trans('lang.sign_in_to_continue')}}</p>
                <div class="error" id="error"></div>

                <form class="mt-3 mb-4" action="#" onsubmit="return loginClick()" id="login-box">
                    <div class="form-group">
                        <label for="email" class="text-dark">{{trans('lang.user_email')}}</label>
                        <input type="email" placeholder="{{trans('lang.user_email_help_2')}}" class="form-control"
                            id="email" aria-describedby="emailHelp" name="email">
                        <div id="email_required"></div>
                    </div>
                    <div class="form-group">
                        <label for="password" class="text-dark">{{trans('lang.password')}}</label>
                        <input type="password" placeholder="{{trans('lang.user_password_help_2')}}" class="form-control"
                            id="password" name="password">
                        <div class="error" id="password_required"></div>
                    </div>
                    <div class="forgot-password">
                        <p><a href="{{url('forgot-password')}}" class="standard-link"
                                target="_blank">{{trans('lang.forgot_password')}}?</a></p>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg btn-block" id="login_btn">
                        <span class="btn-text">{{trans('lang.log_in')}}</span>
                    </button>
                    <a href="{{route('signup')}}" class="btn btn-primary btn-lg btn-block">{{trans('lang.sign_up')}}</a>
                    <div class="or-line mb-3 mt-3">
                        <span>OR</span>
                    </div>
                    <button type="button" onclick="loginWithPhoneClick()" id="loginphon_btn"
                        class="btn btn-dark btn-lg btn-block text-uppercase waves-effect waves-light btn btn-primary">
                        <i class="fa fa-phone mr-2"> </i> {{ __('Login') }} {{trans('lang.with_phone')}}</button>

                    <!-- <div class="py-2">
                      <button class="btn btn-lg btn-facebook btn-block"><i class="feather-facebook"></i> Connect with Facebook</button>
                    </div> -->
                </form>

                <form class="form-horizontal form-material" name="loginwithphon" id="login-with-phone-box" action="#"
                    style="display:none;">
                    @csrf
                    <div class="box-title m-b-20">{{ __('Login') }}</div>
                    <div class="form-group " id="phone-box">
                        <div class="col-xs-12">
                            <select name="country" id="country_selector">
                                <?php foreach ($newcountries as $keycy => $valuecy) { ?>
                                <?php    $selected = ($valuecy->code == 'PH') ? 'selected' : ''; ?>
                                <option <?php    echo $selected; ?> code="<?php    echo $valuecy->code; ?>"
                                    value="<?php    echo $keycy; ?>">+<?php    echo $valuecy->phoneCode; ?></option>
                                <?php } ?>
                            </select>
                            <input class="form-control" placeholder="{{trans('lang.user_phone')}}" id="phone"
                                type="phone" class="form-control" name="phone" value="{{ old('phone') }}" required
                                autocomplete="phone" autofocus>
                        </div>
                        @error('phone')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <div class="form-group " id="otp-box" style="display:none;">
                        <input class="form-control" placeholder="{{trans('lang.otp')}}" id="verificationcode"
                            type="text" class="form-control" name="otp" value="{{ old('otp') }}" required
                            autocomplete="otp" autofocus>
                    </div>
                    <div id="recaptcha-container"></div>

                    <div class="form-group text-center m-t-20">
                        <div class="col-xs-12">
                            <button type="button" style="display:none;" onclick="applicationVerifier()" id="verify_btn"
                                class="btn btn-dark btn-lg btn-block text-uppercase waves-effect waves-light btn btn-primary">
                                <span class="btn-text">{{trans('lang.otp_verify')}}</span>
                            </button>
                            <button type="button" style="display:none;" onclick="sendOTP()" id="sendotp_btn"
                                class="btn btn-dark btn-lg btn-block text-uppercase waves-effect waves-light btn btn-primary">
                                <span class="btn-text">{{trans('lang.otp_send')}}</span>
                            </button>
                            <div class="or-line mb-3 mt-3">
                                <span>OR</span>
                            </div>
                            <button type="button" onclick="loginBackClick()"
                                class="btn btn-dark btn-lg btn-block text-uppercase waves-effect waves-light btn btn-primary">
                                <i class="fa fa-envelope mr-2"> </i> {{ __('Login') }} {{trans('lang.with_email')}}
                            </button>
                            <div class="error" id="password_required_new"></div>

                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<!-- Error Modal -->
<div class="modal fade" id="errorModal" tabindex="-1" role="dialog" aria-labelledby="errorModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="errorModalLabel">Login Error</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="errorModalMessage">
                <!-- Error message will be inserted here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
</div>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('vendor/select2/dist/js/select2.min.js') }}"></script>
<script src="https://www.gstatic.com/firebasejs/8.9.1/firebase-app.js?v={{ time() }}"></script>

<script src="https://www.gstatic.com/firebasejs/8.9.1/firebase-firestore.js?v={{ time() }}"></script>

<script src="https://www.gstatic.com/firebasejs/8.9.1/firebase-storage.js?v={{ time() }}"></script>

<script src="https://www.gstatic.com/firebasejs/8.9.1/firebase-auth.js?v={{ time() }}"></script>

<script src="https://www.gstatic.com/firebasejs/8.9.1/firebase-database.js?v={{ time() }}"></script>
<!-- <script src="https://www.gstatic.com/firebasejs/8.9.1/firebase-messaging.js?v={{ time() }}"></script> -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/3.1.9-1/crypto-js.js"></script>

<script src="{{ asset('js/crypto-js.js') }}?v={{ time() }}"></script>
<script src="{{ asset('js/jquery.cookie.js') }}?v={{ time() }}"></script>

<script type="text/javascript">
    console.log("🚀 Initializing Firebase for login...");

    var firebaseConfig = {
        apiKey: "{{ env('FIREBASE_APIKEY') }}",
        authDomain: "{{ env('FIREBASE_AUTH_DOMAIN') }}",
        databaseURL: "{{ env('FIREBASE_DATABASE_URL') }}",
        projectId: "{{ env('FIREBASE_PROJECT_ID') }}",
        storageBucket: "{{ env('FIREBASE_STORAGE_BUCKET') }}",
        messagingSenderId: "{{ env('FIREBASE_MESSAGING_SENDER_ID') }}",
        appId: "{{ env('FIREBASE_APP_ID') }}",
        measurementId: "{{ env('FIREBASE_MEASUREMENT_ID') }}"
    };

    const wasFirebaseUninitialized = !firebase.apps.length;
    const firebaseApp = wasFirebaseUninitialized
        ? firebase.initializeApp(firebaseConfig)
        : firebase.app();

    if (wasFirebaseUninitialized) {
        console.log("✅ Firebase initialized successfully for login.");

        // Set Firebase Auth persistence to LOCAL (keeps user logged in)
        firebaseApp.auth().setPersistence(firebase.auth.Auth.Persistence.LOCAL)
            .then(() => {
                console.log("✅ Firebase Auth persistence set to LOCAL for login");
            })
            .catch((error) => {
                console.error("❌ Error setting auth persistence:", error);
            });
    } else {
        console.log("ℹ️ Reusing existing Firebase app for login.");
    }

    const firebaseAuth = firebaseApp.auth();

    const appEnv = "{{ config('app.env') }}";
    const useTestOtpFlag = "{{ env('USE_TEST_OTP', false) ? 'true' : 'false' }}" === "true";
    const isOtpTestMode = useTestOtpFlag && appEnv !== 'production';
    const testOtpCode = "{{ env('TEST_OTP_CODE', '123456') }}";
    window.IS_OTP_TEST_MODE = isOtpTestMode;
    window.TEST_OTP_CODE = testOtpCode;

    if (isOtpTestMode && firebaseAuth.settings) {
        firebaseAuth.settings.appVerificationDisabledForTesting = true;
        console.warn("🧪 OTP test mode enabled for login: using simulated phone auth.");
        console.warn("ℹ️ Use test OTP code:", testOtpCode);
    }

    let recaptchaVerifierInstance = null;
    let recaptchaWidgetId = null;
    let recaptchaRenderPromise = null;

    var database = firebase.firestore();

    // Function to show loading spinner on button
    function showButtonLoading(buttonId) {
        var button = $('#' + buttonId);
        button.addClass('btn-loading');
        button.prop('disabled', true);
        var btnText = button.find('.btn-text');
        if (btnText.length) {
            btnText.before('<span class="spinner"></span>');
        }
    }

    // Function to hide loading spinner on button
    function hideButtonLoading(buttonId) {
        var button = $('#' + buttonId);
        button.removeClass('btn-loading');
        button.prop('disabled', false);
        button.find('.spinner').remove();
    }

    // Function to show error dialog
    function showErrorDialog(message) {
        // Replace \n with <br> for proper line breaks in HTML
        var formattedMessage = message.replace(/\n/g, '<br>');
        $('#errorModalMessage').html(formattedMessage);
        $('#errorModal').modal('show');
    }

    // Function to get user-friendly error message
    function getFirebaseErrorMessage(errorCode, errorMessage) {
        const errorMessages = {
            'auth/user-not-found': 'No account found with this email address. Please check your email or sign up.',
            'auth/wrong-password': 'Invalid password. Please try again. If you recently reset your password, please use the new password.',
            'auth/invalid-credential': 'Invalid login credentials. Please check your email and password. If you just reset your password, make sure you\'re using the new one.',
            'auth/invalid-email': 'Please enter a valid email address.',
            'auth/user-disabled': 'This account has been disabled. Please contact support.',
            'auth/too-many-requests': 'Too many failed login attempts. Please try again later or reset your password.',
            'auth/network-request-failed': 'Network error. Please check your internet connection and try again.',
            'auth/operation-not-allowed': 'Email/password login is not enabled. Please contact support.',
            'auth/internal-error': 'Invalid login credentials. Please check your email and password. If you recently reset your password, make sure you completed the reset process and are using the new password.',
        };

        // Check if the error message contains specific keywords for better error handling
        if (errorMessage && errorMessage.includes('INVALID_LOGIN_CREDENTIALS')) {
            return 'The email or password you entered is incorrect. If you recently reset your password, please make sure you:\n1. Clicked the reset link in your email\n2. Set a new password\n3. Are using the new password to login';
        }

        return errorMessages[errorCode] || 'An unexpected error occurred. Please try again.';
    }

    function loginClick() {

        var email = $("#email").val();
        if (email == '') {
            $('#email_required').text('Please Enter Email Id');
            return false;
        }
        var password = $("#password").val();
        if (password == '') {
            $('#password_required').text('Please Enter Password');
            return false;
        }

        // Clear any previous errors
        $('#email_required').text('');
        $('#password_required').text('');

        // Show loading spinner
        showButtonLoading('login_btn');

        firebaseAuth.signInWithEmailAndPassword(email, password).then(function (result) {

            var userEmail = result.user.email;

            console.log('Accessing collection: users, where email ==', userEmail, 'and active == true');
            database.collection("users").where("email", "==", userEmail).where('active', '==', true).get().then(async function (snapshots) {
                if (snapshots.docs.length) {

                    var userData = snapshots.docs[0].data();
                    console.log(userData);

                    // Check if user is a customer
                    if (userData.role != "customer") {
                        hideButtonLoading('login_btn');
                        showErrorDialog('This account is not authorized for customer access. Please use the appropriate portal.');
                        return;
                    }

                    var userToken = result.user.getIdToken();

                    var uid = result.user.uid;


                    var user = userData.id;

                    var firstName = userData.firstName;

                    var lastName = userData.lastName;

                    var imageURL = userData.profilePictureURL;

                    var url = "{{route('setToken')}}";
                    /*database.collection('users').doc(uid).update({'fcmToken':currentToken}).then(function(result) {*/
                    $.ajax({

                        type: 'POST',

                        url: url,

                        data: {
                            id: uid,
                            userId: user,
                            email: email,
                            password: password,
                            firstName: firstName,
                            lastName: lastName,
                            profilePicture: imageURL
                        },

                        headers: {

                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

                        },

                        success: function (data) {

                            if (data.access) {
                                // Keep spinner showing while redirecting
                                window.location = "{{url('/')}}";

                            } else {
                                // Hide spinner if access denied
                                hideButtonLoading('login_btn');
                                showErrorDialog(data.message || 'Login failed. Please try again.');
                            }

                        },

                        error: function (xhr, status, error) {
                            // Hide spinner on error
                            hideButtonLoading('login_btn');

                            console.error('Login error:', xhr.responseText);

                            var errorMessage = 'Login failed. Please try again.';

                            // Try to get error message from response
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                errorMessage = xhr.responseJSON.message;
                            } else if (xhr.status === 500) {
                                errorMessage = 'Server error occurred. Please try again later or contact support.';
                            } else if (xhr.status === 0) {
                                errorMessage = 'Network error. Please check your internet connection.';
                            }

                            showErrorDialog(errorMessage);
                        }

                        /* }) */

                    });


                } else {
                    // No user found in Firestore
                    hideButtonLoading('login_btn');
                    showErrorDialog('User account not found or inactive. Please contact support if you believe this is an error.');
                }
            }).catch(function (error) {
                // Error querying Firestore
                hideButtonLoading('login_btn');
                console.error('Firestore query error:', error);
                showErrorDialog('Error accessing user data. Please try again.');
            })


        })

            .catch(function (error) {

                console.log(error);

                // Hide loading spinner
                hideButtonLoading('login_btn');

                // Clear any inline errors
                $("#password_required").html('');
                $("#email_required").html('');

                // Get user-friendly error message
                var errorMessage = getFirebaseErrorMessage(error.code, error.message);

                // Show error dialog
                showErrorDialog(errorMessage);

            });

        return false;

    }

    let isLoginOtpSending = false;
    let loginNextOtpEpoch = 0;
    let loginCooldownInterval = null;

    function startLoginCooldown(seconds) {
        clearInterval(loginCooldownInterval);

        const button = jQuery('#sendotp_btn');
        let remaining = seconds;

        button.prop('disabled', true);
        button.text("{{ trans('lang.otp_send') }} (" + remaining + "s)");

        loginCooldownInterval = setInterval(function () {
            remaining -= 1;

            if (remaining <= 0) {
                clearInterval(loginCooldownInterval);
                button.text("{{ trans('lang.otp_send') }}");
                return;
            }

            button.text("{{ trans('lang.otp_send') }} (" + remaining + "s)");
        }, 1000);
    }

    function cleanupLoginCooldown() {
        clearInterval(loginCooldownInterval);
        const button = jQuery('#sendotp_btn');
        button.text("{{ trans('lang.otp_send') }}");
        button.prop('disabled', false);
    }

    function loginWithPhoneClick() {
        jQuery("#login-box").hide();
        jQuery("#login-with-phone-box").show();
        jQuery("#phone-box").show();
        jQuery("#sendotp_btn").show();
    }

    function loginBackClick() {
        jQuery("#login-box").show();
        jQuery("#login-with-phone-box").hide();
        jQuery("#sendotp_btn").hide();
    }

    function normalizePhoneNumber(rawValue) {
        if (typeof rawValue !== 'string') {
            return '';
        }

        return rawValue.replace(/\s+/g, '').replace(/[^\d]/g, '');
    }

    function isValidLocalPhone(localNumber) {
        if (!localNumber) {
            return false;
        }

        return localNumber.length >= 6 && localNumber.length <= 15;
    }

    function ensureRecaptchaContainerVisible(container) {
        if (container.hasAttribute('hidden')) {
            container.removeAttribute('hidden');
        }
        const currentDisplay = window.getComputedStyle(container).display;
        if (currentDisplay === 'none') {
            container.style.display = 'block';
        }
    }

    function createRecaptchaVerifier(containerId) {
        if (isOtpTestMode) {
            // Test mode skips reCAPTCHA entirely.
            return null;
        }

        const container = document.getElementById(containerId);
        if (!container) {
            throw new Error('reCAPTCHA container element not found.');
        }

        ensureRecaptchaContainerVisible(container);

        if (recaptchaVerifierInstance) {
            if (typeof grecaptcha !== 'undefined' && recaptchaWidgetId !== null) {
                try {
                    grecaptcha.reset(recaptchaWidgetId);
                } catch (resetError) {
                    console.warn('Unable to reset existing reCAPTCHA widget.', resetError);
                }
            }
            return recaptchaVerifierInstance;
        }

        recaptchaVerifierInstance = new firebase.auth.RecaptchaVerifier(containerId, {
            'size': 'invisible',
            'callback': () => { },
        }, firebaseApp);

        recaptchaRenderPromise = recaptchaVerifierInstance.render()
            .then((widgetId) => {
                recaptchaWidgetId = widgetId;
                ensureRecaptchaContainerVisible(container);
            })
            .catch((renderError) => {
                console.error('Failed to render reCAPTCHA widget:', renderError);
                throw renderError;
            });

        return recaptchaVerifierInstance;
    }

    function simulateTestSignIn(phoneNumber) {
        console.warn("Simulating phone auth in test mode for number:", phoneNumber);
        const sanitizedPhone = phoneNumber || '';
        const mockUserId = sanitizedPhone.replace(/\D/g, '') || 'test-user';

        return Promise.resolve({
            verificationId: 'test-verification-id',
            phoneNumber: sanitizedPhone,
            confirm: async (code) => {
                if (testOtpCode && code !== testOtpCode) {
                    throw new Error('Invalid test OTP code provided.');
                }

                return {
                    user: {
                        uid: `test-${mockUserId}`,
                        phoneNumber: sanitizedPhone,
                    },
                };
            },
        });
    }

    // Unified entry point: uses simulated sign-in during test mode, real OTP otherwise.
    async function adaptiveSignInWithPhoneNumber(phoneNumber) {
        if (isOtpTestMode) {
            return simulateTestSignIn(phoneNumber);
        }

        const recaptchaVerifier = createRecaptchaVerifier('recaptcha-container');
        if (recaptchaRenderPromise) {
            await recaptchaRenderPromise;
        }
        return firebaseAuth.signInWithPhoneNumber(phoneNumber, recaptchaVerifier);
    }

    async function sendOTP() {

        const rawLocalNumber = jQuery("#phone").val();
        const countryCode = jQuery("#country_selector").val();

        if (!rawLocalNumber || !countryCode) {
            showErrorDialog("Please enter a valid phone number.");
            return;
        }

        const localNumber = normalizePhoneNumber(rawLocalNumber);

        if (!isValidLocalPhone(localNumber)) {
            showErrorDialog("Please enter a valid phone number.");
            return;
        }

        if (isLoginOtpSending) {
            return;
        }

        const now = Date.now();
        if (loginNextOtpEpoch && now < loginNextOtpEpoch) {
            const waitSeconds = Math.ceil((loginNextOtpEpoch - now) / 1000);
            showErrorDialog("Please wait " + waitSeconds + " seconds before requesting another OTP.");
            return;
        }

        isLoginOtpSending = true;
        showButtonLoading('sendotp_btn');

        try {
            const phoneNumber = '+' + countryCode + localNumber;
            const snapshots = await database.collection("users").where("phoneNumber", "==", phoneNumber).where("role", "==", 'customer').where('active', '==', true).get();

            if (!snapshots.docs.length) {
                showErrorDialog("User not found. Please check your phone number or sign up.");
                return;
            }

            let confirmationResult;
            try {
                if (isOtpTestMode) {
                    console.log("🧪 Simulating OTP send in test mode for login.");
                }
                confirmationResult = await adaptiveSignInWithPhoneNumber(phoneNumber);
            } catch (signInError) {
                console.error('Error initializing OTP:', signInError);
                const errorMessage = isOtpTestMode
                    ? (signInError.message || "Unable to simulate verification. Check USE_TEST_OTP settings.")
                    : "Failed to prepare OTP verification. Please refresh and try again.";
                showErrorDialog(errorMessage);
                return;
            }

            window.confirmationResult = confirmationResult;

            loginNextOtpEpoch = Date.now() + 60000;
            startLoginCooldown(60);

            if (confirmationResult.verificationId) {
                console.log("confirmationResult.verificationId " + confirmationResult.verificationId);

                jQuery("#phone-box").hide();
                jQuery("#otp-box").show();
                jQuery("#verify_btn").show();
                jQuery("#sendotp_btn").hide();
            }
        } catch (error) {
            console.error('Error sending OTP:', error);
            if (error && error.code === 'auth/too-many-requests') {
                showErrorDialog("Too many attempts were detected from this device. Please wait a few minutes before trying again, or try a different browser/device.");
            } else {
                showErrorDialog("Failed to send OTP. Please try again.");
            }
        } finally {
            hideButtonLoading('sendotp_btn');
            isLoginOtpSending = false;

            if (!loginNextOtpEpoch || Date.now() >= loginNextOtpEpoch) {
                cleanupLoginCooldown();
            }
        }
    }

    function applicationVerifier() {
        // Show loading spinner
        showButtonLoading('verify_btn');

        const verificationCode = document.getElementById("verificationcode").value;
        const confirmPromise = window.confirmationResult.confirm(verificationCode);

        confirmPromise
            .then(function (result) {

                database.collection("users").where('phoneNumber', '==', result.user.phoneNumber).get().then(async function (snapshots_login) {
                    userData = snapshots_login.docs[0].data();
                    if (userData) {
                        if (userData.role == "customer") {
                            var uid = result.user.uid;
                            var user = result.user.uid;
                            var firstName = userData.firstName;

                            var lastName = userData.lastName;
                            var imageURL = userData.profilePictureURL;
                            var url = "{{route('setToken')}}";
                            $.ajax({
                                type: 'POST',
                                url: url,
                                data: {
                                    id: uid,
                                    userId: user,
                                    email: userData.phoneNumber,
                                    password: '',
                                    firstName: firstName,
                                    lastName: lastName,
                                    profilePicture: imageURL
                                },
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                success: function (data) {
                                    if (data.access) {
                                        window.location = "{{url('/')}}";
                                    }
                                },
                                error: function (error) {
                                    // Hide loading spinner on error
                                    hideButtonLoading('verify_btn');
                                    showErrorDialog("Failed to verify. Please try again.");
                                }
                            });
                        } else {
                            // Hide loading spinner
                            hideButtonLoading('verify_btn');
                            showErrorDialog("User not found. Please check your credentials.");
                        }
                    }
                })
            }).catch(function (error) {
                // Hide loading spinner on error
                hideButtonLoading('verify_btn');
                showErrorDialog("Invalid verification code. Please try again.");
            });
    }


    var newcountriesjs = '<?php echo json_encode($newcountriesjs); ?>';
    var newcountriesjs = JSON.parse(newcountriesjs);

    function formatState(state) {

        if (!state.id) {
            return state.text;
        }
        var baseUrl = "{{ url('/') }}/flags/120/";
        var $state = $(
            '<span><img src="' + baseUrl + '/' + newcountriesjs[state.element.value].toLowerCase() + '.png" class="img-flag" /> ' + state.text + '</span>'
        );
        return $state;
    }

    function formatState2(state) {
        if (!state.id) {
            return state.text;
        }

        var baseUrl = "{{ url('/') }}/flags/120/"
        var $state = $(
            '<span><img class="img-flag" /> <span></span></span>'
        );
        $state.find("span").text(state.text);
        $state.find("img").attr("src", baseUrl + "/" + newcountriesjs[state.element.value].toLowerCase() + ".png");

        return $state;
    }

    jQuery(document).ready(function () {

        jQuery("#country_selector").select2({
            templateResult: formatState,
            templateSelection: formatState2,
            placeholder: "Select Country",
            allowClear: true
        });

    });
</script>