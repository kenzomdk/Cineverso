const profileBox = document.querySelector('.profile-box');
const avatarCircle = document.querySelector('.avatar-circle');

const authModal = document.querySelector('.auth-modal');
const loginBtnModal = document.querySelector('.login-btn-modal');
const closeBtnModal = document.querySelector('.close-btn-modal');
const loginLink = document.querySelector('.login-link');
const registerLink = document.querySelector('.register-link');

if (avatarCircle) {
    avatarCircle.addEventListener('click', () => {
        profileBox.classList.toggle('show');
    });
}

if (loginBtnModal) {
    loginBtnModal.addEventListener('click', () => {
        authModal.classList.add("show");
    });
}

if (closeBtnModal) {
    closeBtnModal.addEventListener('click', () => {
        authModal.classList.remove("show");
    });
}

if (registerLink) {
    registerLink.addEventListener('click', (e) => {
        e.preventDefault();
        authModal.classList.add("slide");
    });
}

if (loginLink) {
    loginLink.addEventListener('click', (e) => {
        e.preventDefault();
        authModal.classList.remove("slide");
    });
}
