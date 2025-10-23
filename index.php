<?php

define("ROOTH_PATH", __DIR__);

$action = $_GET["action"] ?? "welcomePage";


switch($action){
    case "welcomePage":
        include "views/welcomePage.php";
        break;
    case "studentForm":
        include "views/studentForm.php";
        break;
    case "getCourse":
        require_once "controllers/CourseController.php";
        $controller = new CourseController();
        header("Content-Type: application/json");
        echo json_encode($controller->courses());
        break;
    case "getMajor":
        require_once "controllers/CourseController.php";
        $controller = new CourseController();
        $courseId = $_GET["courseId"] ?? null;
        header("Content-Type: application/json");
        echo json_encode($controller->majorByCourse($courseId));
        break;
    case "submitForm":
        require_once "controllers/StudentController.php";
        require_once "controllers/CourseController.php";
        $controller = new StudentController();

        $course = new CourseController();
        
        $courseOneData = $course->courseName($_POST["courseOne"]);
        $majorOneData = $course->majorName($_POST["majorOne"]);

        $courseTwoData = $course->courseName($_POST["courseTwo"]);
        $majorTwoData = $course->majorName($_POST["majorTwo"]);


        $firstChoice = ($courseOneData["course_name"] ?? "Unknown Course") . ($majorOneData["major_name"] ?? " ");
        $secondChoice = ($courseTwoData["course_name"] ?? "Unknown Course")  . ($majorTwoData["major_name"] ?? " ");


        $studentData = [
            'first_name' => $_POST["firstName"] ?? null,
            'last_name' => $_POST["lastName"] ?? null,
            'middle_name' => $_POST["middleName"] ?? null,
            'dob' => $_POST["dob"] ?? null,
            'address' => $_POST["address"] ?? null,
            'contact_number' => $_POST["contactNumber"] ?? null,
            'previous_school' => $_POST["previousSchool"] ?? null,
            'first_choice' => $firstChoice,
            'second_choice' => $secondChoice
        ];

        $result = $controller->createStudent($studentData);
        break;
    case "exam":
        include "views/examForm.php";
        break;
    case "subject":
        require_once "controllers/SubjectController.php";
        $controller = new SubjectController();
        header("Content-Type: application/json");
        echo json_encode($controller->showSubjects());
        exit;
        break;
    case "questions":
        require_once "controllers/SubjectController.php";
        $controller = new SubjectController();
        header("Content-Type: application/json");
        $subject_id = $_GET["subject_id"] ?? null;
        echo json_encode($controller->getQuestions($subject_id));
        exit;
        break;
    case "submitExam":
            require_once "controllers/StudentController.php";
            $controller = new StudentController();
            $controller->submitExam();
            break;
    case "examFinished":
            include "views/examFinished.php";
            break;
    case "admin":
            include "views/adminLogin.php";
            break;
    case "login":
            require_once "controllers/AdminController.php"; 
            $username = $_POST["username"];
            $password = $_POST["password"];
            $controller = new AdminController();
            $result = $controller->login($username, $password);
            break;
    case "dashboard":
            include "views/admin/dashboard.php";
            break;
    case "accounts":
            include "views/admin/utilities/accounts.php";
            break;
    case "addAccount":
            require_once "controllers/AccountController.php";
            $controller = new AccountController();
            $username = $_POST["username"] ?? null;
            $password = $_POST["password"] ?? null;
            header("Content-Type: application/json");
            $success = $controller->createAccount($username,$password);
            echo json_encode(["success" => $success]);
            break;
    case "showAccount":
            require_once "controllers/AccountController.php";
            $controller = new AccountController();
            $result = $controller->getAllAccount();
            header("Content-Type: application/json");
            echo json_encode($result);
            exit;
    case "showUser":
            require_once "controllers/AccountController.php";
            $controller = new AccountController();
            $userId = $_GET["userId"] ?? null;
            $result = $controller->getAccount($userId);
            header("Content-Type: application/json");
            echo json_encode($result);
            exit;
    case "updateAccount":
            require_once "controllers/AccountController.php";
            $controller = new AccountController();
            $updatedUsername = $_POST["editUsername"] ?? null;
            $userId = $_POST["userId"] ?? null;
            $result = $controller->editAccount($updatedUsername, $userId);
            header("Content-Type: application/json");
            echo json_encode($result);
            exit;
    case "deleteAccount":
            require_once "controllers/AccountController.php";
            $controller = new AccountController();
            $userId = $_GET["userId"] ?? null;
            $result = $controller->removeAccount($userId);
            header("Content-Type: application/json");
            echo json_encode($result);
            exit;
    case "subjects":
            include "views/admin/exam/subjects.php";
            break;
    case "addSubject":
            require_once "controllers/SubjectController.php";
            $controller = new SubjectController();
            $subjectData = [
                "subjectName" => $_POST["subjectName"] ?? null,
                "subjectImage" => $_FILES["subjectImage"] ??null,
                "subjectDescription" => $_POST["subjectDescription"] ?? null
            ];
            $result = $controller->createSubject($subjectData);
            header("Content-Type: application/json");
            echo json_encode($result);
            exit;
    case "showSubjects":
            require_once "controllers/SubjectController.php";
            $controller = new SubjectController();
            $result = $controller->getAllSubjects();
            header("Content-Type: application/json");
            echo json_encode($result);
            exit;
    case "showSubject":
            require_once "controllers/SubjectController.php";
            $controller = new SubjectController();
            $subjectId = $_GET["subjectId"] ?? null;
            $result = $controller->getSubject($subjectId); 
            header("Content-Type: application/json");
            echo json_encode($result);
            exit;
    case "updateSubject":
            require_once "controllers/SubjectController.php";
            $controller = new SubjectController();
            
            $subjectData = [
                "subjectId" => $_POST["subjectId"] ?? null,
                "subjectName" => $_POST["editSubjectName"] ?? null,
                "subjectImage" => $_FILES["editSubjectImage"] ?? null,
                "existingImage" => $_POST["existingImage"] ?? null,
                "subjectDescription" => $_POST["editSubjectDescription"] ?? null
            ];

            $result = $controller->editSubject($subjectData);
            header("Content-Type: application/json");
            echo json_encode($result);
            exit;
    case "deleteSubject":
            require_once "controllers/SubjectController.php";
            $controller = new SubjectController();
            $subjectId = $_GET["subjectId"] ?? null;
            $result = $controller->removeSubject($subjectId);
            header("Content-Type: application/json");
            echo json_encode($result);
            exit;
    case "viewQuestions":
            require_once "controllers/SubjectController.php";
            $controller = new SubjectController();
            $subjectId = $_GET["subjectId"] ?? null;
            $result = $controller->getAllQuestions($subjectId);
            header("Content-Type: application/json");
            echo json_encode($result);
            exit;
    case "addQuestion":
            require_once "controllers/SubjectController.php";
            $controller = new SubjectController();
            $payload = json_decode(file_get_contents("php://input"), true);
            echo json_encode($controller->addQuestion($payload));
            break;
    case "history":
            include "views/admin/exam/history.php";
            break;
    case "logout":
            session_start();
            $_SESSION = [];
            session_destroy();
            header("location: index.php?action=admin");
            exit;
    case "showHistory":
            require_once "controllers/HistoryController.php";
            $controller = new HistoryController();
            $result = $controller->getAllHistory();
            header("Content-Type: application/json");
            echo json_encode($result);
            exit;
    case "editResult":
            require_once "controllers/HistoryController.php";
            $controller = new HistoryController();
            $student_id = $_GET["studentId"] ?? null;
            $result = $controller->getHistory($student_id);
            header("Content-Type: application/json");
            echo json_encode($result);
            exit;
    case "updateHistory":
            require_once "controllers/HistoryController.php";
            $controller = new HistoryController();

            $historyData = [
                "studentId" => $_POST["studentId"],
                "firstName" => $_POST["editHistoryFirstName"] ?? null,
                "middleName" => $_POST["editHistoryMiddleName"] ?? null,
                "lastName" => $_POST["editHistoryLastName"] ?? null,
                "firstChoice" => $_POST["editHistoryFirstChoice"] ?? null,
                "secondChoice" => $_POST["editHistorySecondChoice"] ?? null
            ];

            $result = $controller->editHistory($historyData);
            header("Content-Type: application/json");
            echo json_encode($result);
            exit;
    case "viewHistory":
            require_once "controllers/HistoryController.php";
            $controller = new HistoryController();
            $studentId = $_GET["studentId"] ?? null;
            $result = $controller->viewHistory($studentId);
            header("Content-Type: application/json"); 
            echo json_encode($result);
            exit;
    case "deleteHistory":
            require_once "controllers/HistoryController.php";
            $controller = new HistoryController();
            $studentId = $_GET["studentId"] ?? null;
            $result = $controller->removeHistory($studentId);
            header("Content-Type: application/json"); 
            echo json_encode($result);
            exit;
    case "sortItem":
            require_once "controllers/HistoryController.php";
            $controller = new HistoryController();
            $nameSearch = $_POST["nameSearch"] ?? null;
            $dateSearch = $_POST["dateSearch"] ?? null;
            $result = $controller->getSort($nameSearch, $dateSearch);
            header("Content-Type: application/json"); 
            echo json_encode($result);
            exit;
    default:
        include "views/404.php";
        break;
}