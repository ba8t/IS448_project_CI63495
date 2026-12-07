// Toggle Categories dropdown on click (helpful on touch screens and mobile)
document.addEventListener('DOMContentLoaded', function () {
    var dropdownToggle = document.getElementById('categoryDropdownBtn');
    var dropdownWrapper = document.getElementById('categoryDropdown');

    if (dropdownToggle && dropdownWrapper) {
        dropdownToggle.addEventListener('click', function (event) {
            event.preventDefault();
            dropdownWrapper.classList.toggle('open');
        });

        // Close dropdown if clicking outside of it
        document.addEventListener('click', function (event) {
            if (!dropdownWrapper.contains(event.target)) {
                dropdownWrapper.classList.remove('open');
            }
        });
    }

    // Simple client-side validation for the Contact form
    var contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function (event) {
            var name = document.getElementById('contact_name').value.trim();
            var email = document.getElementById('contact_email').value.trim();
            var message = document.getElementById('contact_message').value.trim();

            if (name === '' || email === '' || message === '') {
                alert('Please fill out your name, email, and message before submitting.');
                event.preventDefault();
                return;
            }

            if (email.indexOf('@') === -1 || email.indexOf('.') === -1) {
                alert('Please enter a valid email address.');
                event.preventDefault();
            }
        });
    }
});

// Reusable confirmation dialog for Admin delete buttons
function confirmDelete(itemLabel) {
    return confirm('Are you sure you want to delete ' + itemLabel + '? This action cannot be undone.');
}