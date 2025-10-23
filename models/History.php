<?php


require_once __DIR__ . '/../core/Model.php';

class History extends Model{
    public function selectAllHistory(){
        try {
            $stmt = $this->db->query("SELECT CONCAT(sf.firstname, ' ' ,sf.middlename, ' ' ,sf.lastname) as full_name, 
                                    sf.firstChoice, sf.secondChoice, sf.student_id,SUM(er.score) as total_score
                                    FROM student_file sf
                                    JOIN exam_results er ON er.student_id = sf.student_id
                                    GROUP BY sf.firstname, sf.middlename, sf.lastname, sf.firstChoice, sf.secondChoice;
                                    ");
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if(empty($result)){
                return [
                    "success" => true,
                    "histories" => [],
                    "message" => "No history found"
                ];
            }

            return [
                "success" => true,
                "histories" => $result
            ];
        } catch (PDOException $e) {
            return [
                "success" => false,
                "message" => $e->getMessage()
            ];
        }

    }

    public function viewHistory($student_id){
        try {
            $stmt = $this->db->prepare("SELECT sf.firstname, sf.middlename, sf.lastname, 
                                        sf.firstChoice, sf.secondChoice, sf.student_id,SUM(er.score) as total_score
                                        FROM student_file sf
                                        JOIN exam_results er ON er.student_id = sf.student_id
                                        WHERE sf.student_id = :student_id
                                        ");
            $stmt->execute([
                ":student_id" => $student_id
            ]);

            $student = $stmt->fetch(PDO::FETCH_ASSOC);

            if(!$student){
                return [
                    "success" => false,
                    "message" => "No student found"
                ];
            }

            return [
                "success" => true,
                "result" => $student
            ];
        } catch (PDOException $e) {
            return [
                "success" => false,
                "message" => $e->getMessage()
            ];
        }
    }

    public function updateHistory($studentId, $firstName, $middleName, $lastName,$firstChoice, $secondChoice){
        try {
            $stmt = $this->db->prepare("UPDATE student_file
                                        SET firstname = :firstname, middlename = :middlename, 
                                            lastname = :lastname, firstChoice = :firstChoice, secondChoice = :secondChoice
                                        WHERE student_id = :student_id");
            $stmt->execute([
                "firstname" => $firstName,
                "middlename" => $middleName,
                "lastname" => $lastName,
                "firstChoice" => $firstChoice,
                "secondChoice" => $secondChoice,
                "student_id" => $studentId
            ]);

            if($stmt->rowCount() > 0){
                return [
                    "success" => true,
                    "message" => "History updated"
                ];
            } else {
                return [
                    "success" => false,
                    "message" => "No history updated"
                ];
            }
        } catch (PDOException $e) {
            return [
                "success" => false,
                "message" => $e->getMessage()
            ];
        }
    }

    public function selectHistory($studentId){
    try {
        $stmt = $this->db->prepare("SELECT 
                                    CONCAT(sf.firstname, ' ', sf.middlename, ' ', sf.lastname) as full_name,
                                    sf.student_id, sf.address, sf.contact_number, sf.dob, 
                                    sf.previous_school, sf.time_taken, sf.firstChoice, sf.secondChoice,
                                    s.subject_name, er.score
                                    FROM student_file sf
                                    JOIN exam_results er ON er.student_id = sf.student_id
                                    JOIN subjects s ON s.subject_id = er.subject_id
                                    WHERE sf.student_id = :student_id");
        $stmt->execute([
            "student_id" => $studentId
        ]);
        
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if(!$rows){
            return [
                "success" => false,
                "message" => "No history found"
            ];
        }

        // Extract student info from first row
        $studentInfo = [
            'full_name' => $rows[0]['full_name'],
            'student_id' => $rows[0]['student_id'],
            'address' => $rows[0]['address'],
            'contact_number' => $rows[0]['contact_number'],
            'dob' => $rows[0]['dob'],
            'previous_school' => $rows[0]['previous_school'],
            'time_taken' => $rows[0]['time_taken'],
            'firstChoice' => $rows[0]['firstChoice'],
            'secondChoice' => $rows[0]['secondChoice'],
            'total_score' => array_sum(array_column($rows, 'score'))
        ];

        // Extract subjects
        $subjects = [];
        foreach($rows as $row) {
            $subjects[] = [
                'subject_name' => $row['subject_name'],
                'score' => $row['score']
            ];
        }

        $result = array_merge($studentInfo, ['subjects' => $subjects]);

        return [
            "success" => true,
            "result" => $result
        ];
    } catch (PDOException $e) {
        return [
            "success" => false,
            "message" => $e->getMessage()
        ];
    }
    }

    public function deleteHistory($studentId){
        try {
            $stmt = $this->db->prepare("DELETE FROM student_file WHERE student_id = :student_id");
            $stmt->execute([
                "student_id" => $studentId
            ]);

            if($stmt->rowCount() > 0){
                return [
                    "success" => true,
                    "message" => "History deleted successfully"
                ];
            } else {
                return [
                    "success" => false,
                    "message" => "No history deleted"
                ];
            }
        } catch (PDOException $e) {
            return [
                "success" => false,
                "message" => $e->getMessage()
            ];
        }
    }

    // In your model
    public function sortItem($nameSearch, $dateSearch){
        try {
            // Build query dynamically based on provided parameters
            $sql = "SELECT sf.firstname, sf.middlename, sf.lastname, 
                    sf.firstChoice, sf.secondChoice, sf.student_id, SUM(er.score) as total_score
                    FROM student_file sf
                    JOIN exam_results er ON er.student_id = sf.student_id";
            
            $conditions = [];
            $params = [];
            
            if (!empty($nameSearch)) {
                $conditions[] = "(sf.firstname LIKE :name OR sf.lastname LIKE :name)";
                $params['name'] = '%' . $nameSearch . '%';
            }
            
            if (!empty($dateSearch)) {
                $conditions[] = "DATE(sf.time_taken) = :date"; // Assuming time_taken is datetime
                $params['date'] = $dateSearch;
            }
            
            if (!empty($conditions)) {
                $sql .= " WHERE " . implode(" AND ", $conditions);
            }
            
            $sql .= " GROUP BY sf.firstname, sf.middlename, sf.lastname, sf.firstChoice, sf.secondChoice, sf.student_id";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);

            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if(!$result){
                return [
                    "success" => false,
                    "message" => "No record found"
                ];
            }

            return [
                "success" => true,
                "result" => $result
            ];
        } catch (PDOException $e) {
            return [
                "success" => false,
                "message" => $e->getMessage()
            ];
        }
    }
}