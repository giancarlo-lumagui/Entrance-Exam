<?php

require_once __DIR__ . "/../core/Model.php";

class Subjects extends Model{
    
    public function getSubjects(){
        $stmt = $this->db->query("SELECT subject_id, subject_name, subject_image,subject_description FROM subjects");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getSubjectQuestions($subject_id){
        $stmt = $this->db->prepare("SELECT s.subject_name, q.question_id, q.question_text, c.choice_id,c.choice_text, c.is_correct FROM subjects s 
        INNER JOIN questions q ON s.subject_id = q.subject_id
        INNER JOIN choices c ON q.question_id = c.question_id WHERE s.subject_id = :subject_id
        ORDER BY q.question_id, c.choice_id

        ");
        $stmt->execute([":subject_id" => $subject_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function insertSubject($subjectName, $subjectImage, $subjectDescription){
        try {
            $stmt = $this->db->prepare("INSERT INTO subjects (subject_name, subject_image, subject_description) VALUES
                                        (:subject_name, :subject_image, :subject_description)");
            $stmt->execute([
                ":subject_name" => $subjectName,
                ":subject_image" => $subjectImage,
                ":subject_description" => $subjectDescription
            ]);

            return [
                "success" => true,
                "message" => "Subject added successfuly"
            ];
        } catch (PDOException $e) {
            return [
                "success" => false,
                "message" => $e->getMessage()
            ];
        }
    }

    public function selectAllSubjects(){
        try {
            $stmt = $this->db->query("SELECT subject_id, subject_name, subject_image, subject_description FROM subjects");
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if(empty($result)){
                return [
                    "success" => true,
                    "subjects" => [],
                    "message" => "No subjects found"
                ];
            }

            return [
                "success" => true,
                "subjects" => $result
            ];
        } catch (PDOException $e) {
            return [
                "success" => false,
                "message" => $e->getMessage()
            ];
        }
    }

    public function selectSubject($subjectId){
        try {
            $stmt = $this->db->prepare("SELECT subject_id, subject_name, subject_image, 
                                        subject_description FROM subjects WHERE subject_id = :subject_id");
            $stmt->execute([
                ":subject_id" => $subjectId
            ]);

            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if(!$result){
                return [
                    "success" => false,
                    "message" => "No user found"
                ];
            }

            return [
                "success" => true,
                "subject" => $result
            ];
        } catch (PDOException $e) {
            return [
                "success" => false,
                "message" => $e->getMessage()
            ];
        }
    }

    public function updateSubject($subjectId, $subjectName, $subjectImage, $subjectDescription){
        try {
            $stmt = $this->db->prepare("UPDATE subjects SET subject_name = :subject_name, 
                                        subject_image = :subject_image, subject_description = 
                                        :subject_description WHERE subject_id = :subject_id");
            $stmt->execute([
                ":subject_id" => $subjectId,
                ":subject_name" => $subjectName,
                ":subject_image" => $subjectImage,
                ":subject_description" => $subjectDescription
            ]);

            if($stmt->rowCount() > 0){
                return [
                    "success" => true,
                    "message" => "Subject updated successfully"
                ];
            } else {
                return [
                    "success" => false,
                    "message" => "No row updated"
                ];
            }


        } catch (PDOException $e) {
            return [
                "success" => false,
                "message" => $e->getMessage()
            ];
        }
    }

    public function deleteSubject($subjectId){
        try {
            $stmt = $this->db->prepare("DELETE FROM subjects WHERE subject_id = :subject_id");
            $stmt->execute([
                ":subject_id" => $subjectId
            ]);

            if($stmt->rowCount() > 0){
                return [
                    "success" => true,
                    "message" => "Account deleted successfully"
                ];
            } else {
                return [
                    "success" => false,
                    "message" => "Account not deleted"
                ];
            }

        } catch (PDOException $e) {
            return [
                "success" => false,
                "message" => $e->getMessage()
            ];
        }
    }

    public function selectAllQuestions($subjectId){
        try {

            if(!is_numeric($subjectId) || $subjectId <= 0){
                return [
                    "success" => false,
                    "questions" => [],
                    "message" => "Invalid Subject ID"
                ];
            }

            $stmt = $this->db->prepare("SELECT q.question_id, q.question_text, c.choice_text, c.is_correct 
                                        FROM questions q 
                                        JOIN choices c ON q.question_id = c.question_id 
                                        WHERE q.subject_id = :subject_id");
            $stmt->execute([
                ":subject_id" => $subjectId
            ]);
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $questions = [];
            foreach($rows as $row){
                $qid = $row["question_id"];

                if(!isset($questions[$qid])){
                    $questions[$qid] = [
                        "question_id" => $qid,
                        "question_text" => $row["question_text"],
                        "choices" => [],
                        "is_correct" => null
                    ];
                }

                $questions[$qid]["choices"][] = $row["choice_text"];
                
                if($row["is_correct"]){
                    $questions[$qid]["is_correct"] = $row["choice_text"];
                }
            }

            $questions = array_values($questions);

            return [
                "success" => true,
                "questions" => $questions
            ];

        } catch (PDOException $e) {
            return [
                "success" => false,
                "message" => $e->getMessage()
            ];
        }
    }

    public function insertQuestion($subjectId, $questionText, $choices, $correctChoiceIndex) {
        try {
            $this->db->beginTransaction();

            // 1. Insert into questions
            $stmt = $this->db->prepare("INSERT INTO questions (subject_id, question_text) VALUES (:subject_id, :question_text)");
            $stmt->execute([
                ":subject_id" => $subjectId,
                ":question_text" => $questionText
            ]);
            $questionId = $this->db->lastInsertId();

            // 2. Insert choices
            $stmtChoice = $this->db->prepare("INSERT INTO choices (question_id, choice_text, is_correct) 
                                            VALUES (:question_id, :choice_text, :is_correct)");
            foreach ($choices as $index => $choiceText) {
                $stmtChoice->execute([
                    ":question_id" => $questionId,
                    ":choice_text" => $choiceText,
                    ":is_correct" => ($index === $correctChoiceIndex) ? 1 : 0
                ]);
            }

            $this->db->commit();
            return [
                "success" => true,
                "message" => "Question added successfully",
                "question_id" => $questionId
            ];
        } catch (PDOException $e) {
            $this->db->rollBack();
            return [
                "success" => false,
                "message" => $e->getMessage()
            ];
        }
    }
}