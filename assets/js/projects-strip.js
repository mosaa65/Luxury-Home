document.addEventListener("DOMContentLoaded", () => {
    // Select the newly renamed classes
    const cards = document.querySelectorAll(".strip-card");

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    // Add the new unique visible class
                    entry.target.classList.add("strip-visible");
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.15 }
    );

    cards.forEach((card, index) => {
        card.style.transitionDelay = `${index * 0.04}s`;
        observer.observe(card);
    });
});