/**
 * Portfolio Main JavaScript
 * Handles form submissions and general interactions
 */

document.addEventListener('DOMContentLoaded', () => {
    // Contact Form Submission Handling
    // General Form Submission Handler
    const handleFormSubmit = async (formId, targetUrl) => {
        const form = document.getElementById(formId);
        if (!form) return;
        
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const formData = new FormData(form);
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalBtnText = submitBtn.textContent;
            
            submitBtn.textContent = 'Sending...';
            submitBtn.disabled = true;

            try {
                // Add a cache-buster to avoid any browser caching issues
                const urlWithBuster = targetUrl + '?t=' + new Date().getTime();
                
                const response = await fetch(urlWithBuster, {
                    method: 'POST',
                    body: formData
                });
                
                const responseText = await response.text();
                let result;
                try {
                    result = JSON.parse(responseText);
                } catch (e) {
                    console.error('Server returned invalid JSON:', responseText);
                    alert('Server Error: The backend returned an invalid response. Please check PHP error logs.');
                    return;
                }
                
                if (result.success) {
                    // Redirect to success page to show the stored data
                    window.location.href = `success.php?id=${result.id}&type=${result.type}`;
                    form.reset();
                } else {
                    alert('Backend Error: ' + result.message);
                }
            } catch (error) {
                console.error('Submission error:', error);
                const fullUrl = window.location.origin + window.location.pathname.substring(0, window.location.pathname.lastIndexOf('/')) + '/' + targetUrl;
                alert(`Connection Error: Could not reach '${targetUrl}'. \nFull URL: ${fullUrl}\n\nCheck if Apache is running in XAMPP.`);
            } finally {
                submitBtn.textContent = originalBtnText;
                submitBtn.disabled = false;
            }
        });
    };

    handleFormSubmit('contactForm', 'process-contact.php');
    handleFormSubmit('orderForm', 'process-weborder.php');

    // Initialize Animations
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100,
            easing: 'ease-in-out'
        });
    }

    // Language Dropdown handling (Optional but requested on site)
    const langOptions = document.querySelectorAll('.language-option');
    if (langOptions.length > 0) {
        langOptions.forEach(opt => {
            opt.addEventListener('click', (e) => {
                e.preventDefault();
                const lang = opt.getAttribute('data-lang');
                console.log('Language changed to:', lang);
                // Implementation for translation could go here
            });
        });
    }
});
