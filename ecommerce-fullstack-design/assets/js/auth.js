// Auth related scripts
$(document).ready(function() {
    // Password validation on signup
    $('#signupForm').submit(function(e) {
        var password = $('#password').val();
        var confirm = $('#confirmPassword').val();
        
        if (password !== confirm) {
            e.preventDefault();
            showToast('error', 'Passwords do not match!');
        }
    });
});