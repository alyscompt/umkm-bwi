// Global Error Handler untuk mencegah error yang tidak tertangani
window.addEventListener('error', function(e) {
    // Filter error yang terkait dengan contact.has_email
    if (e.message && e.message.includes('has_email') && e.message.includes('contact')) {
        console.warn('Error terkait contact.has_email ditangani:', e.message);
        e.preventDefault(); // Prevent error dari muncul di console
        return true;
    }
    return false;
});

// Error handler untuk unhandled promise rejections
window.addEventListener('unhandledrejection', function(e) {
    if (e.reason && e.reason.message && e.reason.message.includes('has_email') && e.reason.message.includes('contact')) {
        console.warn('Unhandled promise rejection terkait contact.has_email:', e.reason);
        e.preventDefault();
        return true;
    }
    return false;
});

// Safe property access helper
function safeGet(obj, path, defaultValue) {
    if (!obj || typeof obj !== 'object') return defaultValue;
    
    var keys = path.split('.');
    var current = obj;
    
    for (var i = 0; i < keys.length; i++) {
        if (current === null || current === undefined) {
            return defaultValue;
        }
        current = current[keys[i]];
    }
    
    return current !== undefined ? current : defaultValue;
}

// Usage example:
// var hasEmail = safeGet(data, 'contact.has_email', false);

