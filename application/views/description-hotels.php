
<div class="lg:flex lg:space-x-10">
    <?php foreach ($hotels as $hotels) {  ?>
            <div class="lg:w-3/4 md:p-3 p-2">

                <div class="bg-green-400 max-w-full lg:h-56 h-48 rounded-lg relative overflow-hidden shadow uk-transition-toggle">

                    <img src="<?= base_url("/assets/images/hotels/"); ?><?= $hotels["photo"]; ?>" alt="" class="w-full h-full absolute inset-0 object-cover">

                </div>

                <nav class="responsive-nav border-b md:mx-0 -mx-4 mt-4 text-4xl" uk-sticky="offset:45; cls-active:bg-gray-50">
                    <ul class="space-x-3" uk-scrollspy-nav="closest: li; scroll: true">
                        <li><a href="#Overview" uk-scroll>Overview</a></li>

                    </ul>
                </nav>


                    <div class="lg:mt-9 mt-5">


                        <!-- course description -->
                        <div class="space-y-5">

                                <div>
                                    <h3 class="font-semibold mb-2 text-xl"> Name </h3>

                                        <ul class="grid md:grid-cols-2">

                                            <li>

                                                    <i class="uil-check text-xl font-bold mr-2"></i><?= $hotels["name"]; ?>

                                            </li>

                                        </ul>

                                </div>

                                <div>
                                    <h3 class="font-semibold mb-2 text-xl"> Description </h3>
                                    <p> <?= $hotels["description"]; ?></p>
                                </div>
                                <div>
                                    <h3 class="font-semibold mb-2 text-xl"> Price </h3>
                                    <ul class="grid md:grid-cols-2">
                                        <li> <i class="uil-check text-xl font-bold mr-2"></i><?= $hotels["price"]; ?></li>
                                    </ul>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-xl mb-2">Date Debut</h3>
                                    <ul class="list-disc ml-5">
                                        <li><?= $hotels["debut"]; ?></li>
                                    </ul>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-xl mb-2">Date Fin</h3>
                                    <ul class="list-disc ml-5">
                                        <li><?= $hotels["fin"]; ?></li>
                                    </ul>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-xl mb-2">Nuites</h3>
                                    <ul class="list-disc ml-5">
                                        <li><?= $hotels["nuites"]; ?></li>
                                    </ul>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-xl mb-2">nombres de personne</h3>
                                    <ul class="list-disc ml-5">
                                        <li><?= $hotels["nb_personne"]; ?></li>
                                    </ul>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-xl mb-2">consommation</h3>
                                    <ul class="list-disc ml-5">
                                        <li><?= $hotels["consommation"]; ?></li>
                                    </ul>
                                </div>

                        </div>





                    </div>


            </div>
    <?php } ?> 
</div>