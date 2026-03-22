import './bootstrap';

// Success message auto-hide only
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('[data-auto-hide]').forEach(function(element) {
        const delay = parseInt(element.getAttribute('data-auto-hide')) || 2000;
        setTimeout(function() {
            element.style.transition = 'opacity 0.3s ease';
            element.style.opacity = '0';
            setTimeout(() => element.remove(), 300);
        }, delay);
    });
});

/* ============================================
   SMOOTH CONTINUOUS SCROLL BEHAVIOR
   ============================================ */

let isSpacePressed = false;
let scrollVelocity = 0;
const maxVelocity = 8; // pixels per frame max speed
const acceleration = 0.3; // how fast to accelerate
const friction = 0.8; // how fast to decelerate (0-1, lower = faster stop)
let animationFrameId = null;

function continuousScroll() {
    const maxScroll = document.documentElement.scrollHeight - window.innerHeight;
    const currentScroll = window.scrollY;

    if (isSpacePressed && scrollVelocity < maxVelocity) {
        scrollVelocity = Math.min(scrollVelocity + acceleration, maxVelocity);
    } else if (!isSpacePressed && scrollVelocity > 0) {
        scrollVelocity = Math.max(scrollVelocity * friction, 0);
    }

    const nextScroll = Math.min(currentScroll + scrollVelocity, maxScroll);
    window.scrollTo(0, nextScroll);

    if (scrollVelocity > 0.01 || isSpacePressed) {
        animationFrameId = requestAnimationFrame(continuousScroll);
    } else {
        scrollVelocity = 0;
        animationFrameId = null;
    }
}

// Handle Space bar for continuous smooth scrolling
document.addEventListener('keydown', (e) => {
    if (e.code === 'Space') {
        // Check if focused element is an input field
        const activeElement = document.activeElement;
        if (activeElement.tagName === 'TEXTAREA' ||
            (activeElement.tagName === 'INPUT' && activeElement.type !== 'button')) {
            return;
        }

        if (!isSpacePressed) {
            e.preventDefault();
            isSpacePressed = true;
            if (!animationFrameId) {
                continuousScroll();
            }
        }
    }
});

document.addEventListener('keyup', (e) => {
    if (e.code === 'Space') {
        isSpacePressed = false;
    }
});
