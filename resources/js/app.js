import '@popperjs/core';
import 'bootstrap/dist/js/bootstrap.min.js';

// whatsapp js 
const whatsappBtn = document.getElementById("whatsapp-chat");
const firstMessage = "Hello, I am interested in your service";
const encodedMessage = encodeURIComponent(firstMessage);
const phoneNumber = "12035368846";
whatsappBtn.href = `https://wa.me/${phoneNumber}?text=${encodedMessage}`;


//Image Gellary js start
const images = document.querySelectorAll('.gallery-img');
const modalEl = document.getElementById('imageModal');
const modalImg = document.getElementById('modalImage');
const modal = new bootstrap.Modal(modalEl);
let currentIndex = 0;

// Open modal
images.forEach((img, index) => {
    img.addEventListener('click', () => {
        currentIndex = index;
        modalImg.src = img.src;
        modal.show();
    });
});

// Show image by index
function showImage(index) {
    if (index < 0) index = images.length - 1;
    if (index >= images.length) index = 0;
    currentIndex = index;
    modalImg.src = images[currentIndex].src;
}

// Navigation buttons
document.querySelector('.nav-prev').onclick = () => showImage(currentIndex - 1);
document.querySelector('.nav-next').onclick = () => showImage(currentIndex + 1);

// Keyboard controls
document.addEventListener('keydown', e => {
    if (!modalEl.classList.contains('show')) return;
    if (e.key === 'ArrowLeft') showImage(currentIndex - 1);
    if (e.key === 'ArrowRight') showImage(currentIndex + 1);
});

// Click image to close
modalImg.addEventListener('click', () => modal.hide());
//Image Gellary js end


 // Hide custom-success-message the message after 3 seconds
setTimeout(function() {
    var msg = document.getElementById('successMessage');
    if(msg) {
        msg.style.transition = "opacity 0.5s";
        msg.style.opacity = 0;
        setTimeout(() => { msg.remove(); }, 500);
    }
}, 3000);