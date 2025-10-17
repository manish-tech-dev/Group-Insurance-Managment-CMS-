<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="inputLogin" :value="__('Mobile Number / Email')" />
            <x-text-input id="inputLogin" class="block mt-1 w-full login-input-email-mobile-field" type="text" placeholder="Enter Mobile Number / Email" name="inputLogin" :value="old('inputLogin')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('inputLogin')" class="mt-2" />
            <span class="login-input-email-mobile-field-error-message text-red-500 text-sm small-text mt-1" style="display: none; color: red;"></span>
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('OTP / Password')" />
            <x-text-input id="password" class="block mt-1 w-full login-input-otp-password-field" type="text" placeholder="Enter OTP / Password" name="password" :value="old('password')" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3 login-button">
                {{ __('Log in') }}
            </x-primary-button>
            <a id="send-otp-button" href="javascript:void(0)">
                <span id="send-otp-text">{{ __('Send OTP') }}</span>
                <span id="send-otp-loading" style="display: none;">
                    <span></span>
                    {{ __('Sending...') }}
                </span>
            </a>
        </div>
    </form>

    <style>
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        #send-otp-button{
            display: none; 
            margin-left: 12px; 
            padding: 8px 16px; 
            background-color: #5f5d53; 
            color: #fff; 
            font-size: 14px; 
            font-weight: 600; 
            border-radius: 4px; 
            text-decoration: none; 
            border: none; 
            position: relative; 
            transition: all 0.3s ease;
            cursor: pointer;
        }
        #send-otp-loading span{
            display: inline-block; 
            width: 12px; 
            height: 12px; 
            border: 2px solid #ffffff; 
            border-radius: 50%; 
            border-top-color: transparent; 
            animation: spin 1s linear infinite; 
            margin-right: 8px;
        }

        #send-otp-button.sending {
            background-color: #4a4a4a !important;
            cursor: not-allowed;
            opacity: 0.8;
        }
        
        #send-otp-button.sending:hover {
            background-color: #4a4a4a !important;
        }
    </style>

    <script>
        $(document).ready(function() {
            var timeout;
            $('.login-input-email-mobile-field').on('keyup', function() {
                let inputValue = $(this).val().trim();
                clearTimeout(timeout);
                timeout = setTimeout(function( ) {
                    const mobileRegex = /^(?:\+91[\-\s]?|0)?[6-9]\d{9}$/;
                    const emailRegex = /^(?!\d+@)[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/;
                    const numericRegex = /^[0-9]+$/;
                    if(!inputValue){
                        $('.login-input-email-mobile-field-error-message').hide();
                        return;
                    }
                    $('.login-input-email-mobile-field-error-message').hide();
                    if(numericRegex.test(inputValue)) { 
                        $('.login-input-otp-password-field').attr('placeholder', 'Enter OTP');
                        if(mobileRegex.test(inputValue)){
                            $('#send-otp-button').show(); 
                            $('.login-input-otp-password-field').attr('maxlength', 12);
                        }else{
                            $('#send-otp-button').hide();
                            $('.login-input-email-mobile-field-error-message').show();
                            $('.login-input-email-mobile-field-error-message').text('Please enter a valid mobile number');
                        }
                    } else if (emailRegex.test(inputValue)) {
                        $('.login-input-otp-password-field').attr('placeholder', 'Enter Password');
                    } else {
                        $('#send-otp-button').hide();
                        $('.login-input-email-mobile-field-error-message').show();
                        $('.login-input-email-mobile-field-error-message').text('Please enter a valid email address');
                        $('.login-input-otp-password-field').attr('placeholder', 'Enter OTP / Password');
                    }
                }, 200);
            });
            
            $('#send-otp-button').on('click', function() {
                var $button = $(this);
                var inputValue = $('.login-input-email-mobile-field').val().trim();
                
                // Show loading state
                $button.addClass('sending');
                $('#send-otp-text').hide();
                $('#send-otp-loading').show();
                $button.prop('disabled', true);
                
                $.ajax({
                    url: '{{ route('generate.otp') }}',
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN' : '{{ csrf_token()}}'
                    },
                    data: { inputLogin: inputValue },
                    success: function(response) {
                        console.log(response);
                        if(response.status == 1){
                            alert(response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        alert(xhr.responseJSON.message);
                    },
                    complete: function() {
                        // Hide loading state
                        $button.removeClass('sending');
                        $('#send-otp-text').show();
                        $('#send-otp-loading').hide();
                        $button.prop('disabled', false);
                    }
                });
            });
        });
    </script>
</x-guest-layout>
