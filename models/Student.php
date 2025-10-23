<?php
session_start();
require_once __DIR__ . '/../core/Model.php';

class Student extends Model{
    public function findStudentByName($firstName, $lastName){
        $stmt = $this->db->prepare("SELECT * FROM students WHERE firstname = :firstname AND lastname = :lastname");
        $stmt->execute([":firstname" => $firstName, ":lastname" => $lastName]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function insertStudent($firstName, $lastName,$middleName, $dob,$address,  $contactNumber, $previousSchool, $firstChoice, $secondChoice){
        $stmt = $this->db->prepare("INSERT INTO student_file (firstname, lastname, middlename, dob,address, contact_number,previous_school, firstChoice, secondChoice)
                                    VALUES (:first_name, :last_name, :middle_name, :dob, :address, :contact_number, :previous_school, :firstChoice, :secondChoice)");
        $stmt->execute([":first_name" => $firstName, ":last_name" => $lastName,":middle_name" => $middleName, ":dob" => $dob, 
                                ":address" => $address, ":contact_number" => $contactNumber, ":previous_school" => $previousSchool, 
                                 ":firstChoice" => $firstChoice, ":secondChoice" => $secondChoice]);
        return $this->db->lastInsertId();
    }

    public function saveExamResult($student_id, $subject_id, $score) {
    $stmt = $this->db->prepare("INSERT INTO exam_results (student_id, subject_id, score) VALUES (:student_id, :subject_id, :score)");
    $stmt->execute([
        ":student_id" => $student_id,
        ":subject_id" => $subject_id,
        ":score" => $score
    ]);
}


}