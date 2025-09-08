<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="autdor" content="name">
    <meta name="description" content="description here">
    <meta name="keywords" content="keywords,here">
    <meta name="google-signin-client_id" content="995054730116-aq6fg64b4h7bcd6f3ljsc3k3ii3hg1qi.apps.googleusercontent.com">
    <link rel="stylesheet" href="https://unpkg.com/tailwindcss@2.2.19/dist/tailwind.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss/dist/tailwind.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.8.1/flowbite.min.css" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.8.1/flowbite.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
</head>
<div class="min-h-screen bg-[url('')] bg-cover bg-repeat bg-center py-6 flex flex-col justify-center sm:py-12">
    <div class="relative py-3 sm:max-w-xl sm:mx-auto">
        <div class="absolute inset-0 bg-gradient-to-r from-lime-300 to-lime-600 shadow-lg transform -skew-y-6 sm:skew-y-0 sm:-rotate-6 sm:rounded-3xl">
        </div>
        <div class="relative px-4 py-10 bg-white shadow-lg sm:rounded-3xl sm:p-16">
            <div class="max-w-lg mx-auto">
                <div class="flex justify-center items-center">
                    <img src="/images/logos/logo.png" class="mr-3 h-16" alt="Logo">
                    <h1 class="text-3xl font-bold text-center text-lime-500 uppercase">Бүртгүүлэх</h1>
                </div>
                <div class="mt-6">
                <form action="{{ route('signup.post') }}" method="POST" id="signup">
                    @csrf

                    <div class="flex justify-between items-center gap-4">
                        <div class="flex gap-2 items-center">
                            <input class="w-full text-sm py-2 border-b border-gray-300 focus:outline-none focus:border-lime-500" 
                                type="text" placeholder="Овог" name="lastname" required>
                        </div>
                        <div class="flex gap-2 items-center">
                            <input class="w-full text-sm py-2 border-b border-gray-300 focus:outline-none focus:border-lime-500" 
                                type="text" placeholder="Нэр" name="firstname" required>
                        </div>
                    </div>

                    <div class="mt-8 flex justify-between items-center gap-4">
                        <div class="flex gap-2 items-center">
                            <input class="w-full text-sm py-2 border-b border-gray-300 focus:outline-none focus:border-lime-500" 
                                type="text" placeholder="Регистр" name="register" required>
                        </div>
                        <div class="flex gap-2 items-center">
                            <input class="w-full text-sm py-2 border-b border-gray-300 focus:outline-none focus:border-lime-500" 
                                type="text" placeholder="Холбогдох утас" name="phone" required>
                        </div>
                    </div>

                    <div class="mt-8 flex justify-between items-center gap-4">
                        <div class="flex gap-2 items-center">
                            <input class="w-full text-sm py-2 border-b border-gray-300 focus:outline-none focus:border-lime-500" 
                                type="email" placeholder="Э-мэйл" name="mail">
                        </div>
                        <div class="flex gap-2 items-center">
                            <input class="w-full text-sm py-2 border-b border-gray-300 focus:outline-none focus:border-lime-500" 
                                type="text" placeholder="Нэвтрэх нэр" name="username" required>
                        </div>
                    </div>

                    <div class="mt-8 flex justify-between items-center gap-4">
                        <div class="flex gap-2 items-center">
                            <input class="w-full text-sm py-2 border-b border-gray-300 focus:outline-none focus:border-lime-500" 
                                type="password" placeholder="Нууц үг" name="password" required>
                        </div>
                        <div class="flex gap-2 items-center">
                            <input class="w-full text-sm py-2 border-b border-gray-300 focus:outline-none focus:border-lime-500" 
                                type="password" placeholder="Нууц үг давтах" name="password_confirmation" required>
                        </div>
                    </div>

                    <div class="mt-8">
                        <button class="bg-lime-500 text-gray-100 p-4 w-full rounded-full tracking-wide font-semibold font-display focus:outline-none focus:shadow-outline hover:bg-lime-600 shadow-lg">
                            Бүртгүүлэх
                        </button>
                    </div>
                </form>

                </div>
            </div>
        </div>
    </div>
</div>
<script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_US/sdk.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://apis.google.com/js/platform.js" async defer></script>
{{-- <script>
    const signup = element.querySelectorAll('#signup');

    function Sign_up() {
        // Select the form elements with the id "signup"
        const form = $('#signup');

        $.ajax({
            url: "/register"
            , type: 'POST'
            , data: form.serialize(), // Serialize the form data
            beforeSend: function() {
                // You can add any code to run before the request here
            }
            , success: function(response) {
                // Handle the success response here
            }
            , error: function(xhr, textStatus, error) {
                // Handle errors and log details
                console.log(xhr.statusText);
                console.log(textStatus);
                console.log(error);
            }
            , async: false
        });
    }

</script> --}}
<script>
    window.fbAsyncInit = function() {
        FB.init({
            appId: '1683390098812106', 
            cookie: true
            , xfbml: true
            , version: 'v10.0'
        });
    };

    // Load the Facebook SDK asynchronously
    (function(d, s, id) {
        var js, fjs = d.getElementsByTagName(s)[0];
        if (d.getElementById(id)) return;
        js = d.createElement(s);
        js.id = id;
        js.src = "https://connect.facebook.net/en_US/sdk.js";
        fjs.parentNode.insertBefore(js, fjs);
    }(document, 'script', 'facebook-jssdk'));

    // Add an event listener to the Facebook Login Button
    document.getElementById('facebook-login-button').addEventListener('click', function() {
        FB.login(function(response) {
            if (response.authResponse) {
                // User is authenticated with Facebook
                // You can make an API call to your server to handle the authentication
                var accessToken = response.authResponse.accessToken;
                // Send the accessToken to your server using an AJAX request
                // You can customize this part to fit your authentication flow
                // Example AJAX request:
                // $.post('/auth/facebook', { accessToken: accessToken }, function(data) {
                //   console.log(data);
                // });
            } else {
                // User canceled the login or didn't authorize your app
                console.log('Login canceled or not authorized.');
            }
        }, {
            scope: 'email'
        });
    });

</script>
<script>
function googleLogin() {
    gapi.load('auth2', function() {
        gapi.auth2.init({
            client_id: '995054730116-aq6fg64b4h7bcd6f3ljsc3k3ii3hg1qi.apps.googleusercontent.com', 
        });

        gapi.auth2.getAuthInstance().signIn().then(
            function(response) {
                var user = response.getBasicProfile();
                var name = user.getName();
                var email = user.getEmail();

                // Send 'name' and 'email' to your server for signup.
                // You can use an AJAX request to do this.
            },
            function(error) {
                // Handle sign-in error
                console.error('Google Sign-In Error:', error);
            }
        );
    });
}

</script>
</html>
