document.addEventListener('DOMContentLoaded', function () {
    const sliderContainer = document.querySelector('#post-slider');
    if (!sliderContainer) return;

    const slides = sliderContainer.children;
    if (slides.length === 0) return;

    // Clone slides for infinite loop effect
    for (let i = 0; i < slides.length; i++) {
        sliderContainer.appendChild(slides[i].cloneNode(true));
    }

    let currentIndex = 0;
    const totalSlides = slides.length;

    function animate() {
        currentIndex++;
        sliderContainer.style.transition = 'transform 0.5s ease-in-out';
        sliderContainer.style.transform = `translateX(-${currentIndex * 100 / 3}%)`; // Assuming 3 slides are visible

        // Reset to the beginning when the cloned part is reached
        if (currentIndex === totalSlides) {
            setTimeout(() => {
                sliderContainer.style.transition = 'none';
                sliderContainer.style.transform = 'translateX(0)';
                currentIndex = 0;
            }, 500);
        }
    }

    if (totalSlides > 3) { // Only slide if there are more posts than can be displayed
      setInterval(animate, 5000); // Loop every 5 seconds
    }
});
