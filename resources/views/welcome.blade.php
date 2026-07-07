<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Store API</title>

    @vite(['resources/css/app.css'])
</head>

<body class="min-h-screen bg-gray-100">

    <div class="flex min-h-screen items-center justify-center px-6">
        <div class="w-full max-w-2xl rounded-xl bg-white p-10 shadow-lg">

            <h1 class="text-4xl font-bold text-gray-900">
                Online Store API
            </h1>

            <p class="mt-4 text-gray-600">
                A RESTful API built with Laravel 12 for managing products and orders.
                The project demonstrates inventory management, race condition handling
                during flash sales, and clean API architecture.
            </p>

            <div class="mt-8 space-y-2">
                <p>
                    <span class="font-semibold">Framework:</span>
                    Laravel 12
                </p>

                <p>
                    <span class="font-semibold">Language:</span>
                    PHP
                </p>

                <p>
                    <span class="font-semibold">Database:</span>
                    MySQL / PostgreSQL
                </p>

                <p>
                    <span class="font-semibold">Features:</span>
                </p>

                <ul class="ml-6 list-disc text-gray-700">
                    <li>REST API</li>
                    <li>UUID Primary Keys</li>
                    <li>Soft Delete</li>
                    <li>Inventory Management</li>
                    <li>Race Condition Protection</li>
                    <li>Database Transactions</li>
                </ul>
            </div>

            <div class="mt-10 flex flex-wrap gap-4">
                <a href="/api/products"
                    class="rounded-lg bg-blue-600 px-5 py-3 text-white transition hover:bg-blue-700">
                    API Endpoint
                </a>

                <a href="https://github.com/fakhri-muzakki/tht-task-1" target="_blank" rel="noopener noreferrer"
                    class="rounded-lg border border-gray-300 px-5 py-3 transition hover:bg-gray-100">
                    View Documentation
                </a>
            </div>

            <div class="mt-10 border-t pt-6 text-sm text-gray-500">
                Developed as a technical assessment using Laravel 12.
            </div>

        </div>
    </div>

</body>

</html>
