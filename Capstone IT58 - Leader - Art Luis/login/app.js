const sign_in_btn = document.querySelector("#sign-in-btn");
const sign_in_btn2 = document.querySelector("#sign-in-btn2");
const sign_up_btn = document.querySelector("#sign-up-btn");
const sign_up_btn2 = document.querySelector("#sign-up-btn2");
const container = document.querySelector(".container");


const savedMode = localStorage.getItem("mode");

if (savedMode) {
  container.classList.add(savedMode);
}

sign_up_btn.addEventListener('click', () => {
  container.classList.add("sign-up-mode");

  localStorage.setItem("mode", "sign-up-mode");
});

sign_in_btn.addEventListener('click', () => {
  container.classList.remove("sign-up-mode");
  localStorage.setItem("mode", "");
});

sign_up_btn2.addEventListener('click', () => {
  container.classList.add("sign-up-mode");

  localStorage.setItem("mode", "sign-up-mode");
});

sign_in_btn2.addEventListener('click', () => {
  container.classList.remove("sign-up-mode");
  localStorage.setItem("mode", "");
});
