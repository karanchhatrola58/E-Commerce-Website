document.addEventListener('DOMContentLoaded', function() {
    // Form validation for order form
    const orderForm = document.getElementById('orderForm');
    if (orderForm) {
        orderForm.addEventListener('submit', function(e) {
            const customerName = document.getElementById('customer_name').value.trim();
            const mobileNumber = document.getElementById('mobile_number').value.trim();
            
            // Validate name
            if (customerName.length < 3) {
                alert('Please enter a valid name (at least 3 characters)');
                e.preventDefault();
                return false;
            }
            
            // Validate mobile number (simple validation)
            if (mobileNumber.length < 10 || !/^\d+$/.test(mobileNumber)) {
                alert('Please enter a valid mobile number (at least 10 digits)');
                e.preventDefault();
                return false;
            }
            
            // Confirm order
            if (!confirm('Are you sure you want to place this order?')) {
                e.preventDefault();
                return false;
            }
        });
    }
});