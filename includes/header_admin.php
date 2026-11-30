<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Admin Panel | DPRD Minahasa</title>
    <link rel="icon" type="image/png" href="/dprd-portal/assets/img/logo.png">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet" />

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />

    <link href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css" rel="stylesheet" />

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />

    <link href="/dprd-portal/assets/css/style_<?php echo isset($current) ? $current : 'default'; ?>.css" rel="stylesheet" />
    <link href="/dprd-portal/assets/css/style_admin.css" rel="stylesheet" />

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #FAFAFA;
        }

        main.container {
            min-height: 80vh;
            margin-top: 30px;
        }

        .page-title {
            font-weight: 600;
            color: #0D47A1;
            margin-bottom: 25px;
            border-bottom: 2px solid #0D47A1;
            padding-bottom: 8px;
        }

        .badge-prio {
            padding: 6px 10px;
            border-radius: 6px;
            color: #fff;
            font-weight: 600;
            font-size: 0.8rem;
        }

        .badge-prio.high {
            background: #e53935;
        }

        .badge-prio.medium {
            background: #fb8c00;
        }

        .badge-prio.low {
            background: #43a047;
        }

        /* =========================================================================
           FIX CSS: MENGATASI TAMPILAN BERANTAKAN DI MODE MOBILE (HP)
           ========================================================================= */
        @media only screen and (max-width: 600px) {
            /* 1. Atur ulang wrapper navbar agar flexible dan tidak kaku */
            .nav-wrapper, nav {
                display: flex !important;
                align-items: center !important;
                justify-content: flex-start !important;
                height: auto !important;
                min-height: 56px !important;
                padding: 5px 10px !important;
            }

            /* 2. Paksa text logo DPRD Minahasa mengecil dan melompat rapi ke samping logo */
            nav .brand-logo, 
            .nav-wrapper .brand-logo, 
            nav [class*="brand"], 
            .brand-text {
                font-size: 1.2rem !important;
                position: relative !important;
                left: 0 !important;
                transform: none !important;
                white-space: nowrap !important;
                display: inline-block !important;
                margin: 0 0 0 8px !important;
                line-height: 1.2 !important;
            }

            /* 3. Kecilkan ukuran logo gambar agar pas di layar HP */
            nav img, .brand-logo img, .nav-wrapper img {
                height: 32px !important;
                width: auto !important;
                margin-left: 5px !important;
                vertical-align: middle !important;
            }

            /* 4. Cegah tabel hancur/gepeng di HP dengan membuat container tabel bisa di-scroll ke kanan */
            .container table {
                display: block !important;
                width: 100% !important;
                overflow-x: auto !important;
                -webkit-overflow-scrolling: touch !important;
            }
        }
    </style>
</head>

<body>
    <?php include __DIR__ . '/navbar_admin.php'; ?>
    <main class="container">

        <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="/dprd-portal/assets/js/script_admin_berita.js"></script>