<?php
require_once __DIR__ . '/../controllers/CourseController.php';
require_once __DIR__ . '/../controllers/StudentController.php';

$coursesController = new CourseController();
$courses = $coursesController->courses();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="resources/css/studentForm.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
    <script defer src="resources/js/studentForm.js"></script>
    <title>KNS EXAM</title>
</head>
<body>
    <div class="container">
        <div class="headers">
            <div class="logos">
                <img src="resources/images/csd_logo_bw.png" alt="">
                <img src="resources/images/kns_logo_bw1.png" alt="" id="kns-logo">
            </div>
            <div class="texts">
                <p>KOLEHIYO NG SUBIC</p>
                <p>ENTRANCE EXAM</p>
            </div>
        </div>
        <div class="student-form">
            <form action="index.php?action=submitForm" method="POST">
                <div class="headers d-flex flex-row gap-2 justify-content-start m-0">
                    <h5>Personal Information</h5>
                    <i class="bi bi-person"></i>
                </div>
                <div class="input-line">
                    <div class="mb-3">
                        <label for="firstName">First Name</label>
                        <input type="text" name="firstName" class="form-control" placeholder="e.g., Juan" required>
                    </div>
                    <div class="mb-3">
                        <label for="lastName">Last Name</label>
                        <input type="text" name="lastName" class="form-control" placeholder="e.g., Cruz" required>
                    </div>
                </div>
                <div class="input-line">
                    <div class="mb-3">
                        <label for="middleName">Middle Name</label>
                        <input type="text" name="middleName" class="form-control" placeholder="e.g., Dela">
                    </div>
                    <div class="mb-3">
                        <label for="dob">Date of Birth</label>
                        <input type="date" name="dob" class="form-control">
                    </div>                   
                    <div class="mb-3">  
                        <label for="address">Address</label>
                        <input type="text" name="address" class="form-control" placeholder="e.g., Wawandue, Subic, Zambales" required>
                    </div>
                </div>
                <div class="input-line">
                    <div class="mb-3">
                        <label for="contactNumber">Contact Number</label>
                        <input type="number" name="contactNumber" class="form-control" placeholder="e.g., 09912345679" required>
                    </div>
                    <div class="mb-3">
                        <label for="previousSchool">Previous School</label>
                        <input type="text" name="previousSchool" class="form-control" placeholder="e.g., San Isidro High School" required>
                    </div>
                </div>
                <div class="headers d-flex flex-row gap-2 justify-content-start m-0">
                    <h5>Courses</h5>
                    <i class="bi bi-book"></i>
                </div>
                <div class="input-line">
                    <div class="mb-3 d-flex flex-column gap-2">
                        <label for="">First Choice</label>
                        <div class="courses">
                            <label for="courseOne">Course</label>
                            <select name="courseOne" id="courseOne" class="form-control">
                              
                            </select>
                        </div>
                        <div class="majors d-flex flex-column">
                            <label for="majorOne">Major</label>
                            <select name="majorOne" id="majorOne">
                                
                            </select>
                        </div>
                    </div>
                    <div class="mb-3 d-flex flex-column gap-2">
                        <label for="">Second Choice</label>
                        <div class="courses">
                            <label for="courseTwo">Course</label>
                            <select name="courseTwo" id="courseTwo" class="form-control">

                            </select>
                        </div>
                        <div class="majors d-flex flex-column">
                            <label for="majorTwo">Major</label>
                            <select name="majorTwo" id="majorTwo">
                                
                            </select>
                        </div>
                    </div>
                </div>
                <div class="input-line">
                    <button class="btn btn-outline-success" type="submit">Submit</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>