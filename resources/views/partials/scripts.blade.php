<script>

document.addEventListener('DOMContentLoaded', function () {

    const sidebar = document.getElementById('sidebar');

    const menuButton = document.getElementById('mobileMenuButton');

    if (!sidebar || !menuButton) {
        return;
    }

    function setSidebar(open) {

        sidebar.classList.toggle('open', open);

        menuButton.setAttribute(
            'aria-expanded',
            String(open)
        );

        menuButton.setAttribute(
            'aria-label',
            open ? 'Close navigation' : 'Open navigation'
        );
    }

    // Open or close mobile sidebar
    menuButton.addEventListener('click', function (event) {

        event.stopPropagation();

        setSidebar(
            !sidebar.classList.contains('open')
        );

    });

    // Close sidebar when clicking outside
    document.addEventListener('click', function (event) {

        if (window.innerWidth > 900) {
            return;
        }

        if (
            !sidebar.contains(event.target) &&
            !menuButton.contains(event.target)
        ) {
            setSidebar(false);
        }

    });

    // Close sidebar after selecting a navigation link
    sidebar.querySelectorAll('.nav-link')
        .forEach(function (link) {

            link.addEventListener('click', function () {

                if (window.innerWidth <= 900) {

                    setSidebar(false);

                }

            });

        });

    // Close sidebar using Escape key
    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {

            setSidebar(false);

        }

    });

    // Reset mobile navigation when resizing
    window.addEventListener('resize', function () {

        if (window.innerWidth > 900) {

            setSidebar(false);

        }

    });

});

</script>
