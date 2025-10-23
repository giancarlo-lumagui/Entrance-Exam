<?php
require_once __DIR__ . '/../controllers/CourseController.php';

$courseData = new CourseController();
$courses = $courseData->courses();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <label for="">Course</label>
    <select name="firstChoice" id="selectedCourse" value="<?= htmlspecialchars($course["course_id"]) ?>" class="form-control">
        <?php foreach($courses as $course): ?>
            <option value="<?= htmlspecialchars($course["course_id"]) ?>">
                <?= htmlspecialchars($course["course_name"]) ?>
        </option>
        <?php endforeach; ?>
    </select>

    <label for="">Major</label>
    <select name="major" id="selectedMajor">

    </select>
<script>

const selectedCourse = document.getElementById("selectedCourse");
const selectedMajor = document.getElementById("selectedMajor");

selectedCourse.addEventListener("change", () => {
    const courseId = selectedCourse.value;

    if(!courseId){
        selectedMajor.disabled = true;
        return;
    }

    fetch("index.php?action=getMajor&courseId=" + courseId)
    .then(response => response.json())
    .then(data => {
        selectedMajor.innerHTML = '<option value="">Selected Major</option>';
        data.forEach(majors => {
            const option = document.createElement("option");
            option.value = majors.major_id;
            option.textContent = majors.major_name;
            selectedMajor.appendChild(option);
        });
    selectedMajor.disabled = false;
    })
})

</script>
</body>
</html>