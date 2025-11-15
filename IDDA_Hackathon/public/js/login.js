function selectTab(tab) {
    // Update hidden input
    document.getElementById('account_type').value = tab;
    
    // Update button styles
    const tabs = ['personal', 'business', 'investment'];
    tabs.forEach(t => {
        const btn = document.getElementById('tab-' + t);
        if (t === tab) {
            btn.classList.remove('text-slate-400', 'hover:text-white');
            btn.classList.add('bg-pink-500', 'text-white');
        } else {
            btn.classList.remove('bg-pink-500', 'text-white');
            btn.classList.add('text-slate-400', 'hover:text-white');
        }
    });
}

// Event delegation for tab buttons
document.addEventListener('DOMContentLoaded', function() {
    const tabContainer = document.querySelector('.flex.gap-2.bg-slate-800');
    if (tabContainer) {
        tabContainer.addEventListener('click', (e) => {
            const button = e.target.closest('button[data-tab]');
            if (button) {
                const tab = button.getAttribute('data-tab');
                selectTab(tab);
            }
        });
    }
});

