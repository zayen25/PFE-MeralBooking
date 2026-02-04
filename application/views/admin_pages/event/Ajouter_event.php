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
                    <div class="col-lg-5 d-none d-lg-block"><img src="<?= base_url("/assets/images/createevent.jfif"); ?>" height="1000" width="510" alt=""></div>
                    <div class="col-lg-7">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 text-gray-900 mb-4">Créer un évènement</h1>
                            </div>
                            <form action="" class="user" method="POST" enctype="multipart/form-data">
                                <div class="form-group row">
                                    <div class="col-sm-6 mb-3 mb-sm-0">
                                        <input type="text" name="title" class="form-control form-control-user" id="exampleFirstName" placeholder="Titre">
                                        <small class="text-danger"><?php echo form_error('title'); ?></small>
                                    </div>
                                    <div class="col-sm-6">
                                        <input class="form-control form-control-user" name="lieu" type="text" id="formFile" placeholder="Lieu">
                                        <small class="text-danger"><?php echo form_error('lieu'); ?></small>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="exampleFormControlTextarea1" class="form-label"></label>
                                    <textarea class="form-control form-control-user" name="description" id="exampleFormControlTextarea1" rows="3" placeholder="Description"></textarea>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <input class="form-control form-control-user" name="datedebut" type="date" id="formFile">
                                        <small class="text-danger"><?php echo form_error('datedebut'); ?></small>
                                    </div>
                                    <div class="col-sm-6">
                                        <input type="date" name="datefin" class="form-control form-control-user" id="exampleRepeatPassword" placeholder="Date de création">
                                        <small class="text-danger"><?php echo form_error('datefin'); ?></small>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="exampleFormControlTextarea1" class="form-label"></label>
                                    <input class="form-control form-control-user" name="initprice" type="number" id="formFile" placeholder="Prix initial">
                                    <small class="text-danger"><?php echo form_error('initprice'); ?></small>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <input class="form-control form-control-user" name="initstart" type="date" id="formFile">
                                        <small class="text-danger"><?php echo form_error('initstart'); ?></small>
                                    </div>
                                    <div class="col-sm-6">
                                        <input type="date" name="initend" class="form-control form-control-user" id="exampleRepeatPassword" placeholder="Date de création">
                                        <small class="text-danger"><?php echo form_error('initend'); ?></small>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="exampleFormControlTextarea1" class="form-label"></label>
                                    <input class="form-control form-control-user" name="lateprice" type="number" id="formFile" placeholder="Prix de retard">
                                    <small class="text-danger"><?php echo form_error('lateprice'); ?></small>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-6">
                                        <input class="form-control form-control-user" name="latestart" type="date" id="formFile">
                                        <small class="text-danger"><?php echo form_error('latestart'); ?></small>
                                    </div>
                                    <div class="col-sm-6">
                                        <input type="date" name="lateend" class="form-control form-control-user" id="exampleRepeatPassword" placeholder="Date de creation">
                                        <small class="text-danger"><?php echo form_error('lateend'); ?></small>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="exampleFormControlTextarea1" class="form-label"></label>
                                    <input class="form-control form-control-user" name="photo" type="file" id="formFile">
                                    <small class="text-danger"><?php if(isset($imageError)) { echo $imageError;} ?></small>
                                </div>
                                <button type="submit" class="btn btn-primary btn-user btn-block">
                                    Confirmer
                                </button>
                                <hr>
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