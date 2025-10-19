(function( $ ) {
    'use strict';
    $( document ).ready( function() {
        let EonProductDetails = {
            init: function() {
                this.SwitchTabs();
                this.SubmitQuoteForm();
                this.inputFileDesign();
                this.handlePagination();
                this.handleSorting();
                this.handleQuantityButtons();
                this.handleAddToCart();
                this.handleFilterOptions();
                this.openCloseFilterOption();
                this.autoFilterOnCheckboxChange();
                this.proceedQuantity();
                this.loadMoreSubcategory();
            }, 

            loadMoreSubcategory: function () {
                $( document ).on( 'click', '#eon-load-more-subcategories', function () {
                    var button   = $( this );
                    var page     = parseInt( button.data( 'page' ) ) + 1;
                    var category = button.data( 'category' );

                    $.ajax({
                        url: EON_MEDICAL_PRODUCT_DETAILS.ajaxUrl,
                        type: 'POST',
                        data: {
                            action: 'eon_load_more_subcategories',
                            page: page,
                            category: category
                        },
                        beforeSend: function () {
                            button.html( 'Loading... <i class="fas fa-spinner fa-spin"></i>' );
                        },
                        success: function ( response ) {
                            if ( response.success && response.data.html ) {
                                $( '.eon-subcategories-wrap' ).append( response.data.html );
                                button.data( 'page', page );
                                button.html( 'Load More Categories <i class="fas fa-chevron-down"></i>' );
                                if ( ! response.data.has_more ) {
                                    button.remove();
                                }
                            } else {
                                button.remove();
                            }
                        }
                    });
                });
            },
            /**
             * Tab Switching Functionality
             */ 
            SwitchTabs: function() {
                let buttons = $( ".eon-medical-btn" );
                let orgInput = $( "input[name='medical_center']" );
                let userTypeInput = $( "#eon-medical-user-type" );

                let placeholders = {
                    practitioner: "Organizer Name",
                    hospital: "Hospital Name",
                    distributor: "Company Name",
                    other: "Organization Name"
                };

                buttons.on( "click", function() {
                    buttons.removeClass( "selected" );
                    $( this ).addClass( "selected" );

                    let userType = $( this ).data( "type" );
                    orgInput.attr( "placeholder", placeholders[userType] || "Organizer Name" );
                    userTypeInput.val( userType );
                });
            },

            /** 
             * Submit Quote Form
             */
            SubmitQuoteForm: function() {
        
                $( "#eon-medical-submit" ).on( "click", function(e) {
                    e.preventDefault();

                    let form = jQuery( "#eon-medical-form" );
                    let name = form.find( "input[name='name']" ).val().trim();
                    let email = form.find( "input[name='email']" ).val().trim();
                    let productID = jQuery( "#product-id" ).val();
                    let file = form.find( "input[name='file']" )[0].files.length;
                    let responseContainer = jQuery( "#eon-medical-response" );
                    let DataType = jQuery( "#eon-medical-user-type" ).val();
                    let quantity = $( '#quantity' ).val();

                    // Validate required fields
                    if ( name === "" || email === "" ) {
                        responseContainer.html( "All fields are required." ).css( "color", "red" );
                        return;
                    }

                    // Validate email format
                    let emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
                    if ( !email.match( emailPattern ) ) {
                        responseContainer.html( "Please enter a valid email address." ).css( "color", "red" );
                        return;
                    }

                    let formData = new FormData( form[0] );

                    // Add debugging to see all data being sent
                    for ( let pair of formData.entries() ) {
                        console.log( pair[0] + ': ' + pair[1] );
                    }

                    formData.append( "action", "submit_quote_form" );
                    formData.append( "security", EON_MEDICAL_PRODUCT_DETAILS.security );
                    formData.append( "product_id", productID );
                    formData.append( "data_type", DataType );
                    formData.append( "product_quantity", quantity );

                    jQuery.ajax({
                        url: EON_MEDICAL_PRODUCT_DETAILS.ajaxUrl,
                        type: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        beforeSend: function () {
                            responseContainer.html( "Submitting..." ).css( "color", "black" );
                        },
                        success: function ( response ) {
                            responseContainer.html( response.message ).css( "color", response.success ? "green" : "red" );

                            if ( response.success ) {
                                form[0].reset();
                            }
                        },
                        error: function () {
                            responseContainer.html( "There was an error, please try again." ).css( "color", "red" );
                        }
                    });
                });
            },

            /**
             * Handle File Upload Design
             */
            inputFileDesign: function() {
                $( "#file-upload" ).on( "change", function() {
                    let fileName = $( this ).val().split( "\\" ).pop();
                    if ( fileName ) {
                        $( "label[for='file-upload']" ).html( fileName + ' <span class="remove-file dashicons dashicons-no-alt"></span>' );
                    } else {
                        $( "label[for='file-upload']" ).html( 'Drag & drop files or <span>Browse</span>' );
                    }
                });
                
                $( document ).on( "click", ".remove-file", function() {
                    $( "#file-upload" ).val( "" );
                    $( "label[for='file-upload']" ).html( 'Drag & drop files or <span>Browse</span>' );
                });
            },

            handlePagination: function () {
                $( document ).on( 'click', '.eon-page-prev, .eon-page-next', function () {
                    const page    = $( this ).data( 'page' );
                    const orderby = $( '.eon-sort-dropdown' ).val();
                    const limit   = $( '.eon-items-per-page' ).val();
                    EonProductDetails.loadArticles( page, orderby, limit );
                } );

                $( document ).on( 'change', '.eon-items-per-page', function () {
                    const limit   = $( this ).val();
                    const orderby = $( '.eon-sort-dropdown' ).val();
                    EonProductDetails.loadArticles( 1, orderby, limit );
                } );
            },

            handleSorting: function () {
                $( document ).on( 'change', '.eon-sort-dropdown', function () {
                    const orderby = $( this ).val();
                    EonProductDetails.loadArticles( 1, orderby );
                } );
            },

            handleQuantityButtons: function () {
                $( document ).on( 'click', '.plus', function () {
                    const input = $( this ).siblings( 'input[type=number]' );
                    const max   = parseInt( input.attr( 'max' ) );
                    let val     = parseInt( input.val() );
                    if ( val < max ) input.val( val + 1 );
                } );

                $( document ).on( 'click', '.minus', function () {
                    const input = $( this ).siblings( 'input[type=number]' );
                    const min   = parseInt( input.attr( 'min' ) );
                    let val     = parseInt( input.val() );
                    if ( val > min ) input.val( val - 1 );
                } );
            },

            handleAddToCart: function () {
                $( document ).on( 'click', '.ajax-add-to-cart-button', function ( e ) {
                    e.preventDefault();

                    const $btn      = $( this );
                    const productId = $btn.data( 'product_id' );
                    const quantity  = $btn.siblings( '.quantity' ).find( 'input[name=quantity]' ).val() || 1;

                    $btn.prop( 'disabled', true ).text( 'Adding...' );

                    $.ajax( {
                        url: EON_MEDICAL_PRODUCT_DETAILS.ajaxUrl,
                        method: 'POST',
                        data: {
                            action: 'woocommerce_ajax_add_to_cart',
                            product_id: productId,
                            quantity: quantity
                        },
                        success: function ( response ) {
                            if ( response && response.fragments ) {
                                $( document.body ).trigger( 'added_to_cart', [ response.fragments, response.cart_hash, $btn ] );
                            }
                        },
                        complete: function () {
                            $btn.prop( 'disabled', false ).html( '<span class="dashicons dashicons-cart"></span> Add to cart' );
                        }
                    } );
                } );
            },

            loadArticles: function (page = 1, orderby = 'desc', limit = 10) {
                const termId = $('#eon-articles-wrap').data('category-id');
                const attributeFilters = EonProductDetails.getSelectedAttributeFilters();

                $.ajax({
                    url: EON_MEDICAL_PRODUCT_DETAILS.ajaxUrl,
                    method: 'POST',
                    data: {
                        action: 'eon_filter_products',
                        paged: page,
                        orderby: orderby,
                        limit: limit,
                        term_id: termId,
                        attributes: attributeFilters
                    },
                    beforeSend: function () {
                        $('#eon-articles-response').hide();
                        $('#eon-skeleton-loader').show();
                    },
                    success: function (response) {
                        $('#eon-articles-response').html(response);
                    },
                    complete: function () {
                        $('#eon-skeleton-loader').hide();
                        $('#eon-articles-response').show();
                    }
                });
            },

            handleFilterOptions: function () {

                const termId   = $( '#eon-articles-wrap' ).data( 'category-id' );
                const orderby  = $( '.eon-sort-dropdown' ).val() || 'desc';
                const limit    = $( '.eon-items-per-page' ).val() || 10;
                const page     = 1;

                // Collect filters
                let attributeFilters = {};
                $( '.eon-filter-sidebar input[type="checkbox"]:checked' ).each( function () {
                    const attr = $( this ).data( 'attribute' );
                    const val  = $( this ).val();

                    if ( ! attributeFilters[ attr ] ) {
                        attributeFilters[ attr ] = [];
                    }

                    attributeFilters[ attr ].push( val );
                } );

                // Show skeleton
                $( '#eon-articles-response' ).hide();
                $( '#eon-skeleton-loader' ).show();

                // Send AJAX
                $.ajax( {
                    url: EON_MEDICAL_PRODUCT_DETAILS.ajaxUrl,
                    method: 'POST',
                    data: {
                        action: 'eon_filter_products',
                        paged: page,
                        orderby: orderby,
                        limit: limit,
                        term_id: termId,
                        attributes: attributeFilters
                    },
                    success: function ( response ) {
                        $( '#eon-articles-response' ).html( response ).show();
                        $( '#eon-skeleton-loader' ).hide();
                    }
                } );
            },

            openCloseFilterOption: function () {

                // Open filter sidebar
                $(document).on('click', '.eon-filter-button', function () {
                    $('.eon-filter-sidebar-overlay').fadeIn();
                    $('#eon-filter-sidebar').addClass('active');
                });

                // Close filter sidebar via button or clicking outside (overlay)
                $(document).on('click', '#eon-filter-close, .eon-filter-sidebar-overlay', function () {
                    $('#eon-filter-sidebar').removeClass('active');
                    $('.eon-filter-sidebar-overlay').fadeOut();
                });

                // Toggle collapsible filter groups (accordion-style)
                $(document).on('click', '.eon-filter-title', function () {
                    const targetId = $(this).data('toggle');
                    const target = $('#' + targetId);

                    if (target.length) {
                        target.toggleClass('active');
                        $(this).find('.eon-toggle-icon').toggleClass('rotated');
                    }
                });

            },

            getSelectedAttributeFilters: function () {
                let attributeFilters = {};
                $('.eon-attribute-filter:checked').each(function () {
                    const attr = $(this).data('attribute');
                    const val  = $(this).val();

                    if (!attributeFilters[attr]) {
                        attributeFilters[attr] = [];
                    }
                    attributeFilters[attr].push(val);
                });
                return attributeFilters;
            },

            autoFilterOnCheckboxChange: function(){

                $( document ).on( 'change', '.eon-attribute-filter', function () {
                    EonProductDetails.handleFilterOptions();
                } );
            },

            proceedQuantity: function() {
                
                $( document ).on( 'click', '.view-product-button', function ( e ) {
                    e.preventDefault();
                    var $button    = $( this );
                    var $item      = $button.closest( '.eon-article-item' );
                    var productUrl = $button.data( 'product-url' );
                    var qty        = $item.find( 'input[name="quantity"]' ).val() || 1;

                    var connector = productUrl.includes( '?' ) ? '&' : '?';
                    var newUrl = productUrl + connector + 'qty=' + encodeURIComponent( qty );

                    window.location.href = newUrl;
                });
            }


        };

        EonProductDetails.init();
    });
})( jQuery );