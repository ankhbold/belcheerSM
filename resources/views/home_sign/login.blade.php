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
<div class="min-h-screen bg-[url('')] bg-cover bg-repeat bg-center py-6 flex flex-col justify-center sm:py-12">
    <div class="relative py-3 sm:max-w-xl sm:mx-auto">
        <div class="absolute inset-0 bg-gradient-to-r from-lime-300 to-lime-600 shadow-lg transform -skew-y-6 sm:skew-y-0 sm:-rotate-6 sm:rounded-3xl">
        </div>
        <div class="relative px-4 py-10 bg-white shadow-lg sm:rounded-3xl sm:p-16">
            <div class="w-80 mx-auto">
                <div class="flex justify-center items-center">
                    <img src="/images/logos/logo.png" class="mr-3 h-16" alt="Logo">
                    <h1 class="text-3xl font-bold text-center text-lime-500 uppercase">Бүртгэлийн системд нэвтрэх</h1>
                </div>
                
                <div class="mt-6">
                    <form action="/login" method="post">
                        @csrf
                        <div class="flex gap-2 items-center">
                            <svg class="w-5 h-5 text-gray-300" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M10 19a9 9 0 1 0 0-18 9 9 0 0 0 0 18Zm0 0a8.949 8.949 0 0 0 4.951-1.488A3.987 3.987 0 0 0 11 14H9a3.987 3.987 0 0 0-3.951 3.512A8.948 8.948 0 0 0 10 19Zm3-11a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            <input class="w-full text-sm py-2 border-b border-0 border-gray-200 focus:border-0 focus:border-lime-500 focus:ring-lime-500 focus:outline-none" type="text" placeholder="Нэвтрэх нэр" name="username">
                        </div>
                        <div class="mt-6 flex gap-2 items-center">
                            <svg class="w-5 h-5 text-gray-300" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 20">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M11.5 8V4.5a3.5 3.5 0 1 0-7 0V8M8 12v3M2 8h12a1 1 0 0 1 1 1v9a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V9a1 1 0 0 1 1-1Z" />
                            </svg>
                            <input class="w-full text-sm py-2 border-b border-0 border-gray-200 focus:border-0 focus:border-lime-500 focus:ring-lime-500 focus:outline-none" type="password" autocomplete="off" placeholder="Нууц үг" name="password">
                        </div>
                        <!-- <div class="flex justify-end items-center">
                            <div>
                                <a class="text-xs font-display font-semibold text-lime-600 hover:text-lime-800 cursor-pointer">
                                    Нууц үгээ мартсан уу?
                                </a>
                            </div>
                        </div> -->
                        @if (@$error)
                        <div class="mt-6 flex items-center justify-between">
                            <div class="flex items-center">
                                <label for="" class="ml-2 text-sm font-semibold text-gray-700 text-red-500">{{ @$error }}</label>
                            </div>
                        </div>
                        @endif
                        <!-- <div class="mt-6 flex items-center">
                            <input id="default-checkbox" type="checkbox" value="" class="w-4 h-4 text-lime-600 bg-gray-100 border-gray-300 rounded focus:ring-lime-500 focus:ring-2">
                            <label for="default-checkbox" class="ml-2 text-sm font-medium text-gray-900">Сануулах</label>
                        </div> -->
                        <div class="mt-8">
                            <button class="bg-lime-500 text-gray-100 p-4 w-full rounded-full tracking-wide font-semibold font-display focus:outline-none focus:shadow-outline hover:bg-lime-600 shadow-lg">
                                Нэвтрэх
                            </button>
                        </div>
                    </form>
                    <div class="mt-8 text-sm font-display font-semibold text-lime-900 text-center">
                        Та манай системд бүртгэлтэй юу ?
                        <a href="/signup" class="cursor-pointer text-lime-600 hover:text-lime-800">Бүртгүүлэх</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</html>