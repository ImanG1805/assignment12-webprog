$('#load').on('click', function () {

    const query = $('#query').val().trim();

    if (!query) {
        $('#result').text('Please enter a book title.');
        return;
    }

    $('#result').text('Loading...');

    $.ajax({
        url: 'api/books.php',
        data: { q: query },
        dataType: 'json',

        success: function (books) {
            $('#result').empty();

            if (books.length === 0) {
                $('#result').text('No books found.');
            }

            books.forEach(function (book) {
                const card = $('<div>').addClass('book');

                $('<h3>').text(book.title).appendTo(card);
                $('<p>').text('Author: ' + book.author).appendTo(card);
                $('<p>').text('Published: ' + book.year).appendTo(card);

                $('#result').append(card);
            });
        },

        error: function () {
            $('#result').text('Could not load books.');
        }
    });
});