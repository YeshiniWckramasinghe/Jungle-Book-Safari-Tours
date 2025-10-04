// Optional JavaScript to handle buttons if needed
document.querySelectorAll('.btn').forEach(btn => {
    btn.addEventListener('click', function() {
        alert('Button clicked: ' + this.textContent);
    });
});