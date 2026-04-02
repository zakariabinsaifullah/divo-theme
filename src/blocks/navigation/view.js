document.addEventListener('DOMContentLoaded', function () {
    const navigations = document.querySelectorAll('.wp-block-divonex-navigation');

    navigations.forEach(function (nav) {
        const mobileBars = nav.querySelector('.mobile-bars');
        const mobileMenu = nav.querySelector('.divonex-mobile');
        const closeBtn = mobileMenu.querySelector('.close-btn');

        mobileBars.addEventListener('click', function () {
            mobileMenu.classList.toggle('is-active');
        });

        closeBtn.addEventListener('click', function () {
            mobileMenu.classList.remove('is-active');
        });
    });
});
