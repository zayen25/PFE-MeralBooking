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
                    <div class="col-lg-5 d-none d-lg-block"><img src="<?= base_url("/assets/images/creategroupe.png"); ?>" height="500" width="510" alt=""></div>
                    <div class="col-lg-7">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 text-gray-900 mb-4">Modifier Disponibilite</h1>
                            </div>
                            <form action="" class="user" method="POST">
                                <?php foreach ($disponibilites as $disponibilite) {  ?>
                                    <div class="form-group row">
                                        <div class="col-sm-6 mb-3 mb-sm-0">
                                            <label>Date Debut :</label>
                                            <input type="date" name="datedebut" class="form-control form-control-user" id="exampleFirstName" value="<?= $disponibilite["datedebut"]; ?>">
                                            <small class="text-danger"><?php echo form_error('datedebut'); ?></small>
                                        </div>
                                        <div class="col-sm-6">
                                            <label>Date Fin :</label>
                                            <input type="date" name="datefin" class="form-control form-control-user" id="exampleFirstName" value="<?= $disponibilite["datefin"]; ?>">
                                            <small class="text-danger"><?php echo form_error('datefin'); ?></small>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6 mb-3 mb-sm-0">
                                            <label>Nuites :</label>
                                            <input type="number" name="nuites" class="form-control form-control-user" id="exampleFirstName" value="<?= $disponibilite["nuites"]; ?>">
                                            <small class="text-danger"><?php echo form_error('nuites'); ?></small>
                                        </div>
                                        <div class="col-sm-6">
                                            <label>Nombre de Personne :</label>
                                            <input type="number" name="nb_personne" class="form-control form-control-user" id="exampleFirstName" value="<?= $disponibilite["nb_personne"]; ?>">
                                            <small class="text-danger"><?php echo form_error('nb_personne'); ?></small>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-sm-6 mb-3 mb-sm-0">
                                            <label>Consommation :</label>
                                            <input type="text" name="consommation" class="form-control form-control-user" id="exampleFirstName" value="<?= $disponibilite["consommation"]; ?>"> 
                                            <small class="text-danger"><?php echo form_error('consommation'); ?></small>
                                        </div>
                                        <div class="col-sm-6">
                                            <label>Affectation ID :</label>
                                            <input type="number" name="affectation_id" class="form-control form-control-user" id="exampleFirstName" value="<?= $disponibilite["affectation_id"]; ?>">
                                            <small class="text-danger"><?php echo form_error('affectation_id'); ?></small>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-user btn-block">
                                        Confirmer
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