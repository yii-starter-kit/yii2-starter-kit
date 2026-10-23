$(function () {
    // AdminLTE 4 dropped the `.back-to-top` plugin, so the floating button is
    // revealed only once the page has been scrolled.
    var $backToTop = $('.js-back-to-top');

    if (!$backToTop.length) {
        return;
    }

    var toggleBackToTop = function () {
        $backToTop.toggleClass('d-none', window.scrollY < 200);
    };

    $(window).on('scroll', toggleBackToTop);
    toggleBackToTop();

    $backToTop.on('click', function (event) {
        event.preventDefault();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
});