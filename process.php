<?php
/*
 * process.php - Online Student Registration Portal
 * These field names match index.html exactly:
 * full_name, dob, gender, email, mobile, address, college_name, course,
 * semester, qualification, previous_institution, board, passing_year, percentage
 */

header('Content-Type: text/html; charset=UTF-8');

// Field name => label shown to the user
$fields = [
    'full_name'            => 'Student Full Name',
    'dob'                  => 'Date of Birth',
    'gender'               => 'Gender',
    'email'                => 'Email Address',
    'mobile'               => 'Mobile Number',
    'address'              => 'Address',
    'college_name'         => 'College Name',
    'course'               => 'Course',
    'semester'             => 'Semester',
    'qualification'        => 'Previous Qualification',
    'previous_institution' => 'Previous Institution Name',
    'board'                => 'Board / University',
    'passing_year'         => 'Year of Passing',
    'percentage'           => 'Percentage'
];

// Dropdown and radio values allowed by the form
$allowed = [
    'gender'        => ['Male', 'Female', 'Other'],
    'course'        => ['BE - CSE', 'BE - ISE', 'BE - ECE', 'BE - EEE', 'BE - ME', 'BE - CV'],
    'semester'      => ['1', '2', '3', '4', '5', '6', '7', '8'],
    'qualification' => ['PUC', 'Diploma', 'Other']
];

$data = [];
$errors = [];

// Escape text before displaying it
function e($text)
{
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    $errors[] = 'Invalid request. Please submit the registration form.';
} else {
    // Retrieve the data and check for empty fields
    foreach ($fields as $name => $label) {
        $value = isset($_POST[$name]) && is_string($_POST[$name]) ? trim($_POST[$name]) : '';
        $data[$name] = $value;

        if ($value === '') {
            $errors[] = $label . ' is required.';
        }
    }

    // Check dropdown and radio values
    foreach ($allowed as $name => $options) {
        if ($data[$name] !== '' && !in_array($data[$name], $options, true)) {
            $errors[] = 'Invalid value selected for ' . $fields[$name] . '.';
        }
    }

    if ($data['full_name'] !== '' && !preg_match('/^[A-Za-z][A-Za-z .]{2,49}$/', $data['full_name'])) {
        $errors[] = 'Full name must be 3 to 50 characters: letters, spaces and dots only.';
    }

    if ($data['dob'] !== '') {
        $date = DateTime::createFromFormat('Y-m-d', $data['dob']);

        if (!$date || $date->format('Y-m-d') !== $data['dob'] || $data['dob'] > date('Y-m-d')) {
            $errors[] = 'Enter a valid Date of Birth.';
        }
    }

    if ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }

    if ($data['mobile'] !== '' && !preg_match('/^[0-9]{10}$/D', $data['mobile'])) {
        $errors[] = 'Mobile number must contain exactly 10 digits.';
    }

    if ($data['address'] !== '' && strlen($data['address']) < 10) {
        $errors[] = 'Address must have at least 10 characters.';
    }

    if ($data['passing_year'] !== '') {
        $options = ['options' => ['min_range' => 2000, 'max_range' => (int) date('Y')]];

        if (filter_var($data['passing_year'], FILTER_VALIDATE_INT, $options) === false) {
            $errors[] = 'Enter a valid Year of Passing.';
        }
    }

    if ($data['percentage'] !== '') {
        if (!is_numeric($data['percentage']) || $data['percentage'] < 0 || $data['percentage'] > 100) {
            $errors[] = 'Percentage must be between 0 and 100.';
        }
    }

    if (!empty($errors)) {
        http_response_code(400);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Result</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: #eef4fc;
            color: #1f2a3d;
            margin: 0;
            padding: 30px 12px;
        }
        .card {
            max-width: 700px;
            margin: 0 auto;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 8px 28px rgba(16, 58, 122, 0.12);
            overflow: hidden;
        }
        h1 {
            margin: 0;
            padding: 22px;
            font-size: 1.5rem;
            text-align: center;
            color: #fff;
            background: #1565c0;
        }
        h1.failed { background: #c62828; }
        .content { padding: 24px; }
        table { width: 100%; border-collapse: collapse; }
        th, td {
            text-align: left;
            vertical-align: top;
            padding: 10px;
            border-bottom: 1px solid #d6e3f5;
            overflow-wrap: anywhere;
        }
        th { width: 40%; color: #0d47a1; }
        li { margin-bottom: 6px; }
        .button {
            display: inline-block;
            margin-top: 20px;
            padding: 11px 22px;
            background: #1565c0;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
        }
        .button:hover { background: #0d47a1; }
    </style>
</head>
<body>
    <div class="card">
        <?php if (empty($errors)): ?>
            <h1>Registration Successful</h1>
            <div class="content">
                <p>The following details were submitted:</p>
                <table>
                    <?php foreach ($fields as $name => $label): ?>
                        <tr>
                            <th scope="row"><?php echo e($label); ?></th>
                            <td><?php echo nl2br(e($data[$name])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
                <a class="button" href="index.html">Back to Registration Form</a>
            </div>
        <?php else: ?>
            <h1 class="failed">Registration Failed</h1>
            <div class="content">
                <p>Please correct the following:</p>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; ?>
                </ul>
                <a class="button" href="index.html">Back to Registration Form</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>