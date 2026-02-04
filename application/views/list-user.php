<div class="flex justify-between relative md:mb-4 mb-3">
    <div class="flex-1">
        <h2 class="text-2xl font-semibold"> Liste des utilisateurs </h2>
    </div>
    <a type="button" class="btn btn-outline-primary" href="<?= base_url("/GroupeController/creategroup"); ?>">Back</a>
</div>
<br />
<hr>
<br />
<?php foreach ($users as $user) {  ?>
    <form action="<?php echo base_url('/GroupeController/add_user_in_groupe/' .$this->session->userdata('auth_user')['id']); ?>" method="POST">
        <div class="flex justify-between items-center">

            <div>
                <div class="message-avatar"><img src="<?= base_url("/assets/images/avatars/" . $user["photo"]); ?>" alt=""> <?= $user["first_name"]; ?> <?= $user["last_name"]; ?></div>
            </div>

            <div class="switches-list -mt-8 is-large">
                <div class="switch-container">
                    <label class="switch"><input type="checkbox" name="user_id" value="<?= $user["id"]; ?><?= $user["photo"]; ?>"><span class="switch-button"></span> </label>
                </div>
            </div>
        </div><br />
    <?php } ?>
    <div>
        <input type="submit" value="Ajouter" />
    </div>
    </form>