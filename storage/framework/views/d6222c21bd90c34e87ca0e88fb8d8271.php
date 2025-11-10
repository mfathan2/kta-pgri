<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KTA PGRI - <?php echo e($memberProfile->nama_lengkap); ?></title>
    <style>
        @page {
            size: A4;
            margin: 10mm;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: white;
        }

        .container {
            width: 100%;
            height: 297mm; /* A4 height */
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 20mm;
            padding: 10mm;
        }

        .kta-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10mm;
        }

        .kta-card {
            width: 85.6mm;  /* Standard ID card width */
            height: 53.98mm; /* Standard ID card height */
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
            position: relative;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .kta-front, .kta-back {
            width: 100%;
            height: 100%;
            position: relative;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .kta-front {
            background-image: url('/id_card/depan.webp');
        }

        .kta-back {
            background-image: url('/id_card/belakang.webp');
        }

        /* Data overlay positioning - adjust based on your card design */
        .kta-data {
            position: absolute;
            color: #000;
            font-size: 8pt;
        }

        .member-name {
            top: 60px;
            left: 100px;
            font-weight: bold;
            font-size: 10pt;
        }

        .member-nik {
            top: 80px;
            left: 100px;
        }

        .card-number {
            top: 100px;
            left: 100px;
            font-weight: bold;
            color: #c41e3a;
        }

        .member-photo {
            position: absolute;
            top: 50px;
            left: 20px;
            width: 70px;
            height: 90px;
            object-fit: cover;
            border: 2px solid #fff;
            border-radius: 4px;
        }

        .expiry-date {
            position: absolute;
            bottom: 15px;
            right: 20px;
            font-size: 7pt;
            font-weight: bold;
        }

        .info-section {
            margin-top: 20mm;
            text-align: center;
            page-break-after: avoid;
        }

        .info-section h3 {
            color: #c41e3a;
            margin-bottom: 10px;
        }

        .info-section p {
            margin: 5px 0;
            font-size: 10pt;
        }

        .cut-line {
            width: 100%;
            border-top: 2px dashed #ccc;
            margin: 15mm 0;
            position: relative;
        }

        .cut-line::before {
            content: "✂ Potong disini";
            position: absolute;
            top: -10px;
            left: 50%;
            transform: translateX(-50%);
            background: white;
            padding: 0 10px;
            color: #999;
            font-size: 9pt;
        }

        @media print {
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Print Instructions -->
        <div class="info-section no-print">
            <h3>Instruksi Cetak KTA</h3>
            <p>1. Pastikan printer dalam mode landscape atau auto</p>
            <p>2. Gunakan kertas A4 berkualitas baik</p>
            <p>3. Potong mengikuti garis putus-putus</p>
            <p>4. Laminasi kartu untuk ketahanan maksimal</p>
        </div>

        <div class="cut-line"></div>

        <!-- KTA Cards Side by Side -->
        <div class="kta-wrapper">
            <!-- Front Card -->
            <div class="kta-card">
                <div class="kta-front">
                    <?php
                        $fotoDocument = $memberProfile->documents->where('document_type', 'foto')->first();
                    ?>
                    <?php if($fotoDocument && $fotoDocument->file_path): ?>
                        <img src="<?php echo e(Storage::url($fotoDocument->file_path)); ?>"
                             alt="Foto"
                             class="member-photo">
                    <?php endif; ?>

                    <div class="kta-data member-name"><?php echo e($memberProfile->nama_lengkap); ?></div>
                    <div class="kta-data member-nik">NIK: <?php echo e($memberProfile->nik); ?></div>
                    <div class="kta-data card-number"><?php echo e($ktaCard->card_number); ?></div>
                    <div class="expiry-date">Berlaku s/d: <?php echo e($ktaCard->expiry_date->format('d/m/Y')); ?></div>
                </div>
            </div>

            <!-- Back Card -->
            <div class="kta-card">
                <div class="kta-back">
                    <!-- Add any additional data for back card if needed -->
                </div>
            </div>
        </div>

        <div class="cut-line"></div>

        <!-- Member Information -->
        <div class="info-section">
            <h3>Informasi Anggota</h3>
            <p><strong>Nama:</strong> <?php echo e($memberProfile->nama_lengkap); ?></p>
            <p><strong>NIK:</strong> <?php echo e($memberProfile->nik); ?></p>
            <p><strong>No. KTA:</strong> <?php echo e($ktaCard->card_number); ?></p>
            <p><strong>Tgl Terbit:</strong> <?php echo e($ktaCard->issue_date->format('d F Y')); ?></p>
            <p><strong>Berlaku s/d:</strong> <?php echo e($ktaCard->expiry_date->format('d F Y')); ?></p>
            <?php if($memberProfile->workData): ?>
                <p><strong>Instansi:</strong> <?php echo e($memberProfile->workData->nama_instansi); ?></p>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Auto print on load
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>
<?php /**PATH E:\LocalWeb\ktapgri\resources\views/kta/print.blade.php ENDPATH**/ ?>