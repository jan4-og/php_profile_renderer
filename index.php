<?php
$students = [
    [
        "name" => "Obet Fernando",
        "age" => 19,
        "skills" => "Java, Python",
        "id" => "25-02571OAF",
        "position" => "Spiritual Secretary"
    ],
    [
        "name" => "Joyce Anne Guevarra",
        "age" => 20,
        "skills" => "HTML, CSS, PHP",
        "id" => "25-02666JJG",
        "position" => "Protocol Officer"
    ],
    [
        "name" => "Steven Tolentino",
        "age" => 19,
        "skills" => "MySQL, Java, Python",
        "id" => "25-02675STT",
        "position"=> "Auditor"
    ],
    [
        "name" => "Jake Lorence Meneses",
        "age" => 19,
        "skills" => "MySQL, Java, Python, HTML, CSS, PHP",
        "id" => "25-02583JEM",
        "position" => "Public Information Officer"
    ],
];

echo "<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <title>
        ★-_ ACT1
    </title>
    <style>
        body { 
            background-color: #fdf5e6; 
            background-image: radial-gradient(#ffcc99 1px, transparent 1px);
            background-size: 20px 20px;
            font-family: 'Verdana', sans-serif; 
            color: #8b4513;
            padding: 40px;
            margin: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        h1 { 
            text-align: center; 
            font-size: 24px;
            background: #ffe4b5;
            border: 2px dashed #ff8c00;
            padding: 10px 30px;
            border-radius: 15px;
            margin-bottom: 40px;
            color: #d2691e;
        }

        .container { 
            display: flex; 
            flex-wrap: wrap; 
            gap: 30px; 
            justify-content: center;
            max-width: 700px;
        }

        .card { 
            background: #fffaf0; 
            border: 3px double #ff8c00; 
            border-radius: 20px; 
            padding: 20px;
            width: calc(50% - 20px); 
            box-sizing: border-box;
            box-shadow: 6px 6px 0px #ffcc99;
            transition: transform 0.2s;
        }

        .card:hover {
            transform: scale(1.02);
        }

        .card-header {
            background: #ffdead;
            margin: -20px -20px 15px -20px;
            padding: 8px;
            border-radius: 15px 15px 0 0;
            border-bottom: 2px solid #ff8c00;
            font-size: 11px;
            font-weight: bold;
            text-align: center;
            letter-spacing: 1px;
        }

        h2 { 
            font-size: 16px; 
            color: #a0522d; 
            margin: 10px 0;
            border-bottom: 1px dotted #ff8c00;
            text-transform: uppercase;
        }

        .field { 
            font-size: 12px; 
            margin-bottom: 10px; 
            line-height: 1.5;
        }

        .label { 
            color: #ff8c00; 
            font-weight: bold; 
            text-transform: lowercase;
            margin-right: 5px;
        }

        .footer {
            margin-top: 40px;
            font-size: 10px;
            color: #bc8f8f;
            text-transform: uppercase;
        }
    </style>
</head>
<body>

    <h1>✦ ACT 1: STUDENT PROFILE ✦</h1>

    <div class='container'>";

    foreach ($students as $student) {
        echo "
        <div class='card'>
            <div class='card-header'>
                ID NO: {$student['id']}
            </div>
            <h2>
                {$student['name']}
            </h2>
            <div class='field'>
                <span class='label'>
                    age:
                </span>
                {$student['age']}
            </div>
            <div class='field'>
                <span class='label'>
                    position:
                </span>
                {$student['position']}
            </div>
            <div class='field'>
                <span class='label'>
                    skills:
                </span>
                {$student['skills']}
            </div>
        </div>";
    }

    echo "</div>
        <div class='footer'>
            BY: JANELYN G. NOLLORA • 2026
        </div>
</body>
</html>";
?>