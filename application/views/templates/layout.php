<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= isset($title) ? $title : 'Web Gasra V3' ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/fontawesome.min.css">
    <link rel="stylesheet" href="/assets/css/custom.css">
</head>
<body>
    <?php $this->load->view('templates/sidebar'); ?>
    <div class="main-content" style="margin-left:240px; padding:32px 24px 24px 24px; min-height:100vh; background:#f8f9fc;">
        <?php 
        if (isset($content)) echo $content; 
        else if (isset($view)) $this->load->view($view, isset($data) ? $data : []); 
        else if (isset($main_view)) $this->load->view($main_view, isset($data) ? $data : []); 
        else echo '<h2>Monitoring Dashboard</h2><p>Selamat datang di modul Monitoring.</p>'; 
        ?>
    </div>
</body>
</html>
