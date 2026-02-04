                <!-- create page-->
                <div class="max-w-2xl m-auto shadow-md rounded-md bg-white lg:mt-20">

                    <!-- form header -->
                    <div class="text-center border-b border-gray-100 py-6">
                        <h3 class="font-bold text-xl"> Créer une nouvelle réservation </h3>
                    </div>

                    <!-- form body -->
                    <form action="<?php echo base_url('/ReservationController/createdetailreservation') ?>" method="POST" class="space-y-4 g:w-8/12">
                        <div class="p-10 space-y-7">
                            <div class="line">
                                <input class="line__input" id="" name="first_name" type="text" onkeyup="this.setAttribute('value', this.value);" value="" autocomplete="off" required>
                                <span for="username" class="line__placeholder"> Entrez votre nom </span>
                            </div>
                            <div class="line">
                                <input class="line__input" id="" name="last_name" type="text" onkeyup="this.setAttribute('value', this.value);" value="" autocomplete="off" required>
                                <span for="username" class="line__placeholder"> Entrez votre prénom </span>
                            </div>
                            <div class="line">
                                <input class="line__input" id="" name="age" type="number" onkeyup="this.setAttribute('value', this.value);" value="" autocomplete="off" required>
                                <span for="username" class="line__placeholder"> Entrez votre age </span>
                            </div>
                            <div class="line">
                                <input class="line__input" id="" name="cin" type="number" onkeyup="this.setAttribute('value', this.value);" value="" autocomplete="off" required>
                                <span for="username" class="line__placeholder"> Entrez votre carte d'identité nationale </span>
                            </div>                            
                        </div>

                        <!-- form footer -->
                        <div class="flex justify-center border-gray-100 py-8">
                            <button type="submit" class="button lg:w-1/3">
                                Réservez maintenant
                            </button>
                        </div>
                    </form>

                </div>


                </div>
                </div>

                </div>