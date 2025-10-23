<?php

require_once __DIR__ . '/../models/Student.php';

class StudentController{
    public function createStudent(array $data){
        $studentData = new Student();
        $errors = "";
        $requiredFields = ["first_name", "last_name", "middle_name", "dob","address", 
                            "contact_number", "previous_school", "first_choice", "second_choice"];
        $missingFields = array_filter($requiredFields, function($field) use ($data){
            return empty($data[$field]);
        });

        if(!empty($missingFields)){
            $errors = "Please fill in all the fields";
        }

        if(!empty($errors)){
            $_SESSION["errors"] = $errors;
            header("location: index.php?action=studentForm&errors=true");
            exit();
        } else {
            $student = $studentData->insertStudent($data["first_name"], $data["last_name"], $data["middle_name"],
                                                    $data["dob"], $data["address"],$data["contact_number"], $data["previous_school"],
                                                            $data["first_choice"], $data["second_choice"] );
            $_SESSION["first_name"] = $data["first_name"];
            $_SESSION["last_name"] = $data["last_name"];
            $_SESSION["student_id"] = $student;
            header("location: index.php?action=exam");
            exit();
        }
    }

    public function submitExam() {
    require_once __DIR__ . '/../models/Student.php';
    $input = json_decode(file_get_contents("php://input"), true);

    $student_id = $input["student_id"] ?? null;
    $finishedSubjects = $input["finishedSubjects"] ?? [];
    if (!$student_id) {
        echo json_encode(["status" => "error", "message" => "Missing student ID"]);
        return;
    }

    $model = new Student();
    foreach ($finishedSubjects as $subjectId => $score) {
        $model->saveExamResult($student_id, $subjectId, $score);
    }


    echo json_encode(["status" => "success"]);
}

}