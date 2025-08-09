// Contact form JavaScript

document.addEventListener('DOMContentLoaded', function() {
    const contactForm = document.getElementById('contactForm');
    
    if (contactForm) {
        // Create a form status element if it doesn't exist
        let formStatus = document.getElementById('formStatus');
        if (!formStatus) {
            formStatus = document.createElement('div');
            formStatus.id = 'formStatus';
            contactForm.appendChild(formStatus);
        }
        
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form data
            const formData = new FormData(contactForm);
            
            // Show loading state
            const submitBtn = contactForm.querySelector('button[type="submit"]');
            const originalBtnText = submitBtn.textContent;
            submitBtn.textContent = 'Sending...';
            submitBtn.disabled = true;
            
            // Create AJAX request
            const xhr = new XMLHttpRequest();
            xhr.open('POST', contactForm.getAttribute('action'), true);
            
            xhr.onload = function() {
                // Reset button
                submitBtn.textContent = originalBtnText;
                submitBtn.disabled = false;
                
                if (this.status === 200) {
                    try {
                        const response = JSON.parse(this.responseText);
                        
                        if (response.success) {
                            // Show success message
                            formStatus.className = 'success';
                            formStatus.textContent = response.message || 'Message sent successfully!';
                            
                            // Reset form
                            contactForm.reset();
                        } else {
                            // Show error message
                            formStatus.className = 'error';
                            formStatus.textContent = response.message || 'An error occurred. Please try again.';
                        }
                    } catch (e) {
                        // Show parsing error
                        formStatus.className = 'error';
                        formStatus.textContent = 'An error occurred while processing your request.';
                        console.error('Error parsing JSON:', e);
                    }
                } else {
                    // Show HTTP error
                    formStatus.className = 'error';
                    formStatus.textContent = 'Server error. Please try again later.';
                    console.error('Request failed with status:', this.status);
                }
            };
            
            xhr.onerror = function() {
                // Reset button
                submitBtn.textContent = originalBtnText;
                submitBtn.disabled = false;
                
                // Show network error
                formStatus.className = 'error';
                formStatus.textContent = 'Network error. Please check your connection.';
                console.error('Network error occurred');
            };
            
            // Send the form data
            xhr.send(formData);
        });
    }
    
    // Form validation functions
    function validateEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }
    
    // Add input validation if needed
    const emailInput = document.getElementById('email');
    if (emailInput) {
        emailInput.addEventListener('blur', function() {
            if (!validateEmail(this.value) && this.value !== '') {
                this.classList.add('invalid');
                // Optional: show validation message
            } else {
                this.classList.remove('invalid');
                // Optional: hide validation message
            }
        });
    }
});