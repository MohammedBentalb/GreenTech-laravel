// User Role Management Modal Functions

function openRoleModal(userId, userName, userRoles) {
    const modal = document.getElementById('roleModal');
    const content = document.getElementById('roleModalContent');
    const form = document.getElementById('roleForm');
    const nameSpan = document.getElementById('modalUserName');
    
    nameSpan.textContent = userName;
    form.action = `/dashboard/users/${userId}/roles`;
    
    // Reset checkboxes
    document.querySelectorAll('input[name="roles[]"]').forEach(cb => {
        cb.checked = false;
    });

    // Set checkboxes for user's current roles
    userRoles.forEach(roleId => {
        const checkbox = document.getElementById('role_' + roleId);
        if(checkbox) checkbox.checked = true;
    });

    // Show modal with animation
    modal.classList.remove('hidden');
    setTimeout(() => {
        modal.classList.remove('opacity-0');
        modal.classList.add('flex');
        content.classList.remove('scale-95');
        content.classList.add('scale-100');
    }, 10);
}

function closeRoleModal() {
    const modal = document.getElementById('roleModal');
    const content = document.getElementById('roleModalContent');
    
    modal.classList.add('opacity-0');
    content.classList.remove('scale-100');
    content.classList.add('scale-95');
    
    setTimeout(() => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }, 300);
}

// Close modal when clicking outside
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('roleModal');
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                closeRoleModal();
            }
        });
    }
});

// Make functions globally available
window.openRoleModal = openRoleModal;
window.closeRoleModal = closeRoleModal;
