const form = document.getElementById('registration-form');
if (form) {
    form.addEventListener('submit', validateForm);
    form.addEventListener('submit', concatenateData);
} else {
    console.error('Unable to find the registration form; no validation will be performed');
}

const username = form.elements['username'];
const password = form.elements['password'];
const confirmPassword = form.elements['confirm-password'];
const word = form.elements['word'];

// Function to concatenate data before form submission
function concatenateData(event) {
    const data1 = document.getElementById('data1').value.trim();
    const data2 = document.getElementById('data2').value.trim();
    const data3 = document.getElementById('data3').value.trim();

    const concatenatedData = [data1, data2, data3].join(',');
    document.getElementById('data').value = concatenatedData;
}

function validateForm(event) {
    clearErrors(form);
    const errors = [];
    const fields = [username, password, confirmPassword, document.getElementById('data1'), document.getElementById('data2'), document.getElementById('data3')];
    const allFieldsFilled = fields.every(field => field.value.trim() !== '');

    if (!allFieldsFilled) {
        errors.push('Please fill in all fields');
        fields.forEach(field => {
            if (!field.value.trim()) {
                field.classList.add('invalid');
            }
        });
    } else {
        fields.forEach(field => {
            field.classList.remove('invalid');
        });
    }

    if (!word.value.trim()) {
        word.classList.add('invalid');
    } else if (word.value.trim().split(' ').length > 1) {
        errors.push('Descriptive word must be a single word without spaces.');
        word.classList.add('invalid');
    } else {
        word.classList.remove('invalid');
    }

    if (confirmPassword && !(validatePassword(password.value.trim()))) {
        errors.push("Passwords require at least 12 characters, one lowercase letter, uppercase letter, digit, and special character");
        password.classList.add('invalid');
    } else {
        password.classList.remove('invalid');
    }

    if (!(password.value.trim()) || !(confirmPassword.value.trim())) {
        errors.push('Please enter a password in both fields');
        password.classList.add('invalid');
        confirmPassword.classList.add('invalid');
    } else {
        password.classList.remove('invalid');
        confirmPassword.classList.remove('invalid');
    }

    if (password.value.trim() && confirmPassword.value.trim()) {
        if (password.value !== confirmPassword.value) {
            errors.push('Passwords do not match');
            password.classList.add('invalid');
            confirmPassword.classList.add('invalid');
        } else {
            password.classList.remove('invalid');
            confirmPassword.classList.remove('invalid');
        }
    }

    if (errors.length > 0) {
        const errorMessage = errors.join('<br>');
        displayErrors(errorMessage, form);
        event.preventDefault();
    }
}

function validatePassword(password) {
    const regex = /^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[^a-zA-Z0-9])(?!.*\s).{12,}$/;
    return (regex.test(password));
}

function clearErrors(form) {
    const existingErrors = form.querySelector('.error-list');
    if (existingErrors) {
        existingErrors.remove();
    }

    const formFields = form.querySelectorAll('.form-control');
    formFields.forEach(field => {
        field.classList.remove('invalid');
    });
}

function displayErrors(message, form) {
    const errorList = document.createElement('div');
    errorList.classList.add('error-list');
    errorList.innerHTML = message;

    form.insertBefore(errorList, form.firstChild);
}