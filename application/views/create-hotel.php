                <!--  breadcrumb -->
                <div class="breadcrumb-area py-0">
                    <div class="breadcrumb">
                        <ul class="m-0">
                            <li>
                                <a href="index-2.html">Hotels</a>
                            </li>
                            <li class="active">
                                <a href="#">Create New hotel </a>
                            </li>
                        </ul>
                    </div>
                </div>


                <!-- create page-->
                <div class="max-w-2xl m-auto shadow-md rounded-md bg-white lg:mt-20">  
 
                    <!-- form header -->
                    <div class="text-center border-b border-gray-100 py-6">
                        <h3 class="font-bold text-xl"> Create New Hotel </h3>
                    </div>

                    <!-- form body -->
                    <form action="<?php echo base_url('/HotelController/createhotel') ?>" method="POST" class="space-y-4 g:w-8/12">
                        <div class="p-10 space-y-7">

                            <div class="line">
                                <input class="line__input" id="" name="name" type="text" onkeyup="this.setAttribute('value', this.value);" value="" autocomplete="off" required >
                           
                                <span for="username" class="line__placeholder"> Hotel Name </span>
                                
                            </div>
                               <label>Hotel photo</label>
                            <div class="line"> 
                                <input class="line__input"  id="" name="photo" type="file" onkeyup="this.setAttribute('value', this.value);" value="" autocomplete="off" required>
                            </div>
                           
                        </div>
                        <!-- form footer -->
                        <div class="flex justify-center border-gray-100 py-8">
                            <button type="submit" class="button lg:w-1/3">
                                Create Now
                            </button>
                        </div>
                    </form>
                    
                </div>

        
            </div>
        </div>
        
    </div>
  