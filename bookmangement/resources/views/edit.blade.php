<form action="/books/{{ $book->id }}" method="POST">

    @csrf

    @method('PUT')

    <input
        type="text"
        name="title"
        value="{{ $book->title }}"
    >

    <button type="submit">
        Update
    </button>

</form>
