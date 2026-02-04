                <!--  breadcrumb -->
                <div class="breadcrumb-area py-0">
                    <div class="breadcrumb">
                        <ul class="m-0">
                        </ul>
                    </div>
                </div>


                <!-- create page-->
                <div class="max-w-2xl m-auto shadow-md rounded-md bg-white lg:mt-20">

                    <!-- form header -->
                    <div class="text-center border-b border-gray-100 py-6">
                        <h3 class="font-bold text-xl"> Créer un nouveau groupe </h3>
                    </div>

                    <!-- form body -->
                    <form action="<?php echo base_url('/GroupeController/creategroup') ?>" method="POST" class="space-y-4 g:w-8/12">
                        <div class="p-10 space-y-7">
                            <div class="keywords-container">
                                <div class="keyword-input-container shadow-none">
                                    <a href="<?php echo base_url('/GroupeController/listuser/' . $this->session->userdata('auth_user')['id']); ?>" class="keyword ripple-effect button">
                                        Ajouter des utilisateurs
                                    </a>
                                </div>
                            </div><br /><br />
                            <div class="line">
                                <input class="line__input" id="" name="name" type="text" onkeyup="this.setAttribute('value', this.value);" value="" autocomplete="off">
                                <span for="username" class="line__placeholder"> Entrez nom de groupe </span>
                            </div>
                            <small><?php echo form_error('name') ?></small>
                            
                        </div>
                        <!-- form footer -->
                        <div class="flex justify-center border-gray-100 py-8">
                            <button type="submit" class="button lg:w-1/3">
                                Créer
                            </button>
                        </div>
                    </form>

                </div>


                </div>
                </div>

                </div>