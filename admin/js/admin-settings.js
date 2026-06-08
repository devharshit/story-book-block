document.addEventListener('DOMContentLoaded', function() {
    // Tab switching
    const tabs = document.querySelectorAll('.sb-nav-item[data-tab]');
    const panes = document.querySelectorAll('.sb-tab-pane');

    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            tabs.forEach(t => t.classList.remove('active'));
            panes.forEach(p => p.classList.remove('active'));

            this.classList.add('active');
            const target = this.getAttribute('data-tab');
            const targetPane = document.getElementById(target);
            if (targetPane) {
                targetPane.classList.add('active');
            }
        });
    });

    // Interactive Live Preview Controls
    const progressColor = document.getElementById('field-progressColor');
    const progressColorText = document.getElementById('field-progressColor-text');
    const textColor = document.getElementById('field-textColor');
    const textColorText = document.getElementById('field-textColor-text');
    const borderRadius = document.getElementById('field-borderRadius');
    const shadowToggle = document.getElementById('field-shadow');
    const transitionSelect = document.getElementById('field-transition');

    const phonePreview = document.getElementById('live-phone-preview');
    const progressFill = document.getElementById('preview-progress-fill');
    const ctaBtn = document.getElementById('preview-cta-btn');

    function updatePreview() {
        if (!phonePreview) return;

        // Color updates
        if (progressColor && progressColorText) {
            progressColorText.value = progressColor.value;
            if (progressFill) progressFill.style.backgroundColor = progressColor.value;
            if (ctaBtn) ctaBtn.style.backgroundColor = progressColor.value;
        }

        if (textColor && textColorText) {
            textColorText.value = textColor.value;
            if (ctaBtn) ctaBtn.style.color = textColor.value;
        }

        // Border radius
        if (borderRadius) {
            phonePreview.style.borderRadius = borderRadius.value + 'px';
        }

        // Box shadow
        if (shadowToggle) {
            if (shadowToggle.checked) {
                phonePreview.style.boxShadow = '0 15px 30px rgba(0,0,0,0.6)';
            } else {
                phonePreview.style.boxShadow = 'none';
            }
        }

        // Visual transition representation (change layout colors for effects)
        if (transitionSelect) {
            if (transitionSelect.value === 'cube') {
                phonePreview.style.transform = 'perspective(400px) rotateY(-10deg)';
            } else if (transitionSelect.value === 'flip') {
                phonePreview.style.transform = 'perspective(400px) rotateX(15deg)';
            } else {
                phonePreview.style.transform = 'none';
            }
        }
    }

    if (progressColor) progressColor.addEventListener('input', updatePreview);
    if (textColor) textColor.addEventListener('input', updatePreview);
    if (borderRadius) borderRadius.addEventListener('input', updatePreview);
    if (shadowToggle) shadowToggle.addEventListener('change', updatePreview);
    if (transitionSelect) transitionSelect.addEventListener('change', updatePreview);

    // Trigger once on init
    updatePreview();
});
