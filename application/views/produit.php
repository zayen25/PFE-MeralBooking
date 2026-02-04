<div class="lg:flex  lg:space-x-12">
    <div class="lg:w-3/4">
        <div class="flex justify-between items-center relative md:mb-4 mb-3">
            <div class="flex-1">
                <h2 class="text-2xl font-semibold"> Produits </h2><br />
            </div>
        </div>
        <?php foreach ($all_produit as $produit) {  ?>
            <div class="card divide-y divide-gray-100 px-4">

                <div class="lg:flex lg:space-x-6 py-5">
                    <a href="<?= base_url("/ProduitController/detailproduit/" . $produit["slug"]); ?>">
                        <div class="lg:w-60 w-full h-40 overflow-hidden rounded-lg relative shadow-sm">
                            <img src="<?= base_url("/assets/images/product/". $produit["photo"]); ?>" alt="" class="w-full h-full absolute inset-0 object-cover">
                        </div>
                    </a>
                    <div class="flex-1 lg:pt-0 pt-4">

                        <a href="<?= base_url("/ProduitController/detailproduit/" . $produit["slug"]); ?>" class="text-xl font-semibold line-clamp-2"><?= $produit["name"]; ?></a>
                        <p class="line-clamp-2 pt-3"><?= $produit["description"]; ?></p>

                    </div>
                </div>

            </div>
        <?php } ?>
    </div>
</div>


</div>
</div>

</div>