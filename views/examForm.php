<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="resources/css/examForm.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
    <script defer src="resources/js/examForm.js"></script>
    <title>KNS EXAM</title>
</head>
<body>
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

    <div class="container" id="container">
 

    </div>

    <div class="submit-btn btn-outline-success d-flex justify-content-center align-items-center" id="submit-btn"></div>

    <div id="modals" class="modals">
        <div id="examQuestion" class="modal-box">
        </div>
    </div>

    <div class="toast align-items-center text-bg-primary border-0 position-fixed bottom-0 end-0 m-4" 
        id="toastExam" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                Exam submitted successfully
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>


<script>
   const studentId = <?= json_encode($_SESSION["student_id"] ?? null) ?> 
</script>
</body>
</html>