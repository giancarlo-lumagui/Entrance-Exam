<?php

require_once __DIR__ . '/../models/History.php';

class HistoryController{
    public function getAllHistory(){
        $model = new History();
        return $model->selectAllHistory();
    }

    public function getHistory($student_id){
        $model = new History();
        return $model->viewHistory($student_id);
    }

    public function editHistory($historyData){
        $model = new History();
        return $model->updateHistory($historyData["studentId"], $historyData["firstName"], $historyData["middleName"], $historyData["lastName"], $historyData["firstChoice"], $historyData["secondChoice"]);
    }

    public function viewHistory($studentId){
        $model = new History();
        return $model->selectHistory($studentId);
    }

    public function removeHistory($studentId){
        $model = new History();
        return $model->deleteHistory($studentId);
    }

    public function getSort($nameSearch, $dateSearch){
        $model = new History();
        return $model->sortItem($nameSearch, $dateSearch);
    }
}