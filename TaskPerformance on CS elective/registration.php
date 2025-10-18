<?php
function is_post() {
    return $_SERVER["REQUEST_METHOD"] === "POST";
}

function get_post($key) {
    return isset($_POST[$key]) ? trim($_POST[$key]) : '';
}

function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$data = [
    'firstname' => '',
    'age' => '',
    'gender' => '',
    'quote' => ''
];
$errors = [];
$message = "";

if (is_post()) {

    $data['firstname'] = get_post('firstname');
    $data['age'] = get_post('age');
    $data['gender'] = get_post('gender');
    $data['quote'] = get_post('quote');


    if ($data['firstname'] === '') {
        $errors['firstname'] = "First name is required.";
    }
    if ($data['age'] === '') {
        $errors['age'] = "Age is required.";
    }
    if ($data['gender'] === '') {
        $errors['gender'] = "Gender is required.";
    }
    if ($data['quote'] === '') {
        $errors['quote'] = "Quote in life is required.";
    }

 
    if (empty($errors)) {
        $message = "You are " . e($data['firstname']) . 
                   ", a " . e($data['age']) . "-year-old " . e($data['gender']) . 
                   ". Your motto in life is: " . e($data['quote']);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration</title>
</head>
<body>
    <h2><b>Registration</b></h2>

    <?php if ($message): ?>
        <p><b><?php echo $message; ?></b></p>
    <?php endif; ?>

    <form method="POST" action="">
        <label>First Name</label><br>
        <input type="text" name="firstname" value="<?php echo e($data['firstname']); ?>"><br>
        <?php if (isset($errors['firstname'])) echo "<small style='color:red'>" . e($errors['firstname']) . "</small><br>"; ?>

        <label>Age</label><br>
        <input type="number" name="age" value="<?php echo e($data['age']); ?>"><br>
        <?php if (isset($errors['age'])) echo "<small style='color:red'>" . e($errors['age']) . "</small><br>"; ?>

        <label>Gender</label>
        <select name="gender">
            <option value="">Select Gender</option>
            <option value="Male" <?php if($data['gender']=='Male') echo 'selected'; ?>>Male</option>
            <option value="Female" <?php if($data['gender']=='Female') echo 'selected'; ?>>Female</option>
            <option value="Other" <?php if($data['gender']=='Other') echo 'selected'; ?>>Other</option>
        </select><br>
        <?php if (isset($errors['gender'])) echo "<small style='color:red'>" . e($errors['gender']) . "</small><br>"; ?>

        <label>Quote in Life</label><br>
        <textarea name="quote" rows="5" cols="60"><?php echo e($data['quote']); ?></textarea><br>
        <?php if (isset($errors['quote'])) echo "<small style='color:red'>" . e($errors['quote']) . "</small><br>"; ?>

        <br>
        <input type="submit" value="Submit">
        <input type="reset" value="Reset">
    </form>
</body>
</html>
