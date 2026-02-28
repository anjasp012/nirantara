   window.addEventListener('scroll', function() {
        const navbar = document.getElementById('mainNavbar');
        if (window.pageYOffset > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        var myCollapse = document.getElementById('navbarSupportedContent');
        var navbar = document.getElementById('mainNavbar');
        if (myCollapse && navbar) {
            myCollapse.addEventListener('show.bs.collapse', function() {
                document.body.style.overflow = 'hidden';
                navbar.classList.add('menu-open');
            });
            myCollapse.addEventListener('hidden.bs.collapse', function() {
                document.body.style.overflow = '';
                navbar.classList.remove('menu-open');
            });
        }
    });
