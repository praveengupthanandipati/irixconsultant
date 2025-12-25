
$(document).ready(function() {
    // Add active class to current nav link
    var path = window.location.pathname;
    var page = path.split("/").pop();
    if (page === "") page = "index.html";

    $('.navbar-nav .nav-link').each(function() {
        var href = $(this).attr('href');
        if (href === page) {
            $(this).addClass('active');
        }
    });

    // Initialize Tooltips if any
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl)
    });
});
