document.addEventListener('DOMContentLoaded', function () {
    const formInputs = document.querySelectorAll('input[required], textarea[required]');
    formInputs.forEach((input) => {
        input.addEventListener('invalid', function () {
            input.classList.add('invalid');
        });
        input.addEventListener('input', function () {
            if (input.validity.valid) {
                input.classList.remove('invalid');
            }
        });
    });
});
