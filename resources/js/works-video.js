document.addEventListener('DOMContentLoaded', function() {
    const showVideoButtons = document.querySelectorAll('.show-video-btn');
    const closeVideobuttons = document.querySelectorAll('.video-overlay__close-video-btn');

    showVideoButtons.forEach(button => {
        button.addEventListener('click', function() {
            const workCard = button.closest('.work-card');
            const videoOverlay = workCard.querySelector('.video-overlay');
            
            videoOverlay.style.display = 'flex'; 
            
            setTimeout(() => {
                videoOverlay.style.opacity = '1';
            }, 1);

        });
    });

    closeVideobuttons.forEach(closeBtn => {
        closeBtn.addEventListener('click', function() {
            const workCard = closeBtn.closest('.work-card');
            const videoOverlay = workCard.querySelector('.video-overlay');
            
            videoOverlay.style.opacity = '0';
            
            setTimeout(() => {
                videoOverlay.style.display = 'none'; 
            }, 500);
            
        });
    });


    // // Funkcja do zamykania nakładki z wideo
    // closeVideoBtn.addEventListener('click', function() {
    //     videoOverlay.style.display = 'none'; // Ukrywamy nakładkę
    //     videoPlayer.src = ''; // Resetujemy źródło wideo
    // });

    // // Ukryj nakładkę po kliknięciu poza nią (opcjonalnie)
    // videoOverlay.addEventListener('click', function(event) {
    //     if (event.target === videoOverlay) {
    //         videoOverlay.style.display = 'none';
    //         videoPlayer.src = ''; // Resetujemy źródło wideo
    //     }
    // });
});
