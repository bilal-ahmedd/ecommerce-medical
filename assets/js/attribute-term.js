( function ( $ ) {
    'use strict';

    $( document ).ready( function () {

        let AttributeTerm = {
            init: function () {
                this.handleTermCustomization();
            },

            handleTermCustomization: function () {
                const mediaUploader = wp.media({
                    title: 'Select Image',
                    button: { text: 'Use this image' },
                    multiple: false
                });

                $( document ).on( 'click', '.eon-upload-discipline-image-button', function ( e ) {
                    e.preventDefault();

                    mediaUploader.on( 'select', function () {
                        const attachment = mediaUploader.state().get( 'selection' ).first().toJSON();
                        $( '#eon_discipline_image_id' ).val( attachment.id );
                        $( '#eon_discipline_image_wrapper' ).html(
                            '<img src="' + attachment.sizes.thumbnail.url + '" style="max-width: 100px;" />'
                        );
                    } );

                    mediaUploader.open();
                } );

                $( document ).on( 'click', '.eon-remove-discipline-image-button', function () {
                    $( '#eon_discipline_image_id' ).val( '' );
                    $( '#eon_discipline_image_wrapper' ).html( '' );
                } );
            }
        };

        AttributeTerm.init();

    } );
} )( jQuery );
