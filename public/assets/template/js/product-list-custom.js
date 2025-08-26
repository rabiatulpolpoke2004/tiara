"use strict";
(function($) {
    "use strict";
$('#basic-1').DataTable({
    "lengthMenu": [
        [-1, 5, 10, 25, 50],
        ["All", 5, 10, 25, 50]
    ]
});
})(jQuery);