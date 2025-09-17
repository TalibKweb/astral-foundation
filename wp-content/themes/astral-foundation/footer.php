<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-qENqe8c6GmAsAq3bOvGr+DN8RekVh0p+EHeS16U14Mxjqg7Y+JQtrV5Xz6k2z6rI"
    crossorigin="anonymous"></script>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.0/dist/fancybox/fancybox.umd.js"></script>

<script>
    // let elem = document.querySelectorAll('.the_content_area img ');
    // elem.forEach((elem) => {
    //     elem.setAttribute('data-fancybox', '' )
    // })

    Fancybox.bind("[data-fancybox]", {
        // Optional settings
        Thumbs: false,
        Toolbar: {
            display: [
                "close"
            ]
        }
    });
</script>

<?php wp_footer(); ?>

</body>

</html>