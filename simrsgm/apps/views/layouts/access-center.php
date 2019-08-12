<!DOCTYPE html>
<html lang="en" >
    <!-- begin::Head -->
    <head>
        <meta charset="utf-8" />
        <title>
            <?php echo $template['title']; ?>
        </title>
        <meta name="description" content="Sistem Informasi Manajemen Rumah Sakit Gigi dan Mulut">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <!--begin::Web font -->
        <script src="https://ajax.googleapis.com/ajax/libs/webfont/1.6.16/webfont.js"></script>
        <script>
            WebFont.load({
                google: {"families": ["Poppins:300,400,500,600,700", "Roboto:300,400,500,600,700", "Source Sans Pro:300,400,500,600,700"]},
                active: function () {
                    sessionStorage.fonts = true;
                }
            });
        </script>
        <!--end::Web font -->
        <!--begin::Base Styles -->
        <link href="<?= base_url('assets/metronic/vendors/base/vendors.bundle.css'); ?>" rel="stylesheet" type="text/css" />
        <link href="<?= base_url('assets/metronic/demo/default/base/style.bundle.css'); ?>" rel="stylesheet" type="text/css" />
        <!--end::Base Styles -->
        <link rel="shortcut icon" href="<?= base_url('assets/img/favicon.png'); ?>" />
    </head>
    <!-- end::Head -->
    <!-- end::Body -->
    <body  class="m--skin- m-header--fixed m-header--fixed-mobile m-aside-left--enabled m-aside-left--skin-dark m-aside-left--offcanvas m-footer--push m-aside--offcanvas-default"  >
        <!-- begin:: Page -->
        <div class="m-grid m-grid--hor m-grid--root m-page">
            <div class="m-grid__item m-grid__item--fluid m-grid m-grid--hor m-login m-login--signin m-login--2 m-login-2--skin-2" id="m_login" style="background-image: url('<?= base_url('assets/metronic/app/media/img//bg/bg-3.jpg'); ?>');">
                <div class="m-grid__item m-grid__item--fluid m-login__wrapper">
                    <?php echo $template['body']; ?>
                </div>
            </div>
        </div>
        <!-- end:: Page -->
        <!--begin::Base Scripts -->
        <script src="<?= base_url('assets/metronic/vendors/base/vendors.bundle.js'); ?>" type="text/javascript"></script>
        <script src="<?= base_url('assets/metronic/demo/default/base/scripts.bundle.js'); ?>" type="text/javascript"></script>
        <!--end::Base Scripts -->   
        <!--begin::Page Snippets -->
        <script src="<?= base_url('assets/metronic/snippets/custom/pages/user/login.js'); ?>" type="text/javascript"></script>
        <!--end::Page Snippets -->
        
        <!--begin:: Custom JS -->
        <script src="<?= base_url('assets/plugins/numeral/numeral.min.js'); ?>" type="text/javascript"></script>
        <script src="<?= base_url('assets/custom/js/my.js'); ?>" type="text/javascript"></script>
        <script src="<?= base_url('assets/custom/js/login.js?v=011'); ?>" type="text/javascript"></script>
        <!--end:: Custom JS -->
    </body>
    <!-- end::Body -->
</html>
