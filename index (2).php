document.addEventListener('DOMContentLoaded', function() {
    const menuToggle = document.querySelector('.menu-toggle');
    const mainNav = document.querySelector('.main-nav');

    if (menuToggle && mainNav) {
        menuToggle.addEventListener('click', function() {
            const open = mainNav.classList.toggle('is-open');
            menuToggle.setAttribute('aria-expanded', String(open));
            menuToggle.setAttribute('aria-label', open ? 'Fechar menu' : 'Abrir menu');
            const icon = menuToggle.querySelector('i');
            if (icon) {
                icon.classList.toggle('fa-bars', !open);
                icon.classList.toggle('fa-times', open);
            }
        });
    }

    const flashMessages = document.querySelectorAll('.flash-message');
    flashMessages.forEach(msg => {
        setTimeout(() => {
            msg.style.opacity = '0';
            msg.style.transition = 'opacity 0.5s ease';
            setTimeout(() => msg.remove(), 500);
        }, 5000);
    });

    const adminToggle = document.querySelector('.admin-menu-toggle');
    const adminSidebar = document.querySelector('.admin-sidebar');
    if (adminToggle && adminSidebar) {
        adminToggle.addEventListener('click', function() {
            const open = adminSidebar.classList.toggle('is-open');
            adminToggle.setAttribute('aria-label', open ? 'Fechar menu administrativo' : 'Abrir menu administrativo');
            const icon = adminToggle.querySelector('i');
            if (icon) {
                icon.classList.toggle('fa-bars', !open);
                icon.classList.toggle('fa-times', open);
            }
        });
    }

    const imageInput = document.querySelector('#imagem');
    const imageLabel = document.querySelector('.upload-box');
    if (imageInput && imageLabel) {
        imageInput.addEventListener('change', function() {
            const fileName = this.files && this.files[0] ? this.files[0].name : '';
            const text = imageLabel.querySelector('strong');
            if (text && fileName) text.textContent = fileName;
        });
    }
});
