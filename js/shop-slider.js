document.addEventListener('DOMContentLoaded', function() {
    // Select elements
    const shopContainer = document.querySelector('.shop-slider');
    const shopCards = document.querySelectorAll('.shop-item');
    let currentIndex = 0;
    
    if (shopCards.length === 0) return;
    
    // Create slider track to hold all items
    const sliderTrack = document.createElement('div');
    sliderTrack.className = 'shop-slider-track';
    
    // Move all cards to the track
    while (shopContainer.firstChild) {
        if (shopContainer.firstChild.classList && shopContainer.firstChild.classList.contains('shop-item')) {
            sliderTrack.appendChild(shopContainer.firstChild);
        } else {
            shopContainer.removeChild(shopContainer.firstChild);
        }
    }
    
    shopContainer.appendChild(sliderTrack);
    
    // Create navigation controls
    const navContainer = document.createElement('div');
    navContainer.className = 'shop-slider-nav';
    
    const prevButton = document.createElement('button');
    prevButton.className = 'prev';
    prevButton.innerHTML = '&lt;';
    prevButton.setAttribute('aria-label', 'Previous');
    
    const nextButton = document.createElement('button');
    nextButton.className = 'next';
    nextButton.innerHTML = '&gt;';
    nextButton.setAttribute('aria-label', 'Next');
    
    navContainer.appendChild(prevButton);
    navContainer.appendChild(nextButton);
    shopContainer.appendChild(navContainer);
    
    // Determine visible items based on screen width
    function getVisibleItems() {
        if (window.innerWidth < 768) {
            return 1; // Mobile: 1 card
        } else if (window.innerWidth < 992) {
            return 2; // Tablet: 2 cards
        } else if (window.innerWidth < 1200) {
            return 3; // Small desktop: 3 cards
        } else {
            return 4; // Large desktop: 4 cards
        }
    }
    
    // Update card widths based on viewport size
    function updateCardWidths() {
        const visibleItems = getVisibleItems();
        const items = document.querySelectorAll('.shop-item');
        
        items.forEach(item => {
            // Calculate percentage with slight adjustment to prevent wrapping
            const percentage = (100 / visibleItems);
            item.style.flex = `0 0 ${percentage}%`;
            item.style.maxWidth = `${percentage}%`;
        });
    }
    
    // Move to a specific index with smooth transition
    function goToSlide(index) {
        const visibleItems = getVisibleItems();
        const items = document.querySelectorAll('.shop-item');
        const totalItems = items.length;
        
        // Prevent going out of bounds
        if (index < 0) {
            index = 0;
        } else if (index > totalItems - visibleItems) {
            index = Math.max(0, totalItems - visibleItems);
        }
        
        currentIndex = index;
        
        // Calculate the translation percentage
        const offsetPercentage = -(currentIndex * (100 / visibleItems));
        sliderTrack.style.transform = `translateX(${offsetPercentage}%)`;
        
        // Update button states
        updateButtonStates();
    }
    
    // Update navigation button states
    function updateButtonStates() {
        const visibleItems = getVisibleItems();
        const totalItems = document.querySelectorAll('.shop-item').length;
        
        // Disable previous button if at the beginning
        if (currentIndex <= 0) {
            prevButton.disabled = true;
            prevButton.style.opacity = '0.5';
        } else {
            prevButton.disabled = false;
            prevButton.style.opacity = '1';
        }
        
        // Disable next button if at the end
        if (currentIndex >= totalItems - visibleItems) {
            nextButton.disabled = true;
            nextButton.style.opacity = '0.5';
        } else {
            nextButton.disabled = false;
            nextButton.style.opacity = '1';
        }
    }
    
    // Set up event listeners for navigation
    prevButton.addEventListener('click', () => goToSlide(currentIndex - 1));
    nextButton.addEventListener('click', () => goToSlide(currentIndex + 1));
    
    // Auto-advance the slider
    let autoplayInterval = setInterval(() => {
        const items = document.querySelectorAll('.shop-item');
        const visibleItems = getVisibleItems();
        
        if (currentIndex < items.length - visibleItems) {
            goToSlide(currentIndex + 1);
        } else {
            goToSlide(0); // Loop back to start
        }
    }, 2000);
    
    // Pause autoplay on interaction
    shopContainer.addEventListener('mouseenter', () => clearInterval(autoplayInterval));
    shopContainer.addEventListener('touchstart', () => clearInterval(autoplayInterval), { passive: true });
    
    // Resume autoplay when interaction ends
    shopContainer.addEventListener('mouseleave', () => {
        clearInterval(autoplayInterval);
        autoplayInterval = setInterval(() => {
            const items = document.querySelectorAll('.shop-item');
            const visibleItems = getVisibleItems();
            
            if (currentIndex < items.length - visibleItems) {
                goToSlide(currentIndex + 1);
            } else {
                goToSlide(0);
            }
        }, 2000);
    });
    
    // Handle window resize
    let resizeTimer;
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(() => {
            updateCardWidths();
            goToSlide(currentIndex); // Readjust position after resize
        }, 250); // Debounce resize event
    });
    
    // Touch support for mobile swipe
    let touchStartX = 0;
    let touchEndX = 0;
    
    shopContainer.addEventListener('touchstart', (e) => {
        touchStartX = e.changedTouches[0].screenX;
    }, { passive: true });
    
    shopContainer.addEventListener('touchend', (e) => {
        touchEndX = e.changedTouches[0].screenX;
        handleSwipe();
    }, { passive: true });
    
    function handleSwipe() {
        const swipeThreshold = 50; // Minimum pixels to be considered a swipe
        
        if (touchStartX - touchEndX > swipeThreshold) {
            // Swipe left - go to next
            goToSlide(currentIndex + 1);
        } else if (touchEndX - touchStartX > swipeThreshold) {
            // Swipe right - go to previous
            goToSlide(currentIndex - 1);
        }
    }
    
    // Initialize
    updateCardWidths();
    goToSlide(0);
    updateButtonStates();
});