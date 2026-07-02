// hasantrip.js
$(document).ready(function() {
    // Custom JS for HasanTrip
    
    // Smooth scrolling for anchor links if any
    $('a[href^="#"]').on('click', function(event) {
        var target = $(this.getAttribute('href'));
        if( target.length ) {
            event.preventDefault();
            $('html, body').stop().animate({
                scrollTop: target.offset().top - 80
            }, 1000);
        }
    });

});
