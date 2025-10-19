(function( $ ) { 'use strict';
    $( document ).ready( function() {
        let Eon_Header = {
            isPopupOpen: false,
            init: function() {
                this.headerSearchIcon();
                this.setupDropdownAnimation();
                this.setupNestedMenuToggle();
                this.ClickAnchorList();
                this.ResponsiveConditions();
                this.paginationButtons();
                this.searchOnentirePage();
            }, 

            headerSearchIcon: function() {

                $( document ).on( "click", ".mobile-search-button", function( e ) {
                    $( "#eon-search-modal" ).show().change();
                } );
                
                $( document ).on( "click", "#eon-search-close-btn", function( e ) {
                    $( "#eon-search-modal" ).hide().change();
                } );
            },

            setupDropdownAnimation: function() {
                $('.eon-list-item').hover(
                    function () {
                        // Slide down the submenu
                        $(this).find('.eon-header-sub-menu-wrapper').stop(true, true).slideDown(200);

                        $(this).children('.eon-arrow-main-menu')
                            .removeClass('dashicons-arrow-down')
                            .addClass('dashicons-arrow-up');
                    },
                    function () {
                        // Slide up the submenu
                        $(this).find('.eon-header-sub-menu-wrapper').stop(true, true).slideUp(200);

                        $(this).children('.eon-arrow-main-menu')
                            .removeClass('dashicons-arrow-up')
                            .addClass('dashicons-arrow-down');
                    }
                );
            },

            setupNestedMenuToggle: function() {
                $('.eon-sub-list-item').on('mouseenter', function() {
                    const $currentMenu = $(this).find('.eon-sub-nest-menu');

                    $('.eon-sub-list-item').not(this).removeClass('active');
                    $('.eon-sub-nest-menu').not($currentMenu).slideUp(200);

                    if (!$(this).hasClass('active')) {
                        $(this).addClass('active');
                        $currentMenu.slideDown(200);
                    }
                });
            },

            /**
             * When the user clicks on a list item, it triggers the link inside it.
             */
            ClickAnchorList: function() {
                $(document).on('click', '.eon-sub-list-item', function(e) {
                    e.preventDefault();
                    const anchor = $(this).find('.eon-sub-menu-list');
                    if (anchor.length > 0) {
                        const href = anchor.attr('href');
                        if (href) {
                            window.location.href = href;
                        }
                    }
                });
            },

            /**
             * responsive header 
             */ 
            ResponsiveConditions: function() {

                $(".eon-menu-toggle").click(function() {
                    $(".mobile-menu").slideToggle();
                    // Toggle menu icon
                    let icon = $(this).find("span");
                    if (icon.hasClass("dashicons-menu")) {
                        icon.removeClass("dashicons-menu").addClass("dashicons-no-alt");
                    } else {
                        icon.removeClass("dashicons-no-alt").addClass("dashicons-menu");
                    }
                });

                // Toggle submenus
                $(".eon-arrow-mobile-menu").click(function() {
                    $(this).siblings(".eon-mobile-main-list-wrapper").slideToggle();
                    $(this).toggleClass("open");

                    // Change icon class
                    if ($(this).hasClass("open")) {
                        $(this).removeClass("dashicons-arrow-down").addClass("dashicons-arrow-up");
                    } else {
                        $(this).removeClass("dashicons-arrow-up").addClass("dashicons-arrow-down");
                    }
                });

                $(".eon-arrow-mobile-sub-menu").click(function() {
                    let parent = $(this).parent('.eon-mobile-sub-list-item');
                    parent.find('.eon-mobile-sub-nest-menu').slideToggle();
                    $(this).toggleClass("active");

                    // Change icon class
                    if ($(this).hasClass("active")) {
                        $(this).removeClass("dashicons-arrow-down").addClass("dashicons-arrow-up");
                    } else {
                        $(this).removeClass("dashicons-arrow-up").addClass("dashicons-arrow-down");
                    }
                });

                // Function to check window size and reset navigation
                function checkWindowSize() {
                    if ($(window).width() > 1024) {
                        $(".eon-navigation.mobile-menu").hide();

                        // Reset the menu icon to dashicons-menu
                        let icon = $(".eon-menu-toggle").find("span");
                        if (icon.hasClass("dashicons-no-alt")) {
                            icon.removeClass("dashicons-no-alt").addClass("dashicons-menu");
                        }
                    }
                }

                // Run check on page load
                checkWindowSize();

                // Run check on window resize
                $(window).resize(function() {
                    checkWindowSize();
                });

            },

            /**
             * Pagination
             */
            paginationButtons: function() {

                $( document ).on( "click", ".eon-pagination-btn", function() {

                    $( '.eon-product-pagination' ).find( '.fa-spinner' ).show().change();
                    let page = $(this).data("page");
                    
                    if ( !page || page < 1 ) return;
                    
                    Eon_Header.pagination( page );
                });
            },
            /** 
             *  Loader animation
             */ 
            showSkeletonLoader: function( count = 3 ) {
                const $grid = $( ".eon-product-grid-child" );
                const $list = $( ".eon-product-list-child" );
                $grid.empty();
                $list.empty();

                for ( let i = 0; i < count; i++ ) {
                    const skeleton = `
                        <div class="eon-skeleton-card">
                            <div class="eon-skeleton-image"></div>
                            <div class="eon-skeleton-text" style="width: 80%;"></div>
                            <div class="eon-skeleton-text" style="width: 60%;"></div>
                            <div class="eon-skeleton-buttons">
                                <div class="eon-skeleton-button"></div>
                                <div class="eon-skeleton-button"></div>
                            </div>
                        </div>
                    `;
                    $grid.append( skeleton );
                }
            },
            pagination: function( page ) {

                page = Math.max( page, 1 );
                let searchValue = $( "#eon_header_search" ).val().trim();
                let currentCategory = $( ".eon-product-name-count" ).text().trim();
            
                let requestData = {
                    action: "eon_pagination_products",
                    nonce: EON_MEDICAL.header_pagination_nonce,
                    current_page: page,
                    search_value: searchValue,
                    current_category: currentCategory,
                };
                
                Eon_Header.showSkeletonLoader()
                $.ajax({
                    url: EON_MEDICAL.ajaxUrl,
                    method: "POST",
                    data: requestData,
                    success: function( response ) {
                        $( ".eon-product-pagination" ).find( ".fa-spinner" ).hide().change();
            
                        if ( response.success && response.data.records.length > 0 ) {
                            $( ".eon-product-grid-child" ).empty();
                            $( ".eon-product-list-child" ).empty();
            
                            $.each(response.data.records, function( index, record ) {
                                let productCardGrid = `
                                    <div class="eon-product-card">
                                        <button class="eon-image eon-image-view" data-image="${record.image_url}">
                                            <i class="fa-regular fa-eye"></i>
                                        </button>
                                        ${record.image}
                                        <div class="eon-product-title">
                                            <h3><a href="${record.url}">${record.title}</a></h3>
                                        </div>
                                        <div class="eon-product-button">
                                            <button class="eon-quick-view" 
                                                data-title="${record.title}" 
                                                data-description="${record.description}" 
                                                data-image="${record.image_url}">
                                                Quick View
                                            </button>
                                            <button><a href="${record.url}">View Details</a></button>
                                        </div>
                                    </div>
                                `;
                                $( ".eon-product-grid-child" ).append( productCardGrid );

                                let productCardList = `
                                        <div class="eon-product-list-card">
                                            <button class="eon-image eon-list-image-view" data-image="${record.image_url}">
                                                <i class="fa-regular fa-eye"></i>
                                            </button>
                                            ${record.image}
                                            <div class="eon-product-list-content">
                                                <div class="eon-product-list-title">
                                                    <h3><a href="${record.url}">${record.title}</a></h3>
                                                    <p class="eon-product-list-description">${record.description}</p>
                                                </div>
                                                <div class="eon-product-list-button">
                                                    <button class="eon-quick-view" 
                                                    data-title="${record.title}" 
                                                    data-description="${record.description}" 
                                                    data-image="${record.image_url}">Quick View</button>
                                                    <button><a href="${record.url}">View Details</a></button>
                                                </div>
                                            </div>
                                        </div>
                                    `;
                                $( ".eon-product-list-child" ).append( productCardList );
                            } );
            
                            let currentPage = response.data.current_page;
                            let totalPages = response.data.total_pages;
            
                            $( ".eon-product-pagination #prev" ).attr( "data-page", currentPage - 1 ).prop( "disabled", currentPage === 1 ).change();
                            
                            $( ".eon-product-pagination #next" ).attr("data-page", currentPage + 1 ).prop( "disabled", currentPage === totalPages ).change();
            
                            $( ".eon-product-pagination button" ).removeClass( "active" );
                            $( ".eon-product-pagination button[data-page='" + currentPage + "']" ).addClass( "active" );
            
                        } else {
                            $( ".eon-product-grid-child" ).html( "<p>No products found.</p>" );
                            $( ".eon-product-list-child" ).html( "<p>No products found.</p>" );
                        }
                    },
                    error: function() {
                        $(".eon-product-pagination").find(".fa-spinner").hide().change();
                        console.error("AJAX request failed.");
                    }
                });
            },
            
            searchOnentirePage: function() {
                let ajaxUrl = EON_MEDICAL.ajaxUrl;

                $(document).on('keyup', '#eon_header_search', function(e) {
                    let query = $(this).val().trim();

                    // Trigger search only on Space or Enter
                    if (e.key === ' ' || e.key === 'Enter') {
                        if (query.length < 2) {
                            $('.eon-medical-search-results').html('').hide();
                            return;
                        }

                        $('.fa-spinner').show();

                        $.ajax({
                            url: ajaxUrl,
                            method: 'POST',
                            data: {
                                action: 'eon_medical_search_system',
                                search: query
                            },
                            success: function(response) {
                                $('.eon-medical-search-results').html(response).show();
                                $('.fa-spinner').hide();
                            }
                        });
                    }
                });

                // Hide dropdown and clear input when clicking outside
                $(document).on('click', function(e) {
                    if (!$(e.target).closest('#eon_header_search, .eon-medical-search-results').length) {
                        $('#eon_header_search').val('');
                        $('.eon-medical-search-results').html('').hide();
                    }
                });
            }
        };

        Eon_Header.init();
    });
})( jQuery );