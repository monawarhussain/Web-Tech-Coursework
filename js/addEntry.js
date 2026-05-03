document.addEventListener('DOMContentLoaded', function () {
    var clearBtn = document.getElementById('clear-btn');

    clearBtn.addEventListener('click', function () {
        var ok = confirm('Are you sure you want to clear the blog?');
        if (!ok) return; // user cancelled

        var title = document.getElementById('post-title');
        var content = document.getElementById('post-content');

        if (title) title.value = '';
        if (content) content.value = '';
    });
});

document.addEventListener('DOMContentLoaded', function () {
    var submitBtn = document.getElementById('submit-btn');
    var form = document.querySelector('form');
    var title = document.getElementById('post-title');
    var content = document.getElementById('post-content');

    form.addEventListener('submit', function (event) {
        var hasError = false;

        if (title.value.trim() === '') {
            if (title) title.classList.add('invalid');
            hasError = true;
        } else {
            title.classList.remove('invalid');
        }

        if (content.value.trim() === '') {
            if (content) content.classList.add('invalid');
            hasError = true;
        } else {
            content.classList.remove('invalid');
        }

        if (hasError) {
            alert('Title and content cannot be empty.');
            event.preventDefault();
            return;
        }

        var ok = confirm('Are you sure you want to publish this entry?');
        if (!ok) event.preventDefault();
    });

    // Remove invalid highlight as user types
    title.addEventListener('input', function () {
        if (this.value.trim() !== '') this.classList.remove('invalid');
    });

    content.addEventListener('input', function () {
        if (this.value.trim() !== '') this.classList.remove('invalid');
    });
});
