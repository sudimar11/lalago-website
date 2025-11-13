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
    /* Circular Progress Bar Overlay */
    .loading-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.7);
        z-index: 9999;
        justify-content: center;
        align-items: center;
    }

    .loading-overlay.active {
        display: flex;
    }

    .loading-content {
        text-align: center;
    }

    .circular-progress {
        width: 80px;
        height: 80px;
        margin: 0 auto 20px;
        position: relative;
    }

    .circular-progress svg {
        width: 100%;
        height: 100%;
        transform: rotate(-90deg);
    }

    .circular-progress circle {
        fill: none;
        stroke-width: 4;
        stroke-linecap: round;
    }

    .circular-progress .progress-bg {
        stroke: rgba(255, 255, 255, 0.2);
    }

    .circular-progress .progress-bar {
        stroke: #4CAF50;
        stroke-dasharray: 251.2;
        stroke-dashoffset: 251.2;
        animation: progress 2s ease-in-out infinite;
    }

    @keyframes progress {
        0% {
            stroke-dashoffset: 251.2;
            transform: rotate(0deg);
        }

        50% {
            stroke-dashoffset: 62.8;
            transform: rotate(45deg);
        }

        100% {
            stroke-dashoffset: 251.2;
            transform: rotate(360deg);
        }
    }

    .loading-text {
        color: white;
        font-size: 18px;
        font-weight: 500;
        margin-top: 10px;
    }

    .loading-subtext {
        color: rgba(255, 255, 255, 0.8);
        font-size: 14px;
        margin-top: 5px;
    }

    /* Spinner Alternative */
    .spinner {
        width: 80px;
        height: 80px;
        margin: 0 auto 20px;
        border: 6px solid rgba(255, 255, 255, 0.2);
        border-top-color: #4CAF50;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        to {
            transform: rotate(360deg);
        }
    }

    /* Error Dialog Modal */
    .error-dialog-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.7);
        z-index: 10000;
        justify-content: center;
        align-items: center;
    }

    .error-dialog-overlay.active {
        display: flex;
    }

    .error-dialog {
        background: white;
        border-radius: 10px;
        padding: 30px;
        max-width: 450px;
        width: 90%;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
        animation: slideDown 0.3s ease-out;
    }

    @keyframes slideDown {
        from {
            transform: translateY(-50px);
            opacity: 0;
        }

        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    .error-dialog-icon {
        width: 60px;
        height: 60px;
        margin: 0 auto 20px;
        background: #ff5252;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 30px;
    }

    .error-dialog-title {
        font-size: 22px;
        font-weight: 600;
        color: #333;
        text-align: center;
        margin-bottom: 15px;
    }

    .error-dialog-message {
        font-size: 16px;
        color: #666;
        text-align: center;
        margin-bottom: 25px;
        line-height: 1.5;
    }

    .error-dialog-button {
        width: 100%;
        padding: 12px 20px;
        background: #ff5252;
        color: white;
        border: none;
        border-radius: 5px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.3s;
    }

    .error-dialog-button:hover {
        background: #e64545;
    }
</style>

<div class="siddhi-signup login-page vh-100">


    <div class="d-flex align-items-center justify-content-center py-3">

        <div class="col-md-6">

            <div class="col-10 mx-auto card p-3">

                <h3 class="text-dark my-0 mb-3">{{trans('lang.sign_up_with_us')}}</h3>

                <p class="text-50">{{trans('lang.sign_up_to_continue')}}</p>

                <div class="error" id="field_error"></div>

                <form class="mt-3 mb-4" action="javascript:void(0)" onsubmit="return signupClick()">


                    <div class="form-group" id="firstName_div">

                        <label for="firstName" class="text-dark">{{trans('lang.first_name')}}</label>

                        <input type="text" placeholder="Enter FirstName" class="form-control" id="firstName" required>
                        <input type="hidden" id="hidden_fName" />
                    </div>

                    <div class="form-group" id="lastName_div">

                        <label for="lastName" class="text-dark">{{trans('lang.last_name')}}</label>

                        <input type="text" placeholder="Enter LastName" class="form-control" id="lastName" required>
                        <input type="hidden" id="hidden_lName" />
                    </div>

                    <div class="form-group" id="email_div">

                        <label for="email" class="text-dark">{{trans('lang.email_address')}}</label>

                        <input type="email" placeholder="Enter Email Address" class="form-control" id="email" required
                            autocomplete="new-password" onkeyup="checkEmail(this.value)">

                    </div>

                    {{--<div class="form-group">

                        <label for="mobileNumber" class="text-dark">{{trans('lang.mobile_number')}}</label>

                        <input type="text" placeholder="Enter Mobile" class="form-control" id="mobileNumber"
                            pattern="[0-9]+" minlength="4" maxlength="15" required>

                    </div>--}}


                    <div class="form-group" id="phone-box">
                        <div class="col-xs-12">

                            <select name="country" id="country_selector">
                                <?php foreach ($newcountries as $keycy => $valuecy) { ?>
                                <?php    $selected = ($valuecy->code == 'PH') ? 'selected' : ''; ?>
                                <option <?php    echo $selected; ?> code="<?php    echo $valuecy->code; ?>"
                                    value="<?php    echo $keycy; ?>">+<?php    echo $valuecy->phoneCode; ?></option>
                                <?php } ?>
                            </select>
                            <input class="form-control" placeholder="{{trans('lang.user_phone')}}" id="mobileNumber"
                                type="phone" name="mobileNumber" value="{{ old('mobileNumber') }}" required
                                autocomplete="mobileNumber">
                        </div>

                        @error('phone')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="form-group" id="pass_div">

                        <label for="password" class="text-dark">{{trans('lang.password')}}</label>

                        <input type="password" placeholder="Enter Password" class="form-control" id="password"
                            minlength="8" required autocomplete="new-password">

                    </div>

                    <div class="form-group" id="referral_div">

                        <label for="referral_code" class="text-dark">{{trans('lang.referral_code')}}
                            ({{trans('lang.optional')}})</label>

                        <input type="text" placeholder="Enter Referral Code" class="form-control" id="referral_code">
                        <input type="hidden" id="hidden_referral" />
                    </div>

                    <div class="form-group">

                        <input type="hidden" name="email_valid" id="email_valid" value="1">

                    </div>
                    <div class="form-group " id="otp-box" style="display:none;">
                        <input class="form-control" placeholder="{{trans('lang.otp')}}" id="verificationcode"
                            type="text" class="form-control" name="otp" value="{{ old('otp') }}" autocomplete="otp">
                        <div class="otp_error">

                        </div>
                    </div>
                    <div id="recaptcha-container"></div>


                    <button type="submit" class="btn btn-primary btn-lg btn-block btn-sign-up" id="btn-sign-up">

                        {{trans('lang.sign_up')}}

                    </button>

                    <button type="button" class="btn btn-primary btn-lg btn-block btn-sign-up" onclick="sendOTP()"
                        id="send-code" style="display:none">

                        {{trans('lang.otp_send')}}

                    </button>
                    <button type="button" style="display:none;" onclick="applicationVerifier()" id="verify_btn"
                        class="btn btn-dark btn-lg btn-block text-uppercase waves-effect waves-light btn btn-primary">{{trans('lang.otp_verify')}}
                    </button>

                </form>

                <div class="or-line mb-4">
                    <span>OR</span>
                </div>

                <div class="new-acc d-flex align-items-center justify-content-center">

                    <a href="#" class="btn btn-primary" id="btn-signup-phone" onclick="signupWithPhone()">

                        <i class="fa fa-phone"> </i> {{trans('lang.sinup_with_phone')}}

                    </a>

                </div>
                <div class="new-acc d-flex align-items-center justify-content-center">

                    <a href="#" class="btn btn-primary" id="btn-signup-email" onclick="signupWithEmail()"
                        style="display:none">

                        <i class="fa fa-envelope"> </i> {{trans('lang.signup_with_email')}}

                    </a>

                </div>


            </div>

            <div class="new-acc d-flex align-items-center justify-content-center mt-4 mb-3">

                <a href="{{url('login')}}">

                    <p class="text-center m-0"> {{trans('lang.already_an_account')}} {{trans('lang.sign_in')}}</p>

                </a>

            </div>

        </div>

    </div>

</div>

<!-- Loading Overlay with Circular Progress -->
<div class="loading-overlay" id="loadingOverlay">
    <div class="loading-content">
        <div class="circular-progress">
            <svg viewBox="0 0 80 80">
                <circle class="progress-bg" cx="40" cy="40" r="36"></circle>
                <circle class="progress-bar" cx="40" cy="40" r="36"></circle>
            </svg>
        </div>
        <div class="loading-text">Creating your account...</div>
        <div class="loading-subtext">Please wait</div>
    </div>
</div>

<!-- Error Dialog Modal -->
<div class="error-dialog-overlay" id="errorDialog">
    <div class="error-dialog">
        <div class="error-dialog-icon">
            <i class="fa fa-exclamation-triangle"></i>
        </div>
        <div class="error-dialog-title" id="errorTitle">Oops! Something went wrong</div>
        <div class="error-dialog-message" id="errorMessage">Please try again.</div>
        <button class="error-dialog-button" onclick="closeErrorDialog()">OK</button>
    </div>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="{{ asset('vendor/select2/dist/js/select2.min.js') }}"></script>

<script src="https://www.gstatic.com/firebasejs/8.9.1/firebase-app.js?v={{ time() }}"></script>
<script src="https://www.gstatic.com/firebasejs/8.9.1/firebase-firestore.js?v={{ time() }}"></script>
<script src="https://www.gstatic.com/firebasejs/8.9.1/firebase-storage.js?v={{ time() }}"></script>
<script src="https://www.gstatic.com/firebasejs/8.9.1/firebase-auth.js?v={{ time() }}"></script>
<script src="https://www.gstatic.com/firebasejs/8.9.1/firebase-database.js?v={{ time() }}"></script>
<script src="{{ asset('js/crypto-js.js') }}?v={{ time() }}"></script>
<script src="{{ asset('js/jquery.cookie.js') }}?v={{ time() }}"></script>

<script type="text/javascript">
    console.log("🚀 Initializing Firebase for signup...");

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
        console.log("✅ Firebase initialized successfully for signup.");
    } else {
        console.log("ℹ️ Reusing existing Firebase app for signup.");
    }

    const firebaseAuth = firebaseApp.auth();

    const appEnv = "{{ config('app.env') }}";
    const useTestOtpFlag = "{{ env('USE_TEST_OTP', false) ? 'true' : 'false' }}" === "true";
    const isOtpTestMode = useTestOtpFlag && appEnv !== 'production';
    const testOtpCode = "{{ env('TEST_OTP_CODE', '123456') }}";
    window.IS_OTP_TEST_MODE = isOtpTestMode;
    window.TEST_OTP_CODE = testOtpCode;

    if (isOtpTestMode) {
        console.warn("⚠️ OTP test mode enabled. Real OTP requests are disabled.");
        console.warn("ℹ️ Use test OTP code:", testOtpCode);
        try {
            firebaseAuth.settings.appVerificationDisabledForTesting = true;
        } catch (settingsError) {
            console.warn("Unable to disable app verification for testing:", settingsError);
        }
    }

    let recaptchaVerifierInstance = null;
    let recaptchaWidgetId = null;
    let recaptchaRenderPromise = null;
    var createdAtman = firebase.firestore.Timestamp.fromDate(new Date());

    var database = firebase.firestore();

    // Helper functions for loading overlay
    function showLoading(text = 'Creating your account...', subtext = 'Please wait') {
        $('#loadingOverlay').addClass('active');
        $('.loading-text').text(text);
        $('.loading-subtext').text(subtext);
    }

    function hideLoading() {
        $('#loadingOverlay').removeClass('active');
    }

    function updateLoadingText(text, subtext = '') {
        $('.loading-text').text(text);
        if (subtext) {
            $('.loading-subtext').text(subtext);
        }
    }

    // Helper functions for error dialog
    function showErrorDialog(title, message) {
        hideLoading(); // Hide loading overlay first
        $('#errorTitle').text(title);
        $('#errorMessage').text(message);
        $('#errorDialog').addClass('active');
    }

    function closeErrorDialog() {
        $('#errorDialog').removeClass('active');
    }

    // Function to get user-friendly error message
    function getFirebaseErrorMessage(errorCode) {
        const errorMessages = {
            'auth/email-already-in-use': 'This email address is already registered. Please use a different email or try logging in.',
            'auth/invalid-email': 'Please enter a valid email address.',
            'auth/weak-password': 'Password is too weak. Please use at least 8 characters with a mix of letters and numbers.',
            'auth/operation-not-allowed': 'Email/password accounts are not enabled. Please contact support.',
            'auth/network-request-failed': 'Network error. Please check your internet connection and try again.',
            'auth/too-many-requests': 'Too many attempts. Please try again later.',
            'auth/user-disabled': 'This account has been disabled. Please contact support.',
            'auth/requires-recent-login': 'Please log in again to complete this action.',
            'auth/invalid-credential': 'Invalid credentials. Please check your information and try again.',
            'auth/invalid-phone-number': 'Invalid phone number. Please check the format and try again.',
            'auth/missing-phone-number': 'Please provide a phone number.',
        };

        return errorMessages[errorCode] || 'An unexpected error occurred. Please try again later.';
    }

    async function signupClick() {
        console.log('Signup button clicked');
        var email_valid = $("#email_valid").val();
        console.log('Email valid:', email_valid);
        if (email_valid == 0) {
            alert('Email address already exist');
            return false;
        }

        // Show loading overlay
        showLoading('Creating your account...', 'Please wait');

        $(".btn-sign-up").text('Please wait...');
        var email = $("#email").val();
        var password = $("#password").val();
        var mobileNumber = '+' + jQuery("#country_selector").val() + '' + jQuery("#mobileNumber").val();
        var firstName = $("#firstName").val();
        var lastName = $("#lastName").val();
        var referralCode = $("#referral_code").val();
        console.log('Collected values:', { email, password, mobileNumber, firstName, lastName, referralCode });

        var referralBy = '';
        if (referralCode) {
            updateLoadingText('Validating referral code...', 'Please wait');
            var referralByRes = getReferralUserId(referralCode);
            var referralBy = await referralByRes.then(function (refUserId) {
                return refUserId;
            });
            console.log('Referral by:', referralBy);
        }

        var userReferralCode = Math.floor(Math.random() * 899999 + 100000);
        userReferralCode = userReferralCode.toString();
        console.log('User referral code:', userReferralCode);

        updateLoadingText('Setting up your account...', 'Creating Firebase account');

        firebaseAuth.createUserWithEmailAndPassword(email, password)
            .then((userCredential) => {
                var uuid = userCredential.user.uid;
                console.log('Firebase user created, uuid:', uuid);

                updateLoadingText('Saving account details...', 'Almost done');

                console.log('Accessing collection: referral, doc:', uuid);
                database.collection("referral").doc(uuid).set({
                    'id': uuid,
                    'referralBy': referralBy ? referralBy : '',
                    'referralCode': userReferralCode,
                });
                console.log('Accessing collection: users, doc:', uuid);
                database.collection("users").doc(uuid).set({
                    'email': email,
                    'firstName': firstName,
                    'lastName': lastName,
                    'id': uuid,
                    'phoneNumber': mobileNumber,
                    'role': "customer",
                    'profilePictureURL': "",
                    'createdAt': createdAtman,
                    'active': true
                })
                    .then(() => {
                        console.log('User document written to Firestore');
                        updateLoadingText('Signing you in...', 'Please wait');

                        firebaseAuth.signInWithEmailAndPassword(email, password).then(function (result) {
                            var url = "{{route('newRegister')}}";
                            console.log('Signed in, sending AJAX to:', url);

                            updateLoadingText('Finalizing...', 'Just a moment');

                            $.ajax({
                                type: 'POST',
                                url: url,
                                data: {
                                    userId: uuid,
                                    email: email,
                                    password: password,
                                    firstName: firstName,
                                    lastName: lastName
                                },
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                success: function (data) {
                                    console.log('AJAX success:', data);
                                    if (data.access) {
                                        updateLoadingText('Success!', 'Redirecting to homepage...');
                                        setTimeout(function () {
                                            window.location = "{{url('/')}}";
                                        }, 500);
                                    } else {
                                        hideLoading();
                                        $(".btn-sign-up").text("{{trans('lang.sign_up')}}");
                                    }
                                },
                                error: function (xhr, status, error) {
                                    console.error('AJAX error:', error);
                                    showErrorDialog('Registration Failed', 'Unable to complete registration. Please try again or contact support if the problem persists.');
                                    $("#field_error").html('Registration failed. Please try again.');
                                    $(".btn-sign-up").text("{{trans('lang.sign_up')}}");
                                }
                            })
                        })
                    })
                    .catch((error) => {
                        console.error("Error writing document: ", error);
                        showErrorDialog('Database Error', 'Failed to save your account information. Please try again.');
                        $("#field_error").html(error);
                        $(".btn-sign-up").text("{{trans('lang.sign_up')}}");
                    });
            })
            .catch((error) => {
                var errorCode = error.code;
                var errorMessage = error.message;
                console.error('Firebase error:', errorCode, errorMessage);

                // Show user-friendly error dialog
                var friendlyMessage = getFirebaseErrorMessage(errorCode);
                showErrorDialog('Registration Failed', friendlyMessage);

                $("#field_error").html(errorMessage);
                $(".btn-sign-up").text("{{trans('lang.sign_up')}}");
            });
        return false;
    }

    function checkEmail(email) {
        if (email != '') {
            $.ajax({
                type: 'POST',
                url: "{{route('checkEmail')}}",
                data: {
                    email: email,
                },
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (res) {
                    if (res.exist == "yes") {
                        $("#email_valid").val(0);
                        alert('Email address already exist');
                        $("#email").focus();
                        return false;
                    } else {
                        $("#email_valid").val(1);
                    }
                }
            })
        }
    }

    async function getReferralUserId(referralCode) {
        var refUserId = database.collection('referral').where('referralCode', '==', referralCode).get().then(async function (snapshots) {
            if (snapshots.docs.length > 0) {
                var referralData = snapshots.docs[0].data();
                return referralData.id;
            }
        });
        return refUserId;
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

    let isSignupOtpSending = false;
    let signupNextOtpEpoch = 0;
    let signupCooldownInterval = null;

    function signupWithPhone() {
        $('#email_div').hide();
        $('#pass_div').hide();
        $('#btn-signup-phone').hide();
        $('#btn-sign-up').hide();
        $('#send-code').show();
        $('#btn-signup-email').show();
        jQuery("#otp-box").hide();
    }
    function signupWithEmail() {
        $('#firstName_div').show();
        $('#lastName_div').show();
        $('#phone-box').show();
        $('#email_div').show();
        $('#pass_div').show();
        $('#referral_div').show();
        $('#btn-signup-phone').show();
        $('#btn-sign-up').show();
        $('#send-code').hide();
        $('#verify_btn').hide();
        jQuery("#otp-box").hide();
        $('#verificationcode').attr('required', 'false');
        $('#btn-signup-email').hide();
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
            // In test mode we skip rendering reCAPTCHA entirely.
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

    function startSignupCooldown(seconds) {
        clearInterval(signupCooldownInterval);

        const button = jQuery('#send-code');
        let remaining = seconds;

        button.prop('disabled', true);
        button.text("{{ trans('lang.otp_send') }} (" + remaining + "s)");

        signupCooldownInterval = setInterval(function () {
            remaining -= 1;

            if (remaining <= 0) {
                clearInterval(signupCooldownInterval);
                button.text("{{ trans('lang.otp_send') }}");
                return;
            }

            button.text("{{ trans('lang.otp_send') }} (" + remaining + "s)");
        }, 1000);
    }

    function cleanupSignupCooldown() {
        clearInterval(signupCooldownInterval);
        const button = jQuery('#send-code');
        button.text("{{ trans('lang.otp_send') }}");
        button.prop('disabled', false);
    }

    async function sendOTP() {
        const rawLocalNumber = jQuery("#mobileNumber").val();
        const countryCode = jQuery("#country_selector").val();

        if (!rawLocalNumber || !countryCode) {
            showErrorDialog('Invalid Phone Number', 'Please choose a country code and provide your phone number.');
            return;
        }

        if (isSignupOtpSending) {
            return;
        }

        const now = Date.now();
        if (signupNextOtpEpoch && now < signupNextOtpEpoch) {
            const waitSeconds = Math.ceil((signupNextOtpEpoch - now) / 1000);
            showErrorDialog('Please Wait', 'You can request another OTP in ' + waitSeconds + ' seconds.');
            return;
        }

        isSignupOtpSending = true;
        const sendButton = jQuery('#send-code');
        sendButton.prop('disabled', true);

        try {
            const localNumber = normalizePhoneNumber(rawLocalNumber);

            if (!isValidLocalPhone(localNumber)) {
                showErrorDialog('Invalid Phone Number', 'Please enter a valid phone number before requesting an OTP.');
                return;
            }

            showLoading('Checking phone number...', 'Please wait');

            const phoneNumber = '+' + countryCode + localNumber;
            const firstName = jQuery('#firstName').val();
            const lastName = jQuery('#lastName').val();
            const referral = jQuery('#referral_code').val();

            const snapshots = await database.collection("users").where('phoneNumber', '==', phoneNumber).get();

            if (snapshots.docs.length > 0) {
                hideLoading();
                showErrorDialog('Account Exists', 'It looks like you already have an account with this phone number. Please sign in instead.');
                return;
            }

            updateLoadingText('Sending OTP...', 'Please wait');

            jQuery('#hidden_fName').val(firstName);
            jQuery('#hidden_lName').val(lastName);
            jQuery('#hidden_referral').val(referral);

            let confirmationResult;
            try {
                if (isOtpTestMode) {
                    console.log("🧪 Simulating OTP send in test mode for signup.");
                    updateLoadingText('Simulating OTP...', 'Using test credentials.');
                }
                confirmationResult = await adaptiveSignInWithPhoneNumber(phoneNumber);
            } catch (signInError) {
                hideLoading();
                console.error('Error initiating OTP:', signInError);
                const errorMessage = isOtpTestMode
                    ? (signInError.message || 'Unable to simulate verification. Check USE_TEST_OTP settings.')
                    : 'Unable to send verification code. Please refresh and try again.';
                showErrorDialog('OTP Failed', errorMessage);
                return;
            }

            console.log(confirmationResult);
            window.confirmationResult = confirmationResult;

            signupNextOtpEpoch = Date.now() + 60000;
            startSignupCooldown(60);

            if (confirmationResult.verificationId) {
                console.log("confirmationResult.verificationId " + confirmationResult.verificationId);
                hideLoading();
                jQuery('#firstName_div').hide();
                jQuery('#lastName_div').hide();
                jQuery('#email_div').hide();
                jQuery('#pass_div').hide();
                jQuery('#phone-box').hide();
                jQuery('#referral_div').hide();
                jQuery('#btn-signup-phone').hide();
                jQuery('#btn-sign-up').hide();
                jQuery('#send-code').show();
                jQuery('#btn-signup-email').show();
                jQuery("#otp-box").show();
                jQuery('#verificationcode').attr('required', 'true');
                jQuery("#verify_btn").show();
            }
        } catch (error) {
            console.error('Error sending OTP:', error);
            if (error && error.code === 'auth/too-many-requests') {
                showErrorDialog('OTP Limit Reached', 'Too many attempts were made from this device. Please wait a few minutes or try again later from a different browser or device.');
            } else {
                showErrorDialog('OTP Failed', 'Failed to send verification code. Please check your phone number and try again.');
            }
        } finally {
            hideLoading();
            isSignupOtpSending = false;
            if (!signupNextOtpEpoch || Date.now() >= signupNextOtpEpoch) {
                cleanupSignupCooldown();
            }
        }
    }

    function applicationVerifier() {
        var code = $('#verificationcode').val();
        console.log(code);
        if (code == "") {
            $('.otp_error').html('Please Enter OTP')
        } else {
            showLoading('Verifying OTP...', 'Please wait');

            const verificationCode = document.getElementById("verificationcode").value;
            const confirmPromise = window.confirmationResult.confirm(verificationCode);

            confirmPromise
                .then(async function (result) {
                    console.log(result.user);
                    var mobileNumber = result.user.phoneNumber;
                    var firstName = $('#hidden_fName').val();
                    var lastName = $('#hidden_lName').val();

                    var password = "";
                    var referralCode = $('#hidden_referral').val();
                    var referralBy = '';
                    if (referralCode) {
                        updateLoadingText('Validating referral code...', 'Please wait');
                        try {
                            var referralByRes = getReferralUserId(referralCode);
                            referralBy = await referralByRes.then(function (refUserId) {
                                return refUserId;
                            });
                        } catch (referralError) {
                            console.error('Error validating referral code:', referralError);
                            showErrorDialog('Referral Code Error', 'We could not validate the referral code. You can continue without it or try again later.');
                            referralBy = '';
                        }
                    }

                    updateLoadingText('Creating your account...', 'Setting up profile');

                    var userReferralCode = Math.floor(Math.random() * 899999 + 100000);
                    userReferralCode = userReferralCode.toString();
                    var uuid = result.user.uid;

                    database.collection("referral").doc(uuid).set({
                        'id': uuid,
                        'referralBy': referralBy ? referralBy : '',
                        'referralCode': userReferralCode,
                    });
                    database.collection("users").doc(uuid).set({
                        'email': "",
                        'firstName': firstName,
                        'lastName': lastName,
                        'id': uuid,
                        'phoneNumber': mobileNumber,
                        'role': "customer",
                        'profilePictureURL': "",
                        'createdAt': createdAtman,
                        'active': true
                    }).then(() => {
                        updateLoadingText('Finalizing...', 'Just a moment');
                        var url = "{{route('newRegister')}}";

                        $.ajax({
                            type: 'POST',
                            url: url,
                            data: {
                                userId: uuid,
                                email: mobileNumber,
                                password: password,
                                firstName: firstName,
                                lastName: lastName
                            },
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },

                            success: function (data) {
                                if (data.access) {
                                    const redirectToHome = function () {
                                        updateLoadingText('Success!', 'Redirecting to homepage...');
                                        setTimeout(function () {
                                            window.location = "{{url('/')}}";
                                        }, 500);
                                    };

                                    firebaseAuth.signOut()
                                        .then(redirectToHome)
                                        .catch(function (signOutError) {
                                            console.error('Error signing out after verification:', signOutError);
                                            redirectToHome();
                                        });
                                } else {
                                    hideLoading();
                                }
                            },
                            error: function (xhr, status, error) {
                                console.error('AJAX error:', error);
                                showErrorDialog('Registration Failed', 'Unable to complete registration. Please try again or contact support if the problem persists.');
                                $("#field_error").html('Registration failed. Please try again.');
                            }
                        })
                    }).catch((error) => {
                        console.error("Error writing document: ", error);
                        showErrorDialog('Database Error', 'Failed to save your account information. Please try again.');
                        $("#field_error").html(error);
                    });


                }).catch((error) => {
                    console.error("Error verifying OTP: ", error);
                    showErrorDialog('Verification Failed', 'Invalid verification code. Please check the code and try again.');
                    $(".otp_error").html("OTP Verification Failed");
                });
        }

    }



</script>