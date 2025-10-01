<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? htmlspecialchars($title) : 'Smart Fish Feeder'; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); 
        }
        .pill.active {
            background-color: rgba(59, 130, 246, 0.2);
            font-weight: 500;
        }
        .card { 
            background: rgba(15, 23, 42, 0.7); 
            border: 1px solid rgba(74, 222, 128, 0.1); 
            backdrop-filter: blur(10px); 
        }
    </style>
</head>
<body class="min-h-screen text-gray-100">
<div class="flex">