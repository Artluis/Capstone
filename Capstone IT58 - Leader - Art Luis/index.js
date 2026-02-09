window.onscroll = function() {myFunction()};
        
var navbar = document.getElementById("navbar");
var sticky = navbar.offsetTop;

function myFunction() {
  if (window.pageYOffset >= sticky) {
    navbar.classList.add("sticky")
  } else {
    navbar.classList.remove("sticky");
  }
}

    // Reset scroll position to the top on page load
    window.onload = function() {
        window.scrollTo(0, 0);
    };
    document.addEventListener("DOMContentLoaded", function() {
      const links = document.querySelectorAll(".nav__links a");
    
      links.forEach(link => {
        link.addEventListener("click", function() {
          links.forEach(l => l.classList.remove("active")); // Remove active class from all links
          this.classList.add("active"); // Add active class to the clicked link
        });
      });
    });
    document.addEventListener("DOMContentLoaded", function() {
      const paragraphs = document.querySelectorAll(".reactive-text");
    
      paragraphs.forEach(paragraph => {
        const words = paragraph.innerText.split(" ");
        paragraph.innerHTML = ""; // Clear the paragraph content
    
        words.forEach(word => {
          const span = document.createElement("span");
          span.innerText = word + " "; // Add space after each word
          paragraph.appendChild(span);
        });
      });
    
      // Handle the active state for navbar links
      const links = document.querySelectorAll(".nav__links a");
    
      links.forEach(link => {
        link.addEventListener("click", function() {
          links.forEach(l => l.classList.remove("active")); // Remove active class from all links
          this.classList.add("active"); // Add active class to the clicked link
        });
      });
    });
    document.addEventListener("DOMContentLoaded", function() {
      const paragraphs = document.querySelectorAll(".reactive-text");
    
      paragraphs.forEach(paragraph => {
        const words = paragraph.innerText.split(" ");
        paragraph.innerHTML = ""; // Clear the paragraph content
    
        words.forEach(word => {
          const span = document.createElement("span");
          span.innerText = word + " "; // Add space after each word
          paragraph.appendChild(span);
        });
      });
    
      // Handle the active state for navbar links
      const links = document.querySelectorAll(".nav__links a");
    
      links.forEach(link => {
        link.addEventListener("click", function() {
          links.forEach(l => l.classList.remove("active")); // Remove active class from all links
          this.classList.add("active"); // Add active class to the clicked link
        });
      });
    });
    
    document.addEventListener("DOMContentLoaded", function() {
      const paragraphs = document.querySelectorAll(".others p");
    
      paragraphs.forEach(paragraph => {
        const words = paragraph.innerText.split(" ");
        paragraph.innerHTML = ""; // Clear the paragraph content
    
        words.forEach(word => {
          const span = document.createElement("span");
          span.innerText = word + " "; // Add space after each word
          paragraph.appendChild(span);
        });
      });
    
      // Handle the active state for navbar links
      const links = document.querySelectorAll(".nav__links a");
    
      links.forEach(link => {
        link.addEventListener("click", function() {
          links.forEach(l => l.classList.remove("active")); // Remove active class from all links
          this.classList.add("active"); // Add active class to the clicked link
        });
      });
    });
    
    const q = document.querySelectorAll('.q');
    const a = document.querySelectorAll('.a');
    const arr = document.querySelectorAll('.arrow');
    
    for (let i = 0; i < q.length; i++) {
      q[i].addEventListener('click', () => {
        a[i].classList.toggle('a-opened');
        arr[i].classList.toggle('arrow-rotated');
      });
    }
    