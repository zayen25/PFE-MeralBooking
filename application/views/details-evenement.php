<div class="profile">

<?php if ($this->session->flashdata("Enregistrer_event") != false) : ?>

<div class="card bg-success text-white shadow">
    <div class="card-body" style="background-color: #1cc88a;">
        <div style=" color: noir;"><?= $this->session->flashdata("Enregistrer_event"); ?></div>
    </div>
</div>


<?php endif ?><br/>

    <div class="profiles_banner">

        <img src="<?= base_url("/assets/images/events/" . $events["photo"]); ?>" alt="">

    </div>

    <div class="profiles_content">

        <div class="profile_info">
            <h1><?= $events["title"]; ?></h1>
            <div class="flex space-x-2 items-center md:pt-3 text-base -mt-2 md:justify-start justify-center">
                <div><?= $events["lieu"]; ?></div>
            </div>
        </div>
    </div>

    <div class="flex items-center space-x-4 lg:absolute bottom-0 right-0 p-3 z-10 justify-center">
        <a href="<?= base_url("EventController/Enregistrerdansevent/" . $events["slug"]); ?>" class="flex items-center justify-center h-9 px-5 rounded-md bg-blue-600 text-white font-semibold space-x-1.5">
            <span> Enregistrer </span>
        </a>
    </div>
    <nav class="responsive-nav border-t -mb-0.5 lg:pl-2">
        <ul>
            <li class="active"><a href="#0"> Home</a></li>
        </ul>
    </nav>


</div>


<div class="md:flex  md:space-x-8 lg:mx-14">
    <div class="space-y-5 flex-shrink-0 md:w-7/12">


        <div class="card p-5">

            <h1 class="block text-lg font-bold"> Details </h1>

            <div class="space-y-4 mt-3">

                <div class="flex items-center space-x-3">
                    <ion-icon name="alert-circle" class="bg-gray-100 p-1.5 rounded-full text-xl"></ion-icon>
                    <div class="flex-1">
                        <div><?= $events["description"]; ?></div>
                    </div>
                </div>
                <div class="flex items-center space-x-3">

                    <ion-icon name="people" class="bg-gray-100 p-1.5 rounded-full text-xl"></ion-icon>

                    <div class="flex-1">

                        <div class="font-semibold"><?= $events["lieu"]; ?></div>

                    </div>

                </div>
                <div class="flex items-center space-x-3">
                    <ion-icon name="people" class="bg-gray-100 p-1.5 rounded-full text-xl"></ion-icon>
                    <div class="flex-1">
                        <div class="font-semibold"><?= $events["initprice"]; ?></div>
                        <div><?= $events["initstart"]; ?> ---> <?= $events["initend"]; ?></div>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <ion-icon name="people" class="bg-gray-100 p-1.5 rounded-full text-xl"></ion-icon>
                    <div class="flex-1">
                        <div class="font-semibold"><?= $events["lateprice"]; ?></div>
                        <div><?= $events["latestart"]; ?> ---> <?= $events["lateend"]; ?></div>
                    </div>
                </div>


            </div>



        </div>
        <div class="card lg:mx-0 p-4" uk-toggle="target: #create-post-modal">
            <div class="flex space-x-3">
                <img src="<?= base_url("/assets/images/avatars/avatar-2.jpg"); ?>" class="w-10 h-10 rounded-full">
                <input placeholder="What's Your Mind ? Hamse!" class="bg-gray-100 hover:bg-gray-200 flex-1 h-10 px-6 rounded-full">
            </div>
            <div class="grid grid-flow-col pt-3 -mx-1 -mb-1 font-semibold text-sm">
                <div class="hover:bg-gray-100 flex items-center p-1.5 rounded-md cursor-pointer">
                    <svg class="bg-blue-100 h-9 mr-2 p-1.5 rounded-full text-blue-600 w-9 -my-0.5 hidden lg:block" data-tippy-placement="top" title="Tooltip" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    Photo/Video
                </div>
                <div class="hover:bg-gray-100 flex items-center p-1.5 rounded-md cursor-pointer">
                    <svg class="bg-green-100 h-9 mr-2 p-1.5 rounded-full text-green-600 w-9 -my-0.5 hidden lg:block" uk-tooltip="title: Messages ; pos: bottom ;offset:7" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" title="" aria-expanded="false">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                    </svg>
                    Tag Friend
                </div>
                <div class="hover:bg-gray-100 flex items-center p-1.5 rounded-md cursor-pointer">
                    <svg class="bg-red-100 h-9 mr-2 p-1.5 rounded-full text-red-600 w-9 -my-0.5 hidden lg:block" uk-tooltip="title: Messages ; pos: bottom ;offset:7" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" title="" aria-expanded="false">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                    </svg>
                    Fealing /Activity
                </div>
            </div>
        </div>
        <?php foreach ($all_albums as $album) {  ?>
            <div class="card lg:mx-0 uk-animation-slide-bottom-small">

                <!-- post header-->
                <div class="flex justify-between items-center lg:p-4 p-2.5">
                    <div class="flex flex-1 items-center space-x-4">
                        <a href="#">
                            <img src="<?= base_url("/assets/images/avatars/avatar-2.jpg"); ?>" class="bg-gray-200 border border-white rounded-full w-10 h-10">
                        </a>
                        <div class="flex-1 font-semibold capitalize">
                            <a href="#" class="text-black dark:text-gray-100"> Johnson smith </a>
                            <div class="text-gray-700 flex items-center space-x-2"> 5 <span> hrs </span>
                                <ion-icon name="people"></ion-icon>
                            </div>
                        </div>
                    </div>
                    <div>
                        <a href="#"> <i class="icon-feather-more-horizontal text-2xl hover:bg-gray-200 rounded-full p-2 transition -mr-1 dark:hover:bg-gray-700"></i> </a>
                        <div class="bg-white w-56 shadow-md mx-auto p-2 mt-12 rounded-md text-gray-500 hidden text-base border border-gray-100 dark:bg-gray-900 dark:text-gray-100 dark:border-gray-700" uk-drop="mode: click;pos: bottom-right;animation: uk-animation-slide-bottom-small">

                            <ul class="space-y-1">
                                <li>
                                    <a href="#" class="flex items-center px-3 py-2 hover:bg-gray-200 hover:text-gray-800 rounded-md dark:hover:bg-gray-800">
                                        <i class="uil-share-alt mr-1"></i> Share
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="flex items-center px-3 py-2 hover:bg-gray-200 hover:text-gray-800 rounded-md dark:hover:bg-gray-800">
                                        <i class="uil-edit-alt mr-1"></i> Edit Post
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="flex items-center px-3 py-2 hover:bg-gray-200 hover:text-gray-800 rounded-md dark:hover:bg-gray-800">
                                        <i class="uil-comment-slash mr-1"></i> Disable comments
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="flex items-center px-3 py-2 hover:bg-gray-200 hover:text-gray-800 rounded-md dark:hover:bg-gray-800">
                                        <i class="uil-favorite mr-1"></i> Add favorites
                                    </a>
                                </li>
                                <li>
                                    <hr class="-mx-2 my-2 dark:border-gray-800">
                                </li>
                                <li>
                                    <a href="#" class="flex items-center px-3 py-2 text-red-500 hover:bg-red-100 hover:text-red-500 rounded-md dark:hover:bg-red-600">
                                        <i class="uil-trash-alt mr-1"></i> Delete
                                    </a>
                                </li>
                            </ul>

                        </div>
                    </div>
                </div>


                <div uk-lightbox>
                    <div class="grid grid-cols-2 gap-2 px-5">
                        <?php foreach ($album["childs"] as $photo) {  ?>
                            <a href="<?= base_url("/assets/images/album/" . $photo["name"]); ?>">
                                <img src="<?= base_url("/assets/images/album/" . $photo["name"]); ?>" alt="" class="rounded-md w-full h-full">
                            </a>
                        <?php } ?>

                    </div>
                </div>

            </div>
        <?php } ?>
        <?php foreach ($all_Video as $video) {  ?>
            <div class="card lg:mx-0 uk-animation-slide-bottom-small">

                <!-- post header-->
                <div class="flex justify-between items-center lg:p-4 p-2.5">
                    <div class="flex flex-1 items-center space-x-4">
                        <a href="#">
                            <img src="<?= base_url("/assets/images/avatars/avatar-2.jpg"); ?>" class="bg-gray-200 border border-white rounded-full w-10 h-10">
                        </a>
                        <div class="flex-1 font-semibold capitalize">
                            <a href="#" class="text-black dark:text-gray-100"> Johnson smith </a>
                            <div class="text-gray-700 flex items-center space-x-2"> 5 <span> hrs </span>
                                <ion-icon name="people"></ion-icon>
                            </div>
                        </div>
                    </div>
                    <div>
                        <a href="#"> <i class="icon-feather-more-horizontal text-2xl hover:bg-gray-200 rounded-full p-2 transition -mr-1 dark:hover:bg-gray-700"></i>
                        </a>
                        <div class="bg-white w-56 shadow-md mx-auto p-2 mt-12 rounded-md text-gray-500 hidden text-base border border-gray-100 dark:bg-gray-900 dark:text-gray-100 dark:border-gray-700" uk-drop="mode: click;pos: bottom-right;animation: uk-animation-slide-bottom-small">

                            <ul class="space-y-1">
                                <li>
                                    <a href="#" class="flex items-center px-3 py-2 hover:bg-gray-200 hover:text-gray-800 rounded-md dark:hover:bg-gray-800">
                                        <i class="uil-share-alt mr-1"></i> Share
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="flex items-center px-3 py-2 hover:bg-gray-200 hover:text-gray-800 rounded-md dark:hover:bg-gray-800">
                                        <i class="uil-edit-alt mr-1"></i> Edit Post
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="flex items-center px-3 py-2 hover:bg-gray-200 hover:text-gray-800 rounded-md dark:hover:bg-gray-800">
                                        <i class="uil-comment-slash mr-1"></i> Disable comments
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="flex items-center px-3 py-2 hover:bg-gray-200 hover:text-gray-800 rounded-md dark:hover:bg-gray-800">
                                        <i class="uil-favorite mr-1"></i> Add favorites
                                    </a>
                                </li>
                                <li>
                                    <hr class="-mx-2 my-2 dark:border-gray-800">
                                </li>
                                <li>
                                    <a href="#" class="flex items-center px-3 py-2 text-red-500 hover:bg-red-100 hover:text-red-500 rounded-md dark:hover:bg-red-600">
                                        <i class="uil-trash-alt mr-1"></i> Delete
                                    </a>
                                </li>
                            </ul>

                        </div>
                    </div>
                </div>

                <div class="w-full h-full">
                    <iframe src="<?= $video["url"]; ?>" frameborder="0" uk-video="automute: true" allowfullscreen uk-responsive class="w-full lg:h-64 h-40"></iframe>
                </div>
            </div>
        <?php } ?>
    </div>





    <!-- Sidebar -->
    <div class="w-full flex-shirink-0">

        <div class="card p-4">
            <div class="">
                <div class="py-2 flex items-center space-x-4">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="text-yellow-500 w-9">
                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                    </svg>
                    <div>
                        <div class="text-lg font-semibold"> Start Date</div>
                        <div><?= $events["datedebut"]; ?></div>
                    </div>
                </div>
                <div class="py-2 flex items-center space-x-4">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="text-red-500 w-9">
                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                    </svg>
                    <div>
                        <div class="text-lg font-semibold"> End Date</div>
                        <div><?= $events["datefin"]; ?></div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>