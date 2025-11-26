document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('userForm');
    if (!form) return;

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        console.log(formData);
        formData.append("isSubmitted", true)
        fetch('/users/new', {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(response => response.json())
        
        .then(data => {
            if (data.success) {
                const modalEl = document.getElementById('newUserModal');
                const modal = bootstrap.Modal.getInstance(modalEl);
                modal.hide();
            }
        });
    });
});
