<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title><?= (isset($page_title))? htmlspecialchars($page_title) : "سایت من" ; ?></title>
    <style>
        body {
            font-family: "Vazir", sans-serif;
            background-color: #f7f9fc;
            margin: 0;
            padding: 0;
            color: #333;
        }

        header {
            background-color: #005f73;
            color: #fff;
            text-align: center;
            padding: 1.5rem 0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }

        header h1 {
            margin: 0;
            font-size: 1.8rem;
            letter-spacing: 1px;
        }

        main {
            max-width: 800px;
            background: #fff;
            margin: 2rem auto;
            padding: 1.5rem 2rem;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        ul {
            list-style-type: none;
            padding: 0;
        }

        li {
            background: #f0f4f8;
            margin-bottom: 1rem;
            padding: 1rem 1.2rem;
            border-radius: 10px;
            transition: all 0.3s ease;
            border-right: 4px solid #0a9396;
        }

        li:hover {
            background: #e0fbfc;
            transform: scale(1.02);
        }

        h3 {
            margin: 0;
            color: #005f73;
        }

        p {
            margin-top: 0.5rem;
            color: #333;
        }

        footer {
            background-color: #0a9396;
            color: white;
            text-align: center;
            padding: 1rem 0;
            margin-top: 3rem;
        }
    </style>
</head>
<body>
<header>
    <h1>لیست نمرات کلاس ۳۰۴</h1>
</header>
<main>
