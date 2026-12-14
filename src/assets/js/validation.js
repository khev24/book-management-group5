// Client-side validation for the Add Book form (quick feedback in the browser).
// The same rules run again on the server in validate_book() (includes/functions.php),
// because browser checks can be bypassed.
(function () {
    var form = document.getElementById('add-book-form');
    if (!form) return;

    var currentYear = new Date().getFullYear();

    var rules = {
        title: function (v) {
            if (v === '') return 'Title is required.';
            if (v.length > 200) return 'Title must be 200 characters or less.';
            return '';
        },
        author: function (v) {
            if (v === '') return 'Author is required.';
            if (v.length > 150) return 'Author must be 150 characters or less.';
            return '';
        },
        isbn: function (v) {
            if (v === '') return 'ISBN is required.';
            if (v.length > 20) return 'ISBN must be 20 characters or less.';
            return '';
        },
        category_id: function (v) {
            return v === '' ? 'Please choose a category.' : '';
        },
        year_published: function (v) {
            if (!/^\d+$/.test(v) || +v < 1 || +v > currentYear) {
                return 'Year must be a whole number from 1 to ' + currentYear + '.';
            }
            return '';
        },
        quantity: function (v) {
            return /^\d+$/.test(v) ? '' : 'Quantity must be a whole number, 0 or more.';
        }
    };

    function check(name) {
        var field = form.elements[name];
        var group = field.closest('.form-group');
        var message = rules[name](field.value.trim());
        group.classList.toggle('has-error', message !== '');
        group.querySelector('.error-text').textContent = message;
        return message === '';
    }

    Object.keys(rules).forEach(function (name) {
        var field = form.elements[name];
        field.addEventListener('blur', function () { check(name); });
        field.addEventListener('input', function () {
            if (field.closest('.form-group').classList.contains('has-error')) check(name);
        });
    });

    form.addEventListener('submit', function (e) {
        var allValid = true;
        Object.keys(rules).forEach(function (name) {
            if (!check(name)) allValid = false;
        });
        if (!allValid) {
            e.preventDefault();
            var first = form.querySelector('.has-error input, .has-error select');
            if (first) first.focus();
        }
    });
})();
