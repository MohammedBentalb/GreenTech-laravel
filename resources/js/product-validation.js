document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('#product-form');
    if (!form) return;

    // Elements
    const nameInput = document.getElementById('name');
    const descriptionInput = document.getElementById('description');
    const categorySelect = document.getElementById('category_id');
    const stockInput = document.getElementById('stock');
    const priceInput = document.getElementById('price');
    const imageInput = document.getElementById('image');
    
    // Error containers (assuming we add them in the HTML)
    const showError = (input, message) => {
        const container = input.closest('div').querySelector('.error-message');
        if (container) {
            container.textContent = message;
            container.classList.remove('hidden');
        }
        input.classList.add('border-red-500', 'focus:ring-red-500');
        input.classList.remove('border-gray-300', 'focus:ring-emerald-500');
    };

    const clearError = (input) => {
        const container = input.closest('div').querySelector('.error-message');
        if (container) {
            container.classList.add('hidden');
            container.textContent = '';
        }
        input.classList.remove('border-red-500', 'focus:ring-red-500');
        input.classList.add('border-gray-300', 'focus:ring-emerald-500');
    };

    const validateField = (input, rule) => {
        if (!input) return true;
        
        let isValid = true;
        let message = '';
        const value = input.value.trim();

        switch (rule) {
            case 'required':
                if (value === '') {
                    isValid = false;
                    message = 'This field is required';
                }
                break;
            case 'numeric':
                if (value === '' || isNaN(value) || Number(value) < 0) {
                    isValid = false;
                    message = 'Please enter a valid positive number';
                }
                break;
            case 'category':
                if (value === '') {
                    isValid = false;
                    message = 'Please select a valid category';
                }
                break;
        }

        if (!isValid) {
            showError(input, message);
        } else {
            clearError(input);
        }
        return isValid;
    };

    // Live validation
    if (nameInput) nameInput.addEventListener('input', () => validateField(nameInput, 'required'));
    if (descriptionInput) descriptionInput.addEventListener('input', () => validateField(descriptionInput, 'required'));
    if (categorySelect) categorySelect.addEventListener('change', () => validateField(categorySelect, 'category'));
    if (stockInput) stockInput.addEventListener('input', () => validateField(stockInput, 'numeric'));
    if (priceInput) priceInput.addEventListener('input', () => validateField(priceInput, 'numeric'));

    // Image preview
    if (imageInput) {
        imageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('image-preview');
            const placeholder = document.getElementById('image-placeholder');
            
            if (file) {
                // Validate image type
                if (!file.type.match('image.*')) {
                    showError(imageInput, 'Please select an image file');
                    return;
                }
                clearError(imageInput);

                const reader = new FileReader();
                reader.onload = function(e) {
                    if (preview) {
                        preview.src = e.target.result;
                        preview.classList.remove('hidden');
                    }
                    if (placeholder) {
                        placeholder.classList.add('hidden');
                    }
                }
                reader.readAsDataURL(file);
            }
        });
    }

    // Form submission
    form.addEventListener('submit', (e) => {
        let isValid = true;

        if (!validateField(nameInput, 'required')) isValid = false;
        if (!validateField(descriptionInput, 'required')) isValid = false;
        if (!validateField(categorySelect, 'category')) isValid = false; // logic changed slightly
        if (!validateField(stockInput, 'numeric')) isValid = false;
        if (!validateField(priceInput, 'numeric')) isValid = false;

        if (!isValid) {
            e.preventDefault();
            // Scroll to first error
            const firstError = document.querySelector('.error-message:not(.hidden)');
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }
    });
});
