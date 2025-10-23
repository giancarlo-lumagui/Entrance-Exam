<?php
require_once __DIR__ . "/../../../controllers/HistoryController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="resources/css/history.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
    <script defer src="resources/js/history.js"></script>
    <title>KNS EXAM</title>
</head>
<body>
     <?php require_once __DIR__ . "/../../layouts/sidebar.php" ?>
     <div class="content">
        <div class="headers">
            <div class="sort-section">
                <form id="formData">
                    <div class="ml-3 input-group flex-nowrap">
                        <span class="input-group-text">Name</span>
                        <input type="text" name="nameSearch" class="form-control">
                    </div>
                    <div class="ml-3 input-group flex-nowrap">
                        <span class="input-group-text">Date</span>
                        <input type="date" name="dateSearch" class="form-control">
                    </div>
                    <div class="ml-3">
                        <button type="submit" class="btn btn-outline-primary" id="searchBtn">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <div class="content-main">
            <!-- <div class="btns">
                <button id="btn-add" class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#modalSubject">
                    <i class="bi bi-plus"></i>
                    Add Subject
                </button>
            </div> -->
            <div class="main">
                <table class="table table-bordered">
                    <thead class="table">
                        <tr>
                            <th>Name</th>
                            <th>First Choice</th>
                            <th>Second Choice</th>
                            <th>Total Score</th>
                            <th>Remark</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="historyList">

                    </tbody>
                </table>
            </div>

            <div class="modal fade" id="editHistoryModal" aria-labelledby="editHistoryModal" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4>Edit History</h4>
                            <div class="btn-close" data-bs-dismiss="modal" aria-label="close"></div>
                        </div>
                        <div class="modal-body">
                        <form id="formDataEdit">
                                <div class="mb-3">
                                    <label for="" class="form-label">First Name</label>
                                    <input type="text" class="form-control" name="editHistoryFirstName" id="editHistoryFirstName" disabled>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Middle Name</label>
                                    <input type="text" class="form-control" name="editHistoryMiddleName" id="editHistoryMiddleName" disabled>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Last Name</label>
                                    <input type="text" class="form-control" name="editHistoryLastName" id="editHistoryLastName" disabled>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">First Choice</label>
                                    <input type="text" class="form-control" name="editHistoryFirstChoice" id="editHistoryFirstChoice" disabled>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="form-label">Second Choice</label>
                                    <input type="text" class="form-control" name="editHistorySecondChoice" id="editHistorySecondChoice" disabled>
                                </div>
                        </div>
                        <div class="modal-footer">
                            <input type="hidden" name="studentId" id="studentId">
                            <button type="button" class="btn btn-outline-primary" id="editBtn">Edit</button>
                            <button type="submit" class="btn btn-outline-success">Submit</button>
                        </div>
                    </form>
                    </div>
                </div>
            </div>

            <!-- delete modal confirmation -->

            <div class="modal fade" id="deleteHistoryModal" aria-labelledby="deleteHistoryModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="text-center">Are you sure you want to delete this?</h5>
                        </div>
                        <div class="modal-body">
                            <div class="btns d-flex justify-content-center align-items-center h-100">
                                <input type="hidden" name="studentId" id="studentId" class="hidden">
                                <button class="btn btn-outline-danger" id="deleteBtn">Delete</button>
                                <button type="button" class="btn btn-outline-secondary" id="cancelBtn">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
     </div>
    
</body>
</html>