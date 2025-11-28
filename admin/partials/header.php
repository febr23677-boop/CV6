<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: /cv6/admin/index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        :root {
            --admin-bg: #1E1E1E;
            --sidebar-bg: #121212;
            --sidebar-link: #B3B3B3;
            --sidebar-link-hover: #FFFFFF;
            --sidebar-link-active: #00AFFF;
        }
        .admin-body {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 250px;
            background-color: var(--sidebar-bg);
            padding: 20px;
            flex-shrink: 0;
        }
        .sidebar h2 {
            color: var(--sidebar-link-hover);
            text-align: center;
            margin-bottom: 30px;
        }
        .sidebar ul {
            list-style: none;
            padding: 0;
        }
        .sidebar ul li a {
            display: block;
            padding: 10px 15px;
            color: var(--sidebar-link);
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 5px;
            transition: background-color 0.2s, color 0.2s;
        }
        .sidebar ul li a:hover {
            background-color: var(--admin-bg);
            color: var(--sidebar-link-hover);
        }
        .sidebar ul li a.active {
            background-color: var(--sidebar-link-active);
            color: #fff;
        }
        .main-content {
            flex-grow: 1;
            padding: 40px;
            background-color: var(--admin-bg);
        }
        .main-content h1 {
            color: var(--accent-glow);
            border-bottom: 2px solid var(--surface-dark);
            padding-bottom: 10px;
            margin-top: 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            border: 1px solid var(--surface-dark);
            text-align: left;
        }
        th {
            background-color: var(--surface-dark);
        }
        .action-links a {
            margin-right: 10px;
            color: var(--accent-glow);
            text-decoration: none;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: var(--accent-glow);
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
        form {
            margin-top: 20px;
        }
        form label {
            display: block;
            margin-bottom: 5px;
            color: var(--secondary-text-dark);
        }
        form input, form textarea, form select {
            width: 100%;
            padding: 10px;
            background-color: var(--bg-dark);
            border: 1px solid var(--surface-dark);
            color: var(--primary-text-dark);
            border-radius: 5px;
            margin-bottom: 15px;
        }
        form button {
            padding: 12px 25px;
        }
    </style>
</head>
<body class="dark-mode admin-body">
    <div class="sidebar">
        <h2>Admin CV</h2>
        <ul>
            <li><a href="/cv6/admin/dashboard.php">Dashboard</a></li>
            <li><a href="/cv6/admin/identitas_form.php">Identitas</a></li>
            <li><a href="/cv6/admin/pendidikan_list.php">Pendidikan</a></li>
            <li><a href="/cv6/admin/pengalaman_list.php">Pengalaman</a></li>
            <li><a href="/cv6/admin/karya_list.php">Karya</a></li>
            <li><a href="/cv6/admin/skill_list.php">Skill</a></li>
            <li><a href="/cv6/admin/prestasi_list.php">Prestasi</a></li>
            <li><a href="/cv6/admin/artikel_list.php">Artikel</a></li>
            <li><a href="/cv6/admin/video_form.php">Video BG</a></li>
            <li><a href="/cv6/admin/logout.php">Logout</a></li>
        </ul>
    </div>
    <div class="main-content">
