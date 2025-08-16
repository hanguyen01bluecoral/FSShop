const popup = {
    init() {
        this.create();
    },
    create() {
        const popupContent = document.querySelectorAll('[data-popup-content]');
        
        if (popupContent.length === 0) return;
        
        popupContent.forEach(element => {
            element.classList.add('w-transition');
        });

        document.body.addEventListener('click', function(event) {
            const target = event.target.closest('[data-popup-element]');
            if (target) {
                event.preventDefault();
                const name = target.dataset.name;
                const contentToShow = document.querySelector(`[data-popup-content][data-name="${name}"]`);
                if (contentToShow) {
                    contentToShow.classList.add('on');
                    target.classList.add('on');
                }
            }

            const closeTarget = event.target.closest('[data-popup-close]');
            if (closeTarget) {
                event.preventDefault();
                const name = closeTarget.dataset.name;
                
                const elementToHide = document.querySelector(`[data-popup-element][data-name="${name}"]`);
                if (elementToHide) {
                    elementToHide.classList.remove('on');
                }
                
                const contentToHide = document.querySelector(`[data-popup-content][data-name="${name}"]`);
                if (contentToHide) {
                    contentToHide.classList.remove('on');
                }
            }
        });
    }
};

document.addEventListener('DOMContentLoaded', function() {
    popup.init();
});