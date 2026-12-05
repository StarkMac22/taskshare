<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TaskShare</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- (Facultatif) Ton propre CSS si besoin -->
    <!-- <link rel="stylesheet" href="../css/style.css"> -->

    <style>
        body {
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>
