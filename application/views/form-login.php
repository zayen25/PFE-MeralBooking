<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
<!DOCTYPE html>
<html lang="en" class="bg-gray-100">

<!-- Mirrored from demo.foxthemes.net/socialitev2.2/form-login.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 18 Apr 2022 13:29:43 GMT -->

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Favicon -->
    <link href="<?= base_url("/assets/images/favicon.png"); ?>" rel="icon" type="image/png">

    <!-- Basic Page Needs
        ================================================== -->
    <title>Socialite Template</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Socialite is - Professional A unique and beautiful collection of UI elements">

    <!-- icons
    ================================================== -->
    <link rel="stylesheet" href="<?= base_url("/assets/css/icons.css"); ?>">

    <!-- CSS 
    ================================================== -->
    <link rel="stylesheet" href="<?= base_url("/assets/css/uikit.css"); ?>">
    <link rel="stylesheet" href="<?= base_url("/assets/css/style.css"); ?>">
    <link href="<?= base_url("assets/unpkg.com/tailwindcss%402.2.19/dist/tailwind.min.css"); ?>" rel="stylesheet">

    <style>
        input,
        .bootstrap-select.btn-group button {
            background-color: #f3f4f6 !important;
            height: 44px !important;
            box-shadow: none !important;
        }
    </style>
</head>

<body>

    <body class="bg-gray-100">


        <div id="wrapper" class="flex flex-col justify-between h-screen">

            <!-- header-->
            <div class="bg-white py-4 shadow dark:bg-gray-800">
                <div class="max-w-6xl mx-auto">
                    <div class="flex items-center lg:justify-between justify-around">

                        <a href="trending.html">
                            <img src="<?= base_url("/assets/images/meral.jpg"); ?>" alt="" class="w-32">
                        </a>
                    </div>
                </div>
            </div>

            <!-- Content-->
            <div>
                <div class="lg:p-12 max-w-xl lg:my-0 my-12 mx-auto p-6 space-y-">
                    <?php if ($this->session->flashdata('status')) : ?>
                        <div class="alert alert-danger">
                            <?= $this->session->flashdata('status'); ?>
                        </div>
                    <?php endif; ?><br/>

                    <form action="<?php echo base_url('/LoginController/login') ?>" method="POST" class="lg:p-10 p-6 space-y-3 relative bg-white shadow-xl rounded-md">
                        <h1 class="lg:text-2xl text-xl font-semibold mb-6"> Login </h1>

                        <div>
                            <label class="mb-0"> MR </label>
                            <input type="text" name="MR" placeholder="Entrez votre numero meral" class="bg-gray-100 h-12 mt-2 px-3 rounded-md w-full">
                            <small><?php echo form_error('MR'); ?></small>
                        </div>


                        <div>
                            <label class="mb-0"> Password </label>
                            <input type="password" name="password" placeholder="******" class="bg-gray-100 h-12 mt-2 px-3 rounded-md w-full">
                            <small><?php echo form_error('password'); ?></small>
                        </div>




                        <div>
                            <button type="submit" class="bg-blue-600 font-semibold p-2 mt-5 rounded-md text-center text-white w-full">
                                Get Started</button>
                        </div>
                    </form>

                </div>
            </div>

            <!-- Footer -->

            <div class="lg:mb-5 py-3 uk-link-reset">
                <div class="flex flex-col items-center justify-between lg:flex-row max-w-6xl mx-auto lg:space-y-0 space-y-3">
                    <div class="flex space-x-2 text-gray-700 uppercase">
                        <a href="#"> About</a>
                        <a href="#"> Help</a>
                        <a href="#"> Terms</a>
                        <a href="#"> Privacy</a>
                    </div>
                    <p class="capitalize"> © copyright 2020 by "as you serve"</p>
                </div>
            </div>

        </div>



        <!-- For Night mode -->
        <script>
            (function(window, document, undefined) {
                'use strict';
                if (!('localStorage' in window)) return;
                var nightMode = localStorage.getItem('gmtNightMode');
                if (nightMode) {
                    document.documentElement.className += ' night-mode';
                }
            })(window, document);

            (function(window, document, undefined) {

                'use strict';

                // Feature test
                if (!('localStorage' in window)) return;

                // Get our newly insert toggle
                var nightMode = document.querySelector('#night-mode');
                if (!nightMode) return;

                // When clicked, toggle night mode on or off
                nightMode.addEventListener('click', function(event) {
                    event.preventDefault();
                    document.documentElement.classList.toggle('dark');
                    if (document.documentElement.classList.contains('dark')) {
                        localStorage.setItem('gmtNightMode', true);
                        return;
                    }
                    localStorage.removeItem('gmtNightMode');
                }, false);

            })(window, document);
        </script>

        <!-- Javascript
    ================================================== -->
        <script src="<?= base_url("/assets/js/jquery-3.6.0.min.js"); ?>" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
        <script src="<?= base_url("/assets/js/tippy.all.min.js"); ?>"></script>
        <script src="<?= base_url("/assets/js/uikit.js"); ?>"></script>
        <script src="<?= base_url("/assets/js/simplebar.js"); ?>"></script>
        <script src="<?= base_url("/assets/js/custom.js"); ?>"></script>
        <script src="<?= base_url("/assets/js/bootstrap-select.min.js"); ?>"></script>
        <script src="<?= base_url("/assets/unpkg.com/ionicons%405.2.3/dist/ionicons.js"); ?>"></script>

    </body>

    <!-- Mirrored from demo.foxthemes.net/socialitev2.2/form-login.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 18 Apr 2022 13:29:46 GMT -->

</html>