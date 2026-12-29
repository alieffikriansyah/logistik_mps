<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title><?= $title; ?></title>

    <!-- PWA -->
    <link rel="manifest" href="<?= base_url('manifest.json'); ?>">
    <meta name="theme-color" content="#4e73df">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="Logistik OM">
    <link rel="apple-touch-icon" href="<?= base_url('assets/img/pwa-192.png'); ?>">

    <!-- Custom fonts for this template-->
    <link href="<?= base_url(); ?>assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="<?= base_url(); ?>assets/css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        .bg-login-image {
            background-image: url("<?= base_url('assets/uploads/ias.png'); ?>");
            background-repeat: no-repeat;
            background-size: 80%;
        }

        /* Floating PWA Install Banner */
        .pwa-install-banner {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 9999;
            display: none;
            align-items: center;
            gap: 12px;
            background: #0f172a;
            color: #fff;
            padding: 10px 14px 10px 10px;
            border-radius: 999px;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.35);
            max-width: calc(100vw - 24px);
            width: max-content;
        }
        .pwa-install-banner.show {
            display: flex;
        }
        .pwa-install-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: #fff;
            padding: 4px;
            object-fit: contain;
            flex-shrink: 0;
        }
        .pwa-install-text {
            line-height: 1.25;
            padding-right: 10px;
        }
        .pwa-install-title {
            font-size: 14px;
            font-weight: 700;
            color: #fff;
            white-space: nowrap;
        }
        .pwa-install-subtitle {
            font-size: 11px;
            color: #94a3b8;
            white-space: nowrap;
        }
        .pwa-install-btn {
            background: #0ea5e9;
            color: #fff;
            border: none;
            border-radius: 999px;
            padding: 8px 18px;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            box-shadow: 0 0 16px rgba(14, 165, 233, 0.55);
            transition: background 0.2s, transform 0.15s;
            white-space: nowrap;
        }
        .pwa-install-btn:hover {
            background: #0284c7;
            transform: translateY(-1px);
        }
        .pwa-install-close {
            background: transparent;
            border: none;
            color: #64748b;
            font-size: 20px;
            line-height: 1;
            padding: 0 6px;
            cursor: pointer;
            flex-shrink: 0;
        }
        .pwa-install-close:hover {
            color: #cbd5e1;
        }
        @media (max-width: 480px) {
            .pwa-install-banner {
                gap: 8px;
                padding: 8px 10px 8px 8px;
            }
            .pwa-install-icon {
                width: 38px;
                height: 38px;
            }
            .pwa-install-title {
                font-size: 12px;
            }
            .pwa-install-subtitle {
                font-size: 10px;
            }
            .pwa-install-btn {
                padding: 7px 12px;
                font-size: 12px;
            }
        }
    </style>
</head>


<body class="bg-gradient-primary">

    <div class="container">

        <?= $contents; ?>

    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="<?= base_url(); ?>assets/vendor/jquery/jquery.min.js"></script>
    <script src="<?= base_url(); ?>assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="<?= base_url(); ?>assets/vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="<?= base_url(); ?>assets/js/sb-admin-2.min.js"></script>

    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function() {
                navigator.serviceWorker.register('<?= base_url('sw.js'); ?>').catch(function(err) {
                    console.warn('ServiceWorker registration failed:', err);
                });
            });
        }
    </script>

    <!-- Floating PWA Install Banner -->
    <div id="pwaInstallBanner" class="pwa-install-banner" role="dialog" aria-label="Install Aplikasi">
        <img src="<?= base_url('assets/img/pwa-192.png'); ?>" alt="Logo" class="pwa-install-icon">
        <div class="pwa-install-text">
            <div class="pwa-install-title">Install Aplikasi Logistik OM</div>
            <div class="pwa-install-subtitle">Akses instan di Android &amp; iOS</div>
        </div>
        <button type="button" id="pwaInstallBtn" class="pwa-install-btn">
            <i class="fas fa-download"></i> Install
        </button>
        <button type="button" id="pwaInstallClose" class="pwa-install-close" aria-label="Tutup">&times;</button>
    </div>

    <script>
        (function() {
            var banner = document.getElementById('pwaInstallBanner');
            var installBtn = document.getElementById('pwaInstallBtn');
            var closeBtn = document.getElementById('pwaInstallClose');
            var deferredPrompt = null;

            var isStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
            var isDismissed = sessionStorage.getItem('pwaBannerDismissed') === '1';
            var isIOS = /iphone|ipad|ipod/i.test(window.navigator.userAgent);

            if (!isStandalone && !isDismissed) {
                banner.classList.add('show');
            }

            window.addEventListener('beforeinstallprompt', function(e) {
                e.preventDefault();
                deferredPrompt = e;
                if (!isStandalone && !isDismissed) {
                    banner.classList.add('show');
                }
            });

            window.addEventListener('appinstalled', function() {
                banner.classList.remove('show');
                deferredPrompt = null;
            });

            installBtn.addEventListener('click', function() {
                if (deferredPrompt) {
                    deferredPrompt.prompt();
                    deferredPrompt.userChoice.then(function(choice) {
                        if (choice.outcome === 'accepted') {
                            banner.classList.remove('show');
                        }
                        deferredPrompt = null;
                    });
                } else if (isIOS) {
                    alert('Untuk install di iPhone/iPad:\n1. Tekan tombol Share (kotak panah ke atas)\n2. Pilih "Add to Home Screen"');
                } else {
                    alert('Untuk install aplikasi:\nBuka menu browser (⋮) lalu pilih "Install app" atau "Add to Home screen".');
                }
            });

            closeBtn.addEventListener('click', function() {
                banner.classList.remove('show');
                sessionStorage.setItem('pwaBannerDismissed', '1');
            });
        })();
    </script>

</body>

</html>