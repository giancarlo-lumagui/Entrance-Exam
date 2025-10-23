<?php

require_once __DIR__ . "/../models/Subjects.php";

class SubjectController{

    public function showSubjects(){
        $subjectData = new Subjects();
        return $subjects = $subjectData->getSubjects();
    }

    public function getQuestions($subject_id){
        $questionData = new Subjects();
        return $questions = $questionData->getSubjectQuestions($subject_id);
    }

    public function createSubject(array $subject){
        $model = new Subjects();
        
        $imagePath = null;

        if(!empty($subject["subjectImage"]) && $subject["subjectImage"]["error"] === UPLOAD_ERR_OK){
            $uploadDir = "resources/images/";
            if(!is_dir($uploadDir)){
                mkdir($uploadDir, 0777, true);
            }
            $fileName = uniqid() . "_" . basename($subject["subjectImage"]["name"]);
            $targetPath = $uploadDir . $fileName;

            if(move_uploaded_file($subject["subjectImage"]["tmp_name"], $targetPath)){
                $imagePath = $targetPath;
            } else {
                return [
                    "success" => false,
                    "message" => "Image upload unsuccessful"
                ];
            }
        }



        return $model->insertSubject(
            $subject["subjectName"],
            $imagePath,
            $subject["subjectDescription"]
        );
    }

    public function getAllSubjects(){
        $model = new Subjects();
        return $model->selectAllSubjects();
    }

    public function getSubject($subjectId){
        $model = new Subjects();
        return $model->selectSubject($subjectId);
    }

    public function editSubject(array $subject){
        $model = new Subjects();

        $imagePath = null;

        if(!empty($subject["subjectImage"]) && $subject["subjectImage"]["error"] === UPLOAD_ERR_OK){
            $uploadDir = "resources/images/";
            if(!is_dir($uploadDir)){
                mkdir($uploadDir, 0777, true);
            }

            $fileName = uniqid() . "_" . basename($subject["subjectImage"]["name"]);
            $targetPath = $uploadDir . $fileName;

            if(move_uploaded_file($subject["subjectImage"]["tmp_name"], $targetPath)){
                $imagePath = $targetPath;
            } else {
                return [
                    "success" => false,
                    "message" => "Image upload unsuccessful"
                ];
            }
        } else {
            $imagePath = $subject["existingImage"] ?? null;
        }



        return $model->updateSubject($subject["subjectId"], 
                                $subject["subjectName"], 
                                $imagePath, 
                            $subject["subjectDescription"]);
    }

    public function removeSubject($subjectId){
        $model = new Subjects();
        return $model->deleteSubject($subjectId);
    }

    public function getAllQuestions($subjectId){
        $model = new Subjects();
        return $model->selectAllQuestions($subjectId);
    }

    public function addQuestion($data) {
    $model = new Subjects();

    if (empty($data["subjectId"]) || empty($data["question_text"]) || empty($data["choices"])) {
        return [
            "success" => false,
            "message" => "Missing required fields"
        ];
    }

    return $model->insertQuestion(
        $data["subjectId"],
        $data["question_text"],
        $data["choices"],
        $data["correct_choice"]
    );
}

}