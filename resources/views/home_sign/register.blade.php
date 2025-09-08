<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="autdor" content="name">
    <meta name="description" content="description here">
    <meta name="keywords" content="keywords,here">
    <link rel="stylesheet" href="https://unpkg.com/tailwindcss@2.2.19/dist/tailwind.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss/dist/tailwind.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.8.1/flowbite.min.css" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.8.1/flowbite.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
</head>
<div
    class="min-h-screen bg-[url('/images/login_bg.jpg')] bg-cover bg-repeat py-6 flex flex-col justify-center sm:py-12">
    <div class="relative py-3 sm:max-w-xl sm:mx-auto">
        <div
            class="absolute inset-0 bg-gradient-to-r from-cyan-300 to-cyan-600 shadow-lg transform -skew-y-6 sm:skew-y-0 sm:-rotate-6 sm:rounded-3xl">
        </div>
        <div class="relative px-4 py-10 bg-white shadow-lg sm:rounded-3xl sm:p-16">
            <div class="w-80 mx-auto">
                <div class="flex justify-center items-center">
                    <img src="/images/system_logo.jpg" class="mr-3 h-16 rounded-full" alt="Logo">
                    <h1 class="text-2xl font-semibold text-center">Бүртгүүлэх хэсэг</h1>
                </div>
                <!-- <div class="divide-y divide-gray-200 border-t mt-4">
                    <div class="py-4 text-base leading-6 space-y-4 text-cyan-900 sm:text-lg sm:leading-7">
                        <div class="relative">
                            <label for="name-input" class="block mb-2 text-sm font-medium text-gray-900">Нэвтрэх нэр</label>
                            <input autocomplete="off" id="name" name="name" type="text" class="block w-full p-2.5 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 sm:text-xs focus:ring-cyan-500 focus:border-cyan-500" placeholder="Нэвтрэх нэр" />
                        </div>
                        <div class="relative">
                            <label for="password-input" class="block mb-2 text-sm font-medium text-gray-900">Нууц үг</label>
                            <input autocomplete="off" id="password" name="password" type="password" class="block w-full p-2.5 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 sm:text-xs focus:ring-cyan-500 focus:border-cyan-500" placeholder="Нууц үг" />
                        </div>
                        <div href="/admin/dashboard" class="relative flex justify-center">
                            <button class="bg-cyan-500 text-white rounded-md px-4 py-1.5 font-medium text-sm">Нэвтрэх</button>
                        </div>
                    </div>
                </div> -->
                <div class="mt-12">
                    <form action="/register" method="post">
                        @csrf
                        <div>
                            <div class="text-lg font-bold text-cyan-900 tracking-wide">Нэвтрэх нэр</div>
                            <input
                                class="w-full text-sm py-2 border-b border-gray-300 focus:outline-none focus:border-cyan-500"
                                type="" placeholder="Нэтврэх нэрээ оруулна уу" name="username">
                        </div>
                        <div>
                            <div class="text-lg font-bold text-cyan-900 tracking-wide">Овог</div>
                            <input
                                class="w-full text-sm py-2 border-b border-gray-300 focus:outline-none focus:border-cyan-500"
                                type="" placeholder="Овог оруулна уу" name="lastname">
                        </div>
                        <div>
                            <div class="text-lg font-bold text-cyan-900 tracking-wide">Нэр</div>
                            <input
                                class="w-full text-sm py-2 border-b border-gray-300 focus:outline-none focus:border-cyan-500"
                                type="" placeholder="Нэрээ оруулна уу" name="firstname">
                        </div>
                        <div>
                            <div class="text-lg font-bold text-cyan-900 tracking-wide">Регистер</div>
                            <input
                                class="w-full text-sm py-2 border-b border-gray-300 focus:outline-none focus:border-cyan-500"
                                type="" placeholder="Регистер оруулна уу" name="register">
                        </div>
                        <div>
                            <div class="text-lg font-bold text-cyan-900 tracking-wide">Утас</div>
                            <input
                                class="w-full text-sm py-2 border-b border-gray-300 focus:outline-none focus:border-cyan-500"
                                type="" placeholder="Утас оруулна уу" name="phone">
                        </div>
                        <div>
                            <div class="text-lg font-bold text-cyan-900 tracking-wide">И-мэйл</div>
                            <input
                                class="w-full text-sm py-2 border-b border-gray-300 focus:outline-none focus:border-cyan-500"
                                type="" placeholder="И-мэйлээ оруулна уу" name="email">
                        </div>
                        <div class="mt-8">
                            <div class="text-lg font-bold text-cyan-900 tracking-wide">
                                Нууц үг
                            </div>
                            <input
                                class="w-full text-sm py-2 border-b border-gray-300 focus:outline-none focus:border-cyan-500"
                                type="" placeholder="Нууц үгээ оруулна уу" name="password">
                        </div>
                        <div class="mt-10">
                            <button
                                class="bg-cyan-500 text-gray-100 p-4 w-full rounded-full tracking-wide
                                font-semibold font-display focus:outline-none focus:shadow-outline hover:bg-cyan-600
                                shadow-lg">
                                Бүртгүүлэх
                            </button>
                        </div>
                    </form>
                   
                </div>
            </div>
        </div>
    </div>
</div>

</html>
