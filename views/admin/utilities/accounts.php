<?php
require_once __DIR__ . "/../../../controllers/UtilitiesController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="resources/css/accounts.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
    <script defer src="resources/js/accounts.js"></script>
    <title>KNS EXAM</title>
</head>
<body>
    <?php require_once __DIR__ . "/../../layouts/sidebar.php" ?>
    <div class="content">
        <div class="content-main">
            <div class="btns">
                <button id="btn-add" class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#modalAccount">
                    <i class="bi bi-plus"></i>
                    Add Account
                </button>
            </div>
            <div class="main">
                <table class="table table-bordered">
                    <thead class="table">
                        <tr>
                            <th>Account Name</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="accountList">

                    </tbody>
                </table>
            </div>

            <!-- modal add account -->

            <div class="modal fade" id="modalAccount" aria-labelledby="modalAccountLabel" aria-hidden="true" tabindex="-1" >
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 id="modalAccountLabel">Add account</h4>
                            <button class="btn-close" data-bs-dismiss="modal" aria-label="close"></button>
                        </div>
                        <div class="modal-body">
                            <form id="formData">
                                <div class="mb-3">
                                    <label for="username" class="form-label">Username</label>
                                    <input type="text" name="username" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" name="password" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <button class="btn btn-success" id="addAccountBtn">Submit</button>
                                </div>
                            </form>
                        </div>    
                    </div>
                </div>
            </div>

            <!-- model edit account -->

            <div class="modal fade" id="editAccountModal" aria-labelledby="editAccountLabel" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 id="editAccountModalLabel">Edit Account</h4>
                            <button class="btn-close" data-bs-dismiss="modal" aria-label="close"></button>
                        </div>
                        <div class="modal-body">
                            <form id="formDataEdit">
                                <div class="mb-3">
                                    <label for="editUsername" class="form-label">Username</label>
                                    <input type="text" id="editUsername" name="editUsername" class="form-control" disabled>
                                </div>
                                <div class="mb-3">
                                    <input type="hidden" name="userId" id="userId">
                                    <button type="button" class="btn btn-outline-secondary" id="editBtn">Edit</button>
                                    <button type="submit" class="btn btn-outline-success" id="editAccountBtn">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>