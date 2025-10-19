(function( $ ) {
    'use strict';

    $( document ).ready( function() {

        let AdminSliderSetting = {
            init: function() {
                this.handleAddSlide();
                this.handleRemoveSlide();
            },

            handleAddSlide: function() {
                $( '#eon-add-slide' ).on( 'click', function () {
                    const wrapper = $( '#eon-slider-wrapper' );
                    const index = wrapper.find( '.eon-slide-group' ).length;

                    const html = `
                        <div class="eon-slide-group">
                            <h3>Slide ${index + 1}</h3>

                            <label>Slide Title</label>
                            <input type="text" name="slides[${index}][title]" placeholder="Title" class="regular-text" />

                            <label>Tagline Button Text</label>
                            <input type="text" name="slides[${index}][button]" placeholder="Button Text" class="regular-text" />

                            <label>Paragraph Text</label>
                            <textarea name="slides[${index}][description]" rows="3" placeholder="Paragraph Text" class="large-text"></textarea>

                            <label>Anchor Button Title</label>
                            <input type="text" name="slides[${index}][anchor_text]" placeholder="Anchor Button Text" class="regular-text" />

                            <label>Anchor Button URL</label>
                            <input type="text" name="slides[${index}][link]" placeholder="Button Link URL" class="regular-text" />

                            <label>Slide Image URL</label>
                            <input type="text" name="slides[${index}][image]" placeholder="Image URL" class="regular-text" />

                            <label><input type="checkbox" name="slides[${index}][overlay]" value="1" /> Show Triangle Overlay</label>

                            <button type="button" class="button eon-remove-slide">Remove Slide</button>
                            <hr>
                        </div>
                    `;

                    wrapper.append( html );
                });
            },

            handleRemoveSlide: function() {
                $( document ).on( 'click', '.eon-remove-slide', function () {
                    if ( confirm( 'Are you sure you want to remove this slide?' ) ) {
                        $( this ).closest( '.eon-slide-group' ).remove();
                    }
                });
            }
        };

        AdminSliderSetting.init();

    });

})( jQuery );
