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
        <style>
            .m-login.m-login--2 .m-login__wrapper .m-login__container .m-login__logo {
                text-align: center;
                margin: 0 auto 1rem auto;
            }

            .m-login.m-login--2 .m-login__wrapper .m-login__container .m-login__form .m-form__group .form-control {
                border-radius: 40px;
                border: none;
                padding: 1rem 1rem;
                margin-top: 1rem;
            }

            .m-login.m-login--2 .m-login__wrapper .m-login__container .m-login__form .m-login__form-action .m-login__btn {
                display: inline-block;
                text-align: center;
                padding: 1rem 2rem;
                margin-top: .8rem;
            }     
            
            @media (max-width: 768px){
                .m-login-right {
                    display: none !important;
                } 
                .m-login.m-login--1 .m-login__aside {
                    width: 100%;
                    padding: 0rem 3rem;
                }
                
                .m-login.m-login--1 .m-login__wrapper {
                    overflow: hidden;
                    padding: 35% 1rem 0rem 1rem;
                }
            }
        </style>
        <!--end::Base Styles -->
        <link rel="shortcut icon" href="<?= base_url('assets/img/favicon.png'); ?>" />
    </head>
    <!-- end::Head -->
    <!-- end::Body -->
    <body  class="m--skin- m-header--fixed m-header--fixed-mobile m-aside-left--enabled m-aside-left--skin-dark m-aside-left--offcanvas m-footer--push m-aside--offcanvas-default"  >
        <!-- begin:: Page -->
        <div class="m-grid m-grid--hor m-grid--root m-page">
            <div class="m-grid__item m-grid__item--fluid m-grid m-grid--ver-desktop m-grid--desktop m-grid--tablet-and-mobile m-grid--hor-tablet-and-mobile m-login m-login--1 m-login--signin" id="m_login">
                <div class="m-grid__item m-grid__item--order-tablet-and-mobile-2 m-login__aside">
                    <?php echo $template['body']; ?>
                </div>
                
                <div class="m-grid__item m-grid__item--fluid m-grid m-grid--center m-grid--hor m-grid__item--order-tablet-and-mobile-1	m-login__content m-login-right" 
                     style="background-image: url('<?= base_url('assets/img/gedung-rsigm.jpg');?>');background-position: 600px 1280px;">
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
        <script src="<?= base_url('assets/custom/js/login.js'); ?>" type="text/javascript"></script>
        <script type="text/javascript">
            $(document).ready(function () {
                if (localStorage.title !== "Dashboard") {
                    localStorage.url = base_url('main/dashboard/');
                    localStorage.title = "Dashboard";
                    localStorage.desc = "Dashboard";
                    location.replace(base_url('access/logout/'));
                }
            });
        </script>
        <!--end:: Custom JS -->
    </body>
    <!-- end::Body -->
</html>
