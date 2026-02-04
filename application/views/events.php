<div class="flex justify-between relative md:mb-4 mb-3">
    <div class="flex-1">
        <h2 class="text-2xl font-semibold"> Événements </h2>
    </div>
</div>


<div class="relative" uk-slider="finite: true">

    <div class="uk-slider-container px-1 py-3">

        <ul class="uk-slider-items uk-child-width-1-4@m uk-child-width-1-3@s uk-grid-small uk-grid">
            <?php foreach ($all_event as $event) {  ?>
                <li>
                    <div class="card">
                        <div class="card-media h-32">
                            <div class="card-media-overly"></div>
                            <img src="<?= base_url("/assets/images/events/"); ?><?= $event["photo"]; ?>" alt="" class="">
                            <div class="absolute bg-red-100 font-semibold px-2.5 py-1 rounded-full text-red-500 text-xs top-2.5 left-2.5">
                                Happening now </div>
                        </div>
                        <div class="card-body">
                            <div class="text-xs uppercase text-red-500 font-semibold"> Happening now </div>
                            <a href="<?= base_url("/EventController/detailsevent/" . $event["slug"]); ?>" class="box-title mb-1"><?= $event["title"]; ?></a>
                            <div class="text-sm font-medium mt-1"><?= $event["lieu"]; ?></div>

                        </div>
                    </div>
                </li>
            <?php } ?>
        </ul>

        <a class="absolute bg-white top-16 flex items-center justify-center p-2 -left-4 rounded-full shadow-md text-xl w-9 z-10 dark:bg-gray-800 dark:text-white" href="#" uk-slider-item="previous"> <i class="icon-feather-chevron-left"></i></a>
        <a class="absolute bg-white top-16 flex items-center justify-center p-2 -right-4 rounded-full shadow-md text-xl w-9 z-10 dark:bg-gray-800 dark:text-white" href="#" uk-slider-item="next"> <i class="icon-feather-chevron-right"></i></a>

    </div>
</div>


<br>


<div class="my-4 flex items-center justify-between">
    <div>
        <h2 class="text-xl font-semibold"> Lists You May Like </h2>
    </div>
    <a href="#" class="text-blue-500"> See all </a>
</div>

<div class="relative" uk-slider="finite: true">

    <div class="uk-slider-container px-1 py-3">

        <ul class="uk-slider-items uk-child-width-1-5@m uk-child-width-1-4@s uk-child-width-1-2 uk-grid-small uk-grid">
            <?php foreach ($all_event as $event) {  ?>
                <li>
                    <div class="rounded-xl overflow-hidden relative w-full h-44 cursor-pointer transform hover:scale-105 duration-300 hover:shadow-md">
                        <div class="absolute w-full h-3/4 -bottom-12 bg-gradient-to-b from-transparent to-gray-800 z-10">
                        </div>
                        <img src="<?= base_url("/assets/images/events/"); ?><?= $event["photo"]; ?>" class="absolute w-full h-full object-cover" alt="">
                        <div class="absolute bottom-0 w-full p-3 text-white z-20 font-semibold">
                            <div class="text-sm"><a href="#"><?= $event["lieu"]; ?></a></div>
                            <div class="text-xl"> Hotels </div>
                        </div>
                    </div>
                </li>
            <?php } ?>
        </ul>
        <a class="absolute bg-white top-20 -mt-2 flex items-center justify-center p-2 -left-4 rounded-full shadow-md text-xl w-9 z-10 dark:bg-gray-800 dark:text-white" href="#" uk-slider-item="previous"> <i class="icon-feather-chevron-left"></i></a>
        <a class="absolute bg-white top-20 -mt-2 flex items-center justify-center p-2 -right-4 rounded-full shadow-md text-xl w-9 z-10 dark:bg-gray-800 dark:text-white" href="#" uk-slider-item="next"> <i class="icon-feather-chevron-right"></i></a>
    </div>
</div>

<br>