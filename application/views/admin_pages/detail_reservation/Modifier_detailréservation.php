<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>SB Admin 2 - Register</title>

    <!-- Custom fonts for this template-->
    <link href="<?= base_url("assets/vendor/fontawesome-free/css/all.min.css"); ?>" rel="stylesheet" type="text/css">
    <link href="<?= base_url("assets/https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"); ?>" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="<?= base_url("assets/css/sb-admin-2.min.css"); ?>" rel="stylesheet">

</head>

<body class="bg-gradient-primary">

    <div class="container">

        <div class="card o-hidden border-0 shadow-lg my-5">
            <div class="card-body p-0">
                <!-- Nested Row within Card Body -->
                <div class="row">
                    <div class="col-lg-5 d-none d-lg-block"><img src="<?= base_url("/assets/images/createproduit.jpg"); ?>" height="500" width="510" alt=""></div>
                    <div class="col-lg-7">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 text-gray-900 mb-4">Modifier les details de Réservation</h1>
                            </div>
                            <form action="" class="user" method="POST">
                                <?php foreach ($detail_reservations as $detail_reservation) {  ?>
                                    <div class="form-group row">
                                        <div class="col-sm-6 mb-3 mb-sm-0">
                                            <label>Nom :</label>
                                            <input type="text" name="first_name" class="form-control form-control-user" id="exampleFirstName" value="<?= $detail_reservation["first_name"]; ?>">
                                            <small class="text-danger"><?php echo form_error('first_name'); ?></small>
                                        </div>
                                        <div class="col-sm-6">
                                            <label>Prénom :</label>
                                            <input type="text" name="last_name" class="form-control form-control-user" id="exampleLastName" value="<?= $detail_reservation["last_name"]; ?>">
                                            <small class="text-danger"><?php echo form_error('last_name'); ?></small>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6 mb-3 mb-sm-0">
                                            <label>Age :</label>
                                            <input type="number" name="age" class="form-control form-control-user" id="exampleFirstName" value="<?= $detail_reservation["age"]; ?>">
                                            <small class="text-danger"><?php echo form_error('age'); ?></small>
                                        </div>
                                        <div class="col-sm-6">
                                            <label>CIN :</label>
                                            <input type="number" name="cin" class="form-control form-control-user" id="exampleLastName" value="<?= $detail_reservation["cin"]; ?>">
                                            <small class="text-danger"><?php echo form_error('cin'); ?></small>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleFormControlTextarea1" class="form-label">Reservation ID :</label>
                                        <input type="number" class="form-control form-control-user" name="reservation_id" id="exampleFormControlTextarea1" rows="5" value="<?= $detail_reservation["reservation_id"]; ?>">
                                        <small class="text-danger"><?php echo form_error('reservation_id'); ?></small>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-user btn-block">
                                        Modifer
                                    </button>
                                    <hr>
                                <?php } ?>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="<?= base_url("assets/vendor/jquery/jquery.min.js"); ?>"></script>
    <script src="<?= base_url("assets/vendor/bootstrap/js/bootstrap.bundle.min.js"); ?>"></script>

    <!-- Core plugin JavaScript-->
    <script src="<?= base_url("assets/vendor/jquery-easing/jquery.easing.min.js"); ?>"></script>

    <!-- Custom scripts for all pages-->
    <script src="<?= base_url("assets/js/sb-admin-2.min.js"); ?>"></script>

</body>

</html>