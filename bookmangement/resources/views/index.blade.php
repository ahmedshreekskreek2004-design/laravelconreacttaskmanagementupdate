<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <title>Book Management</title>
</head>

<body class="bg-gray-100 min-h-screen">

    <div class="max-w-4xl mx-auto px-6 py-10">

        <h1 class="text-4xl font-bold text-gray-800 text-center mb-8">
            Book Management
        </h1>


        <!-- Search -->

        <form action="/books" method="GET" class="flex gap-3 mb-6">

            <input
                type="text"
                name="search"
                placeholder="Search for a book..."
                class="flex-1 px-4 py-3 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            >

            <button
                type="submit"
                class="bg-gray-800 text-white px-6 py-3 rounded-lg hover:bg-gray-900 transition"
            >
                Search
            </button>

        </form>


        <!-- Add Book -->

        <div class="mb-8">

            <a
                href="/books/create"
                class="block text-center bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition"
            >
                + Add Book
            </a>

        </div>


        <!-- Books -->

        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">

            @forelse ($books as $book)

                <div class="flex justify-between items-center px-6 py-5 border-b border-gray-200">

                    <div>

                        <h2 class="text-xl font-semibold text-gray-800">
                            {{ $book->title }}
                        </h2>

                        <p class="text-sm text-gray-500 mt-1">
                            Book ID: {{ $book->id }}
                        </p>

                    </div>


                    <!-- Buttons -->

                    <div class="flex gap-2">

                        <a
                            href="/books/{{ $book->id }}/edit"
                            class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 transition"
                        >
                            Edit
                        </a>


                        <form
                            action="/books/{{ $book->id }}"
                            method="POST"
                        >

                            @csrf

                            @method('DELETE')

                            <button
                                type="submit"
                                class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition"
                            >
                                Delete
                            </button>

                        </form>

                    </div>

                </div>

            @empty

                <div class="p-10 text-center">

                    <p class="text-gray-500">
                        No books found.
                    </p>

                </div>

            @endforelse

        </div>

    </div>

</body>

</html>
