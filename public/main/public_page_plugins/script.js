const modal = document.getElementById('login');
const closeButton = document.querySelector('.close-modal');
const loginLinks = document.querySelectorAll('a[href="#login"]');
const loginPanel = document.getElementById('loginPanel');
const registerPanel = document.getElementById('registerPanel');
const otpPanel = document.getElementById('otpPanel');
const loginNote = document.getElementById('loginNote');
const otpNote = document.getElementById('otpNote');
const otpPhoneDisplay = document.getElementById('otpPhoneDisplay');

function openLogin(event) {
  if (event) event.preventDefault();
  showLoginPanel();
  modal.classList.add('open');
  modal.setAttribute('aria-hidden', 'false');
  document.body.style.overflow = 'hidden';
}
function closeLogin() {
  modal.classList.remove('open');
  modal.setAttribute('aria-hidden', 'true');
  document.body.style.overflow = '';
}
function showLoginPanel() {
  loginPanel.hidden = false;
  registerPanel.hidden = true;
  otpPanel.hidden = true;
}
function showRegisterPanel() {
  loginPanel.hidden = true;
  registerPanel.hidden = false;
  otpPanel.hidden = true;
}
function showOtpPanel(phoneNumber) {
  loginPanel.hidden = true;
  registerPanel.hidden = true;
  otpPanel.hidden = false;
  otpPhoneDisplay.textContent = phoneNumber;
  document.getElementById('otpCode').focus();
}

loginLinks.forEach(link => link.addEventListener('click', openLogin));
closeButton.addEventListener('click', closeLogin);
document.getElementById('showRegister').addEventListener('click', showRegisterPanel);
document.getElementById('showLogin').addEventListener('click', showLoginPanel);
document.getElementById('backToRegister').addEventListener('click', showRegisterPanel);
modal.addEventListener('click', event => {
  if (event.target === modal) closeLogin();
});
document.addEventListener('keydown', event => {
  if (event.key === 'Escape') closeLogin();
});

// document.getElementById('loginForm').addEventListener('submit', event => {
//   event.preventDefault();
//   loginNote.textContent = 'Demo only: connect this form to your backend login endpoint.';
// });

// document.getElementById('registerForm').addEventListener('submit', event => {
//   event.preventDefault();
//   const form = event.currentTarget;
//   if (!form.reportValidity()) return;
//   const formData = new FormData(form);
//   const phoneNumber = String(formData.get('phone_number') || '').trim();
//   // Demo flow only. Request and send the real OTP securely from your backend.
//   showOtpPanel(phoneNumber);
// });

// document.getElementById('otpForm').addEventListener('submit', event => {
//   event.preventDefault();
//   const form = event.currentTarget;
//   if (!form.reportValidity()) return;
//   otpNote.textContent = 'OTP form validated. Connect this form to your backend OTP verification endpoint.';
// });

// document.getElementById('year').textContent = new Date().getFullYear();
