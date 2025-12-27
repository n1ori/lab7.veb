<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Дослідження емоційного стану</title>
	<!-- Додати після стилів -->
	<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <style>
        /* === ДИЗАЙН === */
        :root {
            --color-bg: #030308; 
            --color-primary: #f0f0f0;
            --color-secondary: #aaaaaa;
            --color-accent: #ffffff;
            --color-accent-hover: #e0e0e0; 
            --color-section-bg: rgba(25, 25, 35, 0.85); 
            --input-bg: rgba(255, 255, 255, 0.05);
        }

        body {
            margin: 0;
            padding: 0;
            background-color: var(--color-bg);
            color: var(--color-primary);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.7;
            overflow-x: hidden;
        }

        #particles-js {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        .content {
            position: relative;
            z-index: 1;
            max-width: 900px;
            margin: auto;
            padding: 20px;
        }

        header {
            text-align: center;
            padding: 30px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2); 
            margin-bottom: 40px;
        }

        h1 {
            color: var(--color-accent);
            font-size: 2.5em;
            text-shadow: 0 0 5px var(--color-accent);
            text-transform: uppercase;
        }

        .form-container, .success-box, .error-box {
            margin-bottom: 60px;
            background-color: var(--color-section-bg);
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .success-box { border: 1px solid #4CAF50; background: rgba(76, 175, 80, 0.1); text-align: center; margin-bottom: 20px;}
        .error-box { border: 1px solid #ff4444; background: rgba(255, 68, 68, 0.1); padding: 20px; margin-bottom: 20px; }

        .form-group {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        label.question-title {
            font-size: 1.3em;
            font-weight: bold;
            display: block;
            margin-bottom: 15px;
            color: var(--color-accent);
        }

        .required-mark { color: #ff4444; }

        input[type="text"], input[type="email"], textarea {
            width: 100%;
            padding: 12px;
            background: var(--input-bg);
            border: 1px solid var(--color-secondary);
            color: var(--color-primary);
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 16px;
            transition: 0.3s;
        }

        input:focus {
            outline: none;
            border-color: var(--color-accent);
            box-shadow: 0 0 10px rgba(255, 255, 255, 0.3);
        }

        .option-label {
            display: block;
            margin: 10px 0;
            cursor: pointer;
            transition: 0.3s;
            color: var(--color-secondary);
        }
        
        .option-label:hover {
            color: var(--color-accent);
            padding-left: 5px;
        }

        .grid-layout {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
            align-items: start;
        }

        .image-frame {
            border: 1px solid var(--color-accent);
            padding: 5px;
            box-shadow: 0 0 15px rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            background: rgba(0,0,0,0.5);
            min-height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .image-frame img {
            width: 100%;
            display: block;
            border-radius: 4px;
        }

        .scale-container {
            display: none;
            margin-left: 25px;
            padding: 10px;
            background: rgba(255,255,255,0.05);
            border-radius: 5px;
            margin-top: 5px;
        }

        button[type="submit"] {
            background-color: transparent;
            color: var(--color-accent);
            border: 2px solid var(--color-accent);
            padding: 15px 30px;
            cursor: pointer;
            font-size: 1.1em;
            text-transform: uppercase;
            width: 100%;
            display: inline-block;
            transition: all 0.3s ease-in-out;
            border-radius: 25px;
            font-weight: bold;
            margin-top: 20px;
        }

        button[type="submit"]:hover {
            background-color: var(--color-accent-hover); 
            color: var(--color-bg); 
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 0 15px rgba(255, 255, 255, 0.6);
        }

        footer {
            text-align: center;
            padding: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            margin-top: 40px;
            color: var(--color-secondary);
            font-size: 0.9em;
        }

        @media (max-width: 600px) {
            .grid-layout { grid-template-columns: 1fr; }
            .image-frame { max-width: 250px; margin: 20px auto 0; }
        }
    </style>
</head>
<body>
    <div id="particles-js"></div>
    <div class="content">
</body>
        <header>
            <h1>Дослідження емоційного стану</h1>
            <p style="color: var(--color-secondary)">*Анонімне питування про рівень самореалізації та емоційного здоров’я*</p>
        </header>