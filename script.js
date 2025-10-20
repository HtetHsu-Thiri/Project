document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('contactForm');
    const formMessage = document.getElementById('formMessage');

    if (form) {
        form.addEventListener('submit', async (e) => {
            e.preventDefault(); // Stop the default form submission

            const formData = new FormData(form);
            formMessage.textContent = 'Sending...';
            formMessage.style.color = 'orange';

            try {
                // Send data to the PHP handler
                const response = await fetch('send_email.php', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.text();

                if (response.ok && result.includes('success')) {
                    formMessage.textContent = 'Message sent successfully! We will be in touch.';
                    formMessage.style.color = 'green';
                    form.reset(); // Clear the form
                } else {
                    formMessage.textContent = 'Error: ' + result;
                    formMessage.style.color = 'red';
                }
            } catch (error) {
                console.error('Submission failed:', error);
                formMessage.textContent = 'An network error occurred. Please try again.';
                formMessage.style.color = 'red';
            }
        });
    }
});