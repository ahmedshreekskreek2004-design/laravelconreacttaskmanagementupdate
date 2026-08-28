<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <title>Add Book</title>
</head>

<body class="bg-gray-100 min-h-screen">

    <div class="max-w-xl mx-auto px-6 py-12">

        <div class="bg-white rounded-2xl shadow-lg p-8">

            <h1 class="text-3xl font-bold text-gray-800 mb-8 text-center">
                Add New Book
            </h1>


            <form action="/books" method="POST">

                @csrf


                <div class="mb-6">

                    <label class="block text-gray-700 font-semibold mb-2">
                        Book Title
                    </label>

                    <input
                        type="text"
                        name="title"
                        placeholder="Enter book title"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >

                </div>


                <div class="flex gap-3">

                    <button
                        type="submit"
                        class="flex-1 bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition"
                    >
                        Add Book
                    </button>


                    <a
                        href="/books"
                        class="flex-1 text-center bg-gray-200 text-gray-700 py-3 rounded-lg hover:bg-gray-300 transition"
                    >
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

</body>

</html>
