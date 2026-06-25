/**
 * GradeCTF - Main JavaScript
 */

document.addEventListener('DOMContentLoaded', function() {
    // Auto-dismiss flash messages after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.5s';
            setTimeout(function() {
                alert.remove();
            }, 500);
        }, 5000);
    });

    // Mobile sidebar toggle
    const sidebar = document.querySelector('.sidebar');
    if (sidebar) {
        // Create mobile menu button if needed
        if (window.innerWidth <= 768) {
            const menuBtn = document.createElement('button');
            menuBtn.className = 'mobile-menu-btn';
            menuBtn.innerHTML = '&#9776; Menu';
            menuBtn.style.cssText = 'position:fixed;top:1rem;left:1rem;z-index:1001;background:var(--primary);color:#000;border:none;padding:0.5rem 1rem;border-radius:4px;cursor:pointer;';
            document.body.appendChild(menuBtn);

            menuBtn.addEventListener('click', function() {
                sidebar.classList.toggle('open');
            });

            // Close sidebar when clicking outside
            document.addEventListener('click', function(e) {
                if (!sidebar.contains(e.target) && !menuBtn.contains(e.target)) {
                    sidebar.classList.remove('open');
                }
            });
        }
    }

    // Flag input validation
    const flagInputs = document.querySelectorAll('.flag-input');
    flagInputs.forEach(function(input) {
        input.addEventListener('input', function() {
            if (!this.value.startsWith('GRADCTF{') && this.value.length > 0) {
                this.style.borderColor = 'var(--danger)';
            } else {
                this.style.borderColor = 'var(--border)';
            }
        });
    });

    // Console hints for CTF players
    console.log('%c🎓 GradeCTF - Cybersecurity CTF', 'color: #00ff88; font-size: 20px; font-weight: bold;');
    console.log('%cWelcome to the challenge! Happy hacking!', 'color: #888; font-size: 14px;');
    console.log('%c💡 Tip: Inspect the source code carefully...', 'color: #ffaa00; font-size: 12px;');
});
