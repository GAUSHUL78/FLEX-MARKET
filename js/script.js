// Main JavaScript file

document.addEventListener('DOMContentLoaded', function() {
    // Toggle Add Product Form
    const toggleButton = document.getElementById('toggleAddProductForm');
    const addProductForm = document.getElementById('addProductForm');
    
    if (toggleButton && addProductForm) {
        toggleButton.addEventListener('click', function() {
            if (addProductForm.style.display === 'none') {
                addProductForm.style.display = 'block';
                toggleButton.textContent = 'Hide Form';
            } else {
                addProductForm.style.display = 'none';
                toggleButton.textContent = 'Add New Item';
            }
        });
    }
    
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);
            
            if (targetElement) {
                window.scrollTo({
                    top: targetElement.offsetTop - 70, // Offset for header
                    behavior: 'smooth'
                });
            }
        });
    });
    
    // Header scroll effect
    const header = document.querySelector('header');
    let lastScrollTop = 0;
    
    window.addEventListener('scroll', function() {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        
        if (scrollTop > 100) {
            header.classList.add('header-scrolled');
        } else {
            header.classList.remove('header-scrolled');
        }
        
        lastScrollTop = scrollTop;
    });
    
    // Helper function to escape HTML to prevent XSS
    function escapeHTML(str) {
        return str
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }
});