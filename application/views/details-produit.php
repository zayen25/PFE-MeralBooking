<div class="lg:flex lg:space-x-12">

    <div class="lg:w-3/4 card">

        <div class="h-44 md:h-60 overflow-hidden relative rounded-t-lg w-full">
            <img src="<?= base_url("/assets/images/product/" . $produits["photo"]); ?>" alt="" class="w-full h-full absolute inset-0 object-cover">
        </div>

        <div class="p-10 pt-4 divide-y divide-gray-100">
            <div class="md:py-8 py-3">
                <h2 class="text-2xl font-bold"><?= $produits["name"]; ?></h2>
                <p class="font-medium mt-1.5 text-base"><?= $produits["description"]; ?></p>
            </div>
            <div class="md:py-8 py-3">
                <h1 class="block text-xl font-bold mb-9"> Produit details </h1>
                <div class="md:flex">
                    <div class="md:w-2/3 space-y-4 -mt-2">
                        <div class="font-semibold mb-2">Les hôtels disponibles :</div>
                        <form action="<?php echo base_url('/ReservationController/createreservation/'.$produits["slug"] ) ?>" method="POST">
                            <?php foreach ($hotels as $hotel) {  ?>
                                <div class="space-y-3">
                                    <div class="flex justify-between items-center">
                                        <div>
                                            <h4><?= $hotel["name"]; ?></h4>
                                        </div>

                                        <div class="switches-list -mt-8 is-large">
                                            <div class="switch-container">
                                                <label class="switch">
                                                    <input type="checkbox" name="hotel_id" value="<?= $hotel["id"]; ?>" /><span class="switch-button"></span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                </div>
                            <?php } ?>
                            <div class="line">
                                <input class="line__input" id="" name="date_reservation" type="date" autocomplete="off" required>
                                <span for="username" class="line__placeholder"> Entrez votre Date de reservation </span>
                            </div><br/>
                            <div>
                                <input type="submit" value="save" />
                            </div>
                        </form>
                        <div>
                            <div class="font-semibold mb-2">Prix :</div>
                            <div class="text-gray-400">
                                <a href="#" class="bg-gray-100 py-1.5 px-4 rounded-full"><?= $produits["price"]; ?> DT</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="md:py-8 py-3">
                <h1 class="block text-2xl font-bold mb-6"> Description </h1>
                <div class="space-y-5">
                    <div>
                        <h3 class="font-semibold text-xl mb-2">Date Debut</h3>
                        <ul class="list-disc ml-5">
                            <li><?= $produits["debut"]; ?></li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-semibold text-xl mb-2">Date Fin</h3>
                        <ul class="list-disc ml-5">
                            <li><?= $produits["fin"]; ?></li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-semibold text-xl mb-2">Nuites</h3>
                        <ul class="list-disc ml-5">
                            <li><?= $produits["nuites"]; ?></li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-semibold text-xl mb-2">nombres de personne</h3>
                        <ul class="list-disc ml-5">
                            <li><?= $produits["nb_personne"]; ?></li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-semibold text-xl mb-2">consommation</h3>
                        <ul class="list-disc ml-5">
                            <li><?= $produits["consommation"]; ?></li>
                        </ul>
                    </div>

                </div>
            </div>
            <div class="flex-1 space-y-4 md:mt-0 mt-6 text-sm font-medium">
                <a href="<?= base_url("/ReservationController/detailsreservation/"); ?>" class="bg-blue-600 text-white py-2.5 text-center font-semibold w-full mt-4 block rounded">
                    Réserver </a>
            </div>

        </div>

    </div>

    <div class="lg:w-1/4 flex-shrink-0 space-y-5">

        <h2 class="text-xl font-semibold mt-7"> Les hôtels disponibles </h2>
        <?php foreach ($hotels as $hotel) {  ?>
            <div class="card">
                <div class="card-media h-28">
                    <div class="card-media-overly"></div>
                    <img src="<?= base_url("/assets/images/hotels/" . $hotel["photo"]); ?>" alt="" class="">
                </div>
                <div class="card-body">
                    <a class="font-semibold text-lg truncate mb-1"><?= $hotel["name"]; ?></a>
                </div>
            </div>
        <?php } ?>
    </div>


</div>