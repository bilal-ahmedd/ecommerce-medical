(function( $ ) {
    'use strict';
    $( document ).ready( function() {
        let Eon_slider = {
            isPopupOpen: false,
            eon_currentIndex: 0,
            interval: null,

            init: function() {
                this.Slider();
                this.startAutoSlide();
            }, 

            /**
             * Slider animation
             */ 
            Slider: function() {
                const slider = document.querySelector('.eon-medical-slider');
                const bullets = document.querySelectorAll('.eon-bullet');
                let self = this;

                const eon_moveSlide = (index) => {
                    if (slider) {
                        slider.style.transform = `translateX(${-index * 100}%)`;
                        self.eon_currentIndex = index;
                        self.eon_updateBullets();
                    }
                };

                this.eon_updateBullets = () => {
                    bullets.forEach((bullet, index) => {
                        bullet.classList.toggle('active', index === self.eon_currentIndex);
                    });
                };

                bullets.forEach((bullet, index) => {
                    bullet.addEventListener('click', () => {
                        self.stopAutoSlide();
                        eon_moveSlide(index);
                        self.startAutoSlide();
                    });
                });

                this.eon_updateBullets();
            },

            /**
             * Start auto sliding
             */
            startAutoSlide: function() {
                let self = this;
                this.interval = setInterval(() => {
                    self.eon_currentIndex = (self.eon_currentIndex + 1) % $('.eon-bullet').length;
                    self.eon_moveSlide(self.eon_currentIndex);
                }, 4000); // Change slide every 3 seconds
            },

            /**
             * Stop auto sliding
             */
            stopAutoSlide: function() {
                clearInterval(this.interval);
            },

            /**
             * Move slide
             */
            eon_moveSlide: function(index) {
                const slider = document.querySelector('.eon-medical-slider');
                if (slider) {
                    slider.style.transform = `translateX(${-index * 100}%)`;
                    this.eon_currentIndex = index;
                    this.eon_updateBullets();
                }
            }
        };

        Eon_slider.init();
    });
})( jQuery );
