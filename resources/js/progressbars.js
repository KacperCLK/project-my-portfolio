const progressbars = document.querySelectorAll('.progressbar');

function enableProgressbar(progressbar) {
    const targetProgress = parseInt(progressbar.getAttribute('aria-valuenow'), 10);
    let currentProgress = 0;

    progressbar.style.setProperty('--progress', currentProgress + "%");

    const interval = setInterval(() => {
        if (currentProgress < targetProgress) {
            currentProgress++;
            progressbar.style.setProperty('--progress', currentProgress + "%");
            progressbar.setAttribute('aria-valuenow', currentProgress);

            const progressbarAfter = progressbar.querySelector('::after')
            if (progressbarAfter) {
                progressbarAfter.textContent = `${currentProgress}%`;
            }
        } else {
            clearInterval(interval);
        }
    }, 20); // (20ms = 50fps)
}

window.addEventListener('load', () => {
    progressbars.forEach(progressbar => {
        enableProgressbar(progressbar);
    });
});