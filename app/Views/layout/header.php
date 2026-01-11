<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'CarRental') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
 <style>
:root {
    --primary-blue: #4361EE;
    --sidebar-width: 250px;
    --topbar-height: 56px;
}

body {
    margin: 0;
    background-color: #F8F9FA;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI',
                 Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
}

.navbar-custom {
    position: fixed;
    top: 0;
    left: var(--sidebar-width);
    right: 0;
    height: 56px;
    background: #fff;
    border-bottom: 1px solid #e9ecef;
    z-index: 1000;
    padding: 0 24px;
    display: flex;
    align-items: center;
}

.topbar-inner {
    width: 100%;
    display: flex;
    justify-content: space-between; /* 🔥 BIKIN KIRI–KANAN */
    align-items: center;
}

.topbar-left {
    display: flex;
    flex-direction: column;
    text-align: left;   /* 🔥 JANGAN CENTER */
}

.title {
    font-size: 18px;
    font-weight: 600;
}

.page-subtitle {
    font-size: 13px;
    color: #6c757d;
}

.topbar-right {
    font-size: 14px;
    color: #6c757d;
}


/* MAIN CONTENT */
.content-wrapper {
    margin-left: var(--sidebar-width);
    padding-top: calc(var(--topbar-height) + 16px);
    padding-left: 24px;  
    padding-right: 24px;
    padding-bottom: 24px;
    min-height: 100vh;
    background-color: #f8f9fa;
}

/* USER INFO (TOPBAR) */
.user-info {
    display: flex;
    align-items: center;
    gap: 8px;
}


.user-info span {
    font-size: 14px;
}

/* PAGE TITLE */
.page-title {
    font-size: 18px;
    font-weight: 600;
}

</style>
</head>
