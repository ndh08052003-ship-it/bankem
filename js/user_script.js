// user_script.js - an toàn: kiểm tra tồn tại selectors trước khi dùng
document.addEventListener('DOMContentLoaded', function() {
    const searchForm = document.querySelector('.header .flex .search-form');
    const profile = document.querySelector('.header .flex .profile-detail');
    const menuBtn = document.querySelector('#menu-btn');
    const userBtn = document.querySelector('#user-btn');
    const searchBtn = document.querySelector('#search-btn');
    const navbar = document.querySelector('.navbar');

    if (userBtn && profile) {
        userBtn.addEventListener('click', () => {
            profile.classList.toggle('active');
            if (searchForm) searchForm.classList.remove('active');
        });
    }

    if (searchBtn && searchForm) {
        searchBtn.addEventListener('click', () => {
            searchForm.classList.toggle('active');
            if (profile) profile.classList.remove('active');
        });
    }

    if (menuBtn && navbar) {
        menuBtn.addEventListener('click', () => {
            navbar.classList.toggle('active');
        });
    }
});