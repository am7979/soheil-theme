document.addEventListener('DOMContentLoaded', () => {
    const popup = document.getElementById('newsletter-popup');
    if (!popup) return;
    const closeBtn = document.getElementById('popup-close-btn');
    const form = document.getElementById('popup-form');
    const submitBtn = document.getElementById('popup-submit-btn');
    const requiredFields = form.querySelectorAll('[required]');
    const formContent = document.getElementById('popup-form-content');
    const successContent = document.getElementById('popup-success-content');

    const showPopup = () => {
        const lastShown = localStorage.getItem('popupLastSeen');
        const fourteenDays = 14 * 24 * 60 * 60 * 1000;
        if (!lastShown || (Date.now() - lastShown > fourteenDays)) {
            popup.classList.add('visible');
        }
    };

    const hidePopup = () => {
        popup.classList.remove('visible');
        localStorage.setItem('popupLastSeen', Date.now());
    };

    let hasTriggered = false;
    const triggerPopup = () => {
        if (!hasTriggered) {
            showPopup();
            hasTriggered = true;
        }
    };

    document.addEventListener('mouseout', e => {
        if (e.toElement === null && e.relatedTarget === null) {
            triggerPopup();
        }
    });

    window.addEventListener('scroll', () => {
        const scrollPercent = (window.scrollY / (document.body.scrollHeight - window.innerHeight)) * 100;
        if (scrollPercent > 50) {
            triggerPopup();
        }
    });

    closeBtn.addEventListener('click', hidePopup);
    popup.addEventListener('click', e => {
        if (e.target === popup) hidePopup();
    });
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape' && popup.classList.contains('visible')) hidePopup();
    });

    function validateForm() {
        let allValid = true;
        requiredFields.forEach(field => {
            if (field.type === 'checkbox') {
                if (!field.checked) allValid = false;
            } else {
                if (field.value.trim() === '' || !field.checkValidity()) allValid = false;
            }
        });
        submitBtn.disabled = !allValid;
    }
    requiredFields.forEach(field => field.addEventListener('input', validateForm));

    form.addEventListener('submit', e => {
        e.preventDefault();
        submitBtn.innerText = window.soheilPopup?.subscribing || 'Subscribing...';
        setTimeout(() => {
            formContent.style.display = 'none';
            successContent.style.display = 'block';
            localStorage.setItem('popupLastSeen', Date.now());
            setTimeout(hidePopup, 3000);
        }, 1000);
    });
});
