<span uk-toggle="target: .message-content;" class="lg:hidden fixed left-0 top-36 bg-red-600 z-10 py-1 px-4 rounded-r-3xl text-white"> Users</span>

<div class="messages-container is_group">
    <div class="messages-container-inner">


        <div class="messages-inbox">
            <div class="messages-headline">
                <div class="input-with-icon" hidden>
                    <input id="autocomplete-input" type="text" placeholder="Search">
                    <i class="icon-material-outline-search"></i>
                </div>
                <h2 class="text-2xl font-semibold">Chats</h2>
                <span class="absolute icon-feather-edit mr-4 text-xl uk-position-center-right cursor-pointer"></span>
            </div>
            <div class="messages-inbox-inner" data-simplebar>
                <ul>
                    <?php foreach ($membres as $membre) {  ?>
                        <li>
                            <a href="#">
                                <div class="message-avatar"><i class="status-icon status-online"></i><img src="<?= base_url("/assets/images/avatars/" . $membre["photo"]); ?>" alt=""></div>

                                <div class="message-by">
                                    <div class="message-by-headline">
                                        <h5><?= $membre["first_name"]; ?> <?= $membre["last_name"]; ?></h5>

                                    </div>

                                </div>
                            </a>

                        </li>
                    <?php } ?>
                </ul>
            </div>
        </div>


        <div class="message-content">

                <div class="messages-headline">
                    <h4><?= $groupe_name["name"]; ?></h4>
                </div>

            <div class="message-content-scrolbar" data-simplebar>
                <?php foreach ($groupes as $groupe) {  ?>
                    <!-- Message Content Inner -->
                    <div class="message-content-inner">

                        <div class="message-bubble">
                            <div class="message-bubble-inner">
                                <div class="message-avatar"><img src="<?= base_url("/assets/images/avatars/" . $groupe["photo"]); ?>" alt=""></div>
                                <div class="message-text">
                                    <div class="message-metadata">
                                        <strong><?= $groupe["firstname"]; ?> <?= $groupe["lastname"]; ?></strong> <time class="activity"><?= $groupe["date"]; ?></time>
                                    </div>
                                    <p> <?= $groupe["message"]; ?></p>
                                </div>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                    </div>
                <?php } ?>
                <!-- Message Content Inner / End -->
                <!-- Reply Area -->
                <form action="<?php echo base_url('/GroupeController/sendmessage/'. $groupe_name["id"]) ?>" method="POST">
                <div class="message-reply">
                    <textarea name="message" cols="1" rows="1" placeholder="Your Message"></textarea>
                    <button class="button ripple-effect" type="submit">Send</button>
                </div>
                </form>
            </div>

        </div>


    </div>

</div>
</div>