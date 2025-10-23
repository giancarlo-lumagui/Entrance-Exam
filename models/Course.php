<?php

require_once __DIR__ . '/../core/Model.php';

class Course extends Model{

    public function getCoursesOffered(){
        $stmt = $this->db->query("SELECT m.major_id, m.major_name ,c.course_name, c.course_id FROM majors m RIGHT JOIN courses c ON m.course_id = c.course_id");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getCourses(){
        $stmt = $this->db->query("SELECT course_id, course_name FROM courses");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCourseById($course_id){
        $stmt = $this->db->prepare("SELECT course_name FROM courses WHERE course_id = :course_id");
        $stmt->execute([":course_id" => $course_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getMajors(){
        $stmt = $this->db->query("SELECT major_id, major_name, course FROM majors");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMajorByCourseId($course_id){
        $stmt = $this->db->prepare("SELECT major_id, major_name FROM majors WHERE course_id = :course_id");
        $stmt->execute([":course_id" => $course_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMajorById($major_id){
        $stmt = $this->db->prepare("SELECT major_name FROM majors WHERE major_id = :major_id");
        $stmt->execute([":major_id" => $major_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}