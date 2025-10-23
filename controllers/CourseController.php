<?php

require_once __DIR__ . '/../models/Course.php';

class CourseController{
    public function courses(){
        $courseData = new Course();
        return $courses = $courseData->getCourses();
    }

    public function courseName($course_id){
        $courseData = new Course();
        return $courseName = $courseData->getCourseById($course_id);
    }

    public function majorName($major_id){
        $courseData = new Course();
        return $majorName = $courseData->getMajorById($major_id);
    }

    public function availableCourses(){
        $availableCoursesData = new Course();
        return $availableCourses = $availableCoursesData->getCoursesOffered();
    }

    public function majorByCourse($id){
        $majorCourse = new Course();
        return $majors = $majorCourse->getMajorByCourseId($id);
    }
}