// ============================================================
// assets/js/main.js — ExpenseWise Client-Side Enhancements
// ============================================================
// Lightweight JS for UI polish. No heavy frameworks needed.
// ============================================================

document.addEventListener('DOMContentLoaded', function () {

    // ---- Auto-dismiss flash messages after 4 seconds ----
    const flash = document.querySelector('.flash-msg');
    if (flash) {
        setTimeout(function () {
            flash.style.transition = 'opacity .5s ease';
            flash.style.opacity = '0';
            setTimeout(function () { flash.remove(); }, 500);
        }, 4000);
    }

    // ---- Animate table rows in staggered fashion ----
    const rows = document.querySelectorAll('.expense-table tbody tr');
    rows.forEach(function (row, i) {
        row.style.opacity = '0';
        row.style.transform = 'translateY(6px)';
        row.style.transition = 'opacity .25s ease, transform .25s ease';
        setTimeout(function () {
            row.style.opacity = '1';
            row.style.transform = 'translateY(0)';
        }, 40 + i * 30);
    });

    // ---- Confirm delete with a friendlier message ----
    // (Handled inline via onclick on the delete links in PHP)

    // ---- Live amount formatting hint ----
    const amountInput = document.getElementById('amount');
    if (amountInput) {
        amountInput.addEventListener('blur', function () {
            if (this.value && !isNaN(this.value)) {
                this.value = parseFloat(this.value).toFixed(2);
            }
        });
    }

    // ---- Mark active nav link (if ever extended with more pages) ----
    const currentPath = window.location.pathname.split('/').pop();
    document.querySelectorAll('.nav-link').forEach(function (link) {
        if (link.getAttribute('href') === currentPath) {
            link.classList.add('active');
        }
    });
});