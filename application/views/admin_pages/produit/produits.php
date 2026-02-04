                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <h1 class="h3 mb-2 text-gray-800">Produits</h1><br /><br />
                    <!-- DataTales Example -->
                    <?php if ($this->session->flashdata("delete_produit") != false) : ?>

                        <div class="alert alert-danger" role="alert">
                            <?= $this->session->flashdata("delete_produit"); ?>
                        </div>

                    <?php elseif ($this->session->flashdata("update_produit") != false) : ?>

                        <div class="alert alert-primary" role="alert">
                            <?= $this->session->flashdata("update_produit"); ?>
                        </div>

                    <?php elseif ($this->session->flashdata("create_produit") != false) : ?>

                        <div class="alert alert-success" role="alert">
                            <?= $this->session->flashdata("create_produit"); ?>
                        </div>

                    <?php endif ?>
                    <div class="card shadow mb-4">
                        <div class="card-body">
                            <div class="">
                                <a type="button" class="btn btn-outline-primary" href="<?= base_url("/ProduitController/createproduit"); ?>">Ajouter Produit</a>
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>id</th>
                                            <th>Name</th>
                                            <th>Description</th>
                                            <th>Price</th>
                                            <th>Photo</th>
                                            <th>Created_at</th>
                                            <th>Updated_at</th>
                                            <th>Visible</th>
                                            <th>Slug</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php foreach ($all_produit as $produit) {  ?>
                                            <tr>
                                                <td><?= $produit["id"]; ?></td>
                                                <td><?= $produit["name"]; ?></td>
                                                <td><?= $produit["description"]; ?></td>
                                                <td><?= $produit["price"]; ?></td>
                                                <td><?= $produit["photo"]; ?></td>
                                                <td><?= $produit["created_at"]; ?></td>
                                                <td><?= $produit["updated_at"]; ?></td>
                                                <td><?= $produit["visible"]; ?></td>
                                                <td><?= $produit["slug"]; ?></td>
                                                <td>
                                                    <a href="<?= base_url("/ProduitController/updateproduit/" . $produit["id"]); ?>" class="btn btn-outline-success">Modifier</a><br /><br />
                                                    <a href="<?= base_url("/ProduitController/deleteproduit/" . $produit["id"]); ?>" class="btn btn-outline-danger">Supprimer</a>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->

                </div>
                <!-- End of Main Content -->

                <!-- Footer -->
                <footer class="sticky-footer bg-white">
                    <div class="container my-auto">
                        <div class="copyright text-center my-auto">
                            <span>Copyright &copy; Your Website 2020</span>
                        </div>
                    </div>
                </footer>
                <!-- End of Footer -->

                </div>
                <!-- End of Content Wrapper -->

                </div>
                <!-- End of Page Wrapper -->

                <!-- Scroll to Top Button-->
                <a class="scroll-to-top rounded" href="#page-top">
                    <i class="fas fa-angle-up"></i>
                </a>

                <!-- Logout Modal-->
                <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">×</span>
                                </button>
                            </div>
                            <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                            <div class="modal-footer">
                                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                                <a class="btn btn-primary" href="login.html">Logout</a>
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

                <!-- Page level plugins -->
                <script src="<?= base_url("assets/vendor/datatables/jquery.dataTables.min.js"); ?>"></script>
                <script src="<?= base_url("assets/vendor/datatables/dataTables.bootstrap4.min.js"); ?>"></script>

                <!-- Page level custom scripts -->
                <script src="<?= base_url("assets/js/demo/datatables-demo.js"); ?>"></script>

                </body>

                </html>