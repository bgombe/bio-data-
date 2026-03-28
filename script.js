// Get the submit button
const submitBtn = document.getElementById('myBtn');

// Add click event listener to the submit button
submitBtn.addEventListener('click', function(event) {
    // Prevent default form submission
    event.preventDefault();
    
    // Navigate to biodata.html
    window.location.href = 'biodata.html';
});

