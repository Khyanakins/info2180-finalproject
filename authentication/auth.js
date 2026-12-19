document.getElementById('login-form').addEventListener('submit', async function (event) {
    event.preventDefault(); // Stop the default page refresh

    const formData = new FormData(this);

    try {
        const response = await fetch('./authentication/login.php', {
            method: 'POST',
            body: formData
        });
        const data = await response.json();

        if (data.status === 'success') {
            // Redirect or load the dashboard view
            window.location.href = './dashboard.php';
        } else {
            document.getElementById('login-error').textContent = data.message;
        }
    } catch (error) {
        console.error('Login error:', error);
        document.getElementById('login-error').textContent = 'Unable to log in. Please try again.';
    }
});