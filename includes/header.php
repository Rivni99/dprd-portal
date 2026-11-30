<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Portal Informasi Publik DPRD Minahasa</title>
    <link rel="icon" type="image/png" href="/dprd-portal/assets/img/logo.png">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet" />

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />

    <link href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css" rel="stylesheet" />

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />

    <link href="/dprd-portal/assets/css/style_<?php echo isset($current) ? $current : 'default'; ?>.css" rel="stylesheet" />
    <link href="/dprd-portal/assets/css/style_admin.css" rel="stylesheet" />

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #FAFAFA;
        }

        .badge-prio {
            padding: 6px 10px;
            border-radius: 6px;
            color: #fff;
            font-weight: 600;
            font-size: 0.8rem;
        }

        /* =========================================================================
           FIX CSS: MENGATASI LAYOUT NAVBAR & HERO BANNER BERANTAKAN DI HP (MOBILE)
           ========================================================================= */
        @media only screen and (max-width: 600px) {
            /* 1. Atur susunan navbar masyarakat agar flexible horizontal */
            .nav-wrapper, nav {
                display: flex !important;
                align-items: center !important;
                justify-content: flex-start !important;
                height: auto !important;
                min-height: 56px !important;
                padding: 5px 10px !important;
            }

            /* 2. Paksa teks judul DPRD Minahasa mengecil agar tidak menabrak logo pemda */
            nav .brand-logo, 
            .nav-wrapper .brand-logo, 
            .brand-text,
            nav h1, nav h2, nav h3, nav h4 {
                font-size: 1.25rem !important;
                position: relative !important;
                left: 0 !important;
                transform: none !important;
                white-space: nowrap !important;
                display: inline-block !important;
                margin: 0 0 0 8px !important;
                line-height: 1.2 !important;
            }

            /* 3. Sesuaikan ukuran logo gambar di HP */
            nav img, .brand-logo img, .nav-wrapper img {
                height: 32px !important;
                width: auto !important;
                margin-left: 5px !important;
                vertical-align: middle !important;
            }

            /* 4. Sesuaikan teks banner kuning di index.php agar mengecil di HP */
            .card-panel h3 {
                font-size: 1.5rem !important;
                line-height: 1.3 !important;
            }
            
            /* 5. Kurangi padding card-panel raksasa agar pas dengan layar kecil */
            .card-panel {
                padding: 40px 15px !important;
            }
        }
    </style>
</head>

<body>
    <?php include __DIR__ . '/navbar.php'; ?>
    <main class="container" style="min-height:70vh; margin-top:20px;">