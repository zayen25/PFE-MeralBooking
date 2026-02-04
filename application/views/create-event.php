                <!--  breadcrumb -->
                <div class="breadcrumb-area py-0">
                    <div class="breadcrumb">
                        <ul class="m-0">
                            <li>
                                <a href="index-2.html">Event</a>
                            </li>
                            <li class="active">
                                <a href="#">Create New Event </a>
                            </li>
                        </ul>
                    </div>
                </div>


                <!-- create page-->
                <div class="max-w-2xl m-auto shadow-md rounded-md bg-white lg:mt-20">  
 
                    <!-- form header -->
                    <div class="text-center border-b border-gray-100 py-6">
                        <h3 class="font-bold text-xl"> Create New Event </h3>
                    </div>

                    <!-- form body -->
                    <form action="<?php echo base_url('/EventController/createevent') ?>" method="POST" class="space-y-4 g:w-8/12">
                        <div class="p-10 space-y-7">

                            <div class="line">
                                <input class="line__input" id="" name="title" type="text" onkeyup="this.setAttribute('value', this.value);" value="" autocomplete="off" required >
                                <span for="username" class="line__placeholder"> Title </span>    
                            </div>

                            <div class="col-span-2">
                                 <label>Description</label>  
                                 <textarea id="" name="description" rows="3"  class="with-border" required></textarea>
                             </div> 

                            <div class="line"> 
                            <label for="about">Date Debut</label>  
                                <input class="line__input"  id="" name="datedebut" type="date" onkeyup="this.setAttribute('value', this.value);" value="" autocomplete="off" required>
                            </div>
                            <div class="line">
                            <label for="about">Date Fin</label> 
                                <input class="line__input"  id="" name="datefin" type="date" onkeyup="this.setAttribute('value', this.value);" value="" autocomplete="off" required>
                                <span for="username" class="line__placeholder"></span> 
                            </div>
                            <div class="line"> 
                                <input class="line__input"  id="" name="initprice" type="number" onkeyup="this.setAttribute('value', this.value);" value="" autocomplete="off" required>
                                <span for="username" class="line__placeholder">	Init Price</span> 
                            </div>
                            <div class="line"> 
                                <input class="line__input"  id="" name="initstart" type="date" onkeyup="this.setAttribute('value', this.value);" value="" autocomplete="off" required>
                                <span for="username" class="line__placeholder"></span> 
                            </div>
                            <div class="line"> 
                                <input class="line__input"  id="" name="initend" type="date" onkeyup="this.setAttribute('value', this.value);" value="" autocomplete="off" required>
                                <span for="username" class="line__placeholder"></span> 
                            </div>
                            <div class="line"> 
                                <input class="line__input"  id="" name="lateprice" type="number" onkeyup="this.setAttribute('value', this.value);" value="" autocomplete="off" required>
                                <span for="username" class="line__placeholder">	Late Price</span> 
                            </div>
                            <div class="line"> 
                                <input class="line__input"  id="" name="latestart" type="date" onkeyup="this.setAttribute('value', this.value);" value="" autocomplete="off" required>
                                <span for="username" class="line__placeholder"></span> 
                            </div>
                            <div class="line"> 
                                <input class="line__input"  id="" name="lateend" type="date" onkeyup="this.setAttribute('value', this.value);" value="" autocomplete="off" required>
                                <span for="username" class="line__placeholder"></span> 
                            </div>
                            <div class="line"> 
                                <input class="line__input"  id="" name="lieu" type="text" onkeyup="this.setAttribute('value', this.value);" value="" autocomplete="off" required>
                                <span for="username" class="line__placeholder">	Lieu </span> 
                            </div>
                            <div class="line"> 
                                <input class="line__input"  id="" name="photo" type="file" onkeyup="this.setAttribute('value', this.value);" value="" autocomplete="off" required>
                                <span for="username" class="line__placeholder"></span> 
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
  