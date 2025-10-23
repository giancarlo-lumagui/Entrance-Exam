<?php
require_once __DIR__ . "/../../../controllers/SubjectController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="resources/css/subjects.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
    <script defer src="resources/js/subjects.js"></script>
    <title>KNS EXAM</title>
</head>
<body>
    <?php require_once __DIR__ . "/../../layouts/sidebar.php" ?>
    <div class="content">
        <!-- <div class="headers">
            <h1>Subjects</h1>
        </div> -->
        <div class="content-main">
            <div class="btns">
                <button id="btn-add" class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#modalSubject">
                    <i class="bi bi-plus"></i>
                    Add Subject
                </button>
            </div>
            <div class="main">
                <table class="table table-bordered table-hover table-round">
                    <thead class="table table-head">
                        <tr>
                            <th>Subject Name</th>
                            <th>Image</th>
                            <th>Subject Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="subjectList">

                    </tbody>
                </table>
            </div>

            <!-- modal add subject -->

            <div class="modal fade" id="modalSubject" aria-labelledby="modalSubjectLabel" aria-hidden="true" tabindex="-1" >
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 id="modalSubjectLabel">Add Subject</h4>
                            <button class="btn-close" data-bs-dismiss="modal" aria-label="close"></button>
                        </div>
                        <div class="modal-body">
                            <form id="formData" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label for="subjectName" class="form-label">Subject Name</label>
                                    <input type="text" name="subjectName" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label for="subjectImage" class="form-label">Image</label>
                                    <input type="file" name="subjectImage" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label for="subjectDescription" class="form-label">Subject Description</label>
                                    <input type="text" name="subjectDescription" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <button class="btn btn-success" id="addSubjectBtn">Submit</button>
                                </div>
                            </form>
                        </div>    
                    </div>
                </div>
            </div>

            <!-- model edit subject -->

            <div class="modal fade" id="editSubjectModal" aria-labelledby="editSubjectModalLabel" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 id="editSubjectModalLabel">Edit Subject</h4>
                            <button class="btn-close" data-bs-dismiss="modal" aria-label="close"></button>
                        </div>
                        <div class="modal-body">
                            <form id="formDataEdit" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label for="subjectName" class="form-label">Subject Name</label>
                                    <input type="text" id="editSubjectName" name="editSubjectName" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label for="subjectImage" class="form-label">Upload New Image (optional)</label>
                                    <img id="editImagePreview" class="img-size" class="mt-2" width="100">
                                    <input type="file" id="editSubjectImage" name="editSubjectImage" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label for="subjectDescription" class="form-label">Subject Description</label>
                                    <input type="text" id="editSubjectDescription" name="editSubjectDescription" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <input type="hidden" name="existingImage" id="existingImage">
                                    <input type="hidden" name="subjectId" id="subjectId">
                                    <button class="btn btn-success" id="editSubjectBtn">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- views questions modal -->
            <div class="modal fade" id="questionsModal" aria-labelledby="questionsModalLabel" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 id="questionsModalLabel">Questions</h4>
                            <button class="btn-close" data-bs-dismiss="modal" aria-label="close"></button>
                        </div>
                        <div class="modal-body">
                            <div id="questionList" class="questionList">

                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</body>
</html>