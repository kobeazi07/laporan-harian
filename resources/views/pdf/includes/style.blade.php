<style>
    /* =========================================
       PENGATURAN KERTAS
    ========================================= */


    @page {
        size: A4 portrait;
        margin: 35mm 12mm 5mm 12mm;
    }

    * {
        box-sizing: border-box;
    }

    html,
    body {
        width: 100%;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: Arial, sans-serif;
        font-size: 8px;
        gfu color: #222;
    }

    /*
    .page {
        page-break-before: always;
        break-before: page;
    } */



    /* .page {
    width: 100%;
    margin: 0;
    padding: 0;
} */

    /* TABEL UTAMA LAPORAN */
    .page-info-table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
    }

    /* HEADER DIULANG OLEH DOMPDF */


    /* KONTEN TABEL */
    /* .page-info-table tbody {
        display: table-row-group;
    } */

    .page-info-table td {
        vertical-align: top;
    }

    /* HEADER TIDAK MENGGUNAKAN FIXED */
    .page-info-table .pdf-header {
        position: static !important;
        width: auto !important;
    }

    /* HAPUS JARAK TOP LAMA KARENA HEADER SEKARANG DI DALAM THEAD */
    .page-info-table .pdf-content {
        margin-top: 0 !important;
    }

    /* BARIS KECIL DIJAGA AGAR TIDAK TERPOTONG */
    .page-info-table tbody tr {
        page-break-inside: avoid;
    }

    /* TANDA TANGAN TETAP MENYATU */
    .page-break-avoid,
    .signature {
        page-break-inside: avoid;
    }

    /* HEADER BERULANG */
    .pdf-header {
        position: fixed;
        top: 2mm;
        left: 0;
        right: 0;
        width: 97%;
        margin-bottom: -10px;
    }

    /* KONTEN UTAMA */
    .pdf-content {
        width: 100%;
        /* margin-top: 140px; */
        padding: 0;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        border: 0.5px solid #777;
        padding: 3px;
    }



    /* =========================================
       HEADER PERUSAHAAN
    ========================================= */

    .company-header {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
    }


    .company-header th {
        width: 33.33%;
        height: 36px;
        text-align: center;
        vertical-align: middle;
        background: #ffffff;
        font-size: 8px;
    }

    .company-header strong {
        display: block;
        margin-top: 4px;
        font-size: 8px;
    }


    /* =========================================
       JUDUL
    ========================================= */

    .title-header {
        margin-top: 3px;
        text-align: center;
        border: 1px solid #777;
        padding: 5px;
    }

    .title-header h2 {
        font-size: 15px;
        margin: 0 0 2px;
    }

    .title-header p {
        margin: 0;
        font-size: 9px;
    }


    /* =========================================
       INFORMASI LAPORAN
    ========================================= */

    .info-table {
        margin-top: 3px;
        table-layout: fixed;
    }

    .info-table td {
        height: 24px;
        padding: 3px;
    }

    .info-label {
        font-weight: bold;
        white-space: nowrap;
    }


    /* =========================================
       URAIAN PEKERJAAN
    ========================================= */

    .section-title {
        background: #e9edf2;
        text-align: center;
        font-weight: bold;
    }

    .work-table {
        margin-top: 4px;
        table-layout: fixed;
    }


    .work-table td {
        min-height: 15px;
        padding: 1px 1px;
        border-top: none;
        border-bottom: none;
    }


    .work-table .number {
        width: 25px;
        font-weight: bold;
    }


    /* =========================================
       LAYOUT UTAMA
       KIRI 50% | KANAN 50%
    ========================================= */

    .main-layout {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
        margin-top: 4px;
        page-break-inside: avoid;

    }

    .main-layout>tbody>tr>td {
        padding: 0 !important;
        vertical-align: top;
    }


    /* =========================================
       SISI KIRI
       ALAT 25% | MATERIAL 25%
    ========================================= */

    .left-layout {
        width: 50%;
        padding: 0 !important;
        vertical-align: top;

    }

    .left-inner-table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
        margin: 0;
    }

    .left-inner-table>tbody>tr>td {
        width: 50%;
        padding: 0 !important;

        vertical-align: top;
    }

    /* Garis pemisah Alat dan Material */
    .left-inner-table>tbody>tr>td:first-child {}

    .left-inner-table>tbody>tr>td:last-child {
        border-left: 0;
    }

    .inner-column {
        width: 50%;
        padding: 0 !important;
    }


    /* =========================================
       TABEL ALAT DAN MATERIAL
    ========================================= */



    /* =========================================
       SISI KANAN
       KENDALA ATAS | CATATAN BAWAH
    ========================================= */

    .right-layout {
        width: 50%;
        padding: 0 !important;
        vertical-align: top;
        border-left: 0 !important;
    }

    .right-panel {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
        margin: 0;
    }

    .right-panel>tbody>tr>td {
        width: 100%;
        padding: 0 !important;

        vertical-align: top;
    }

    /* =========================================
       PANEL KENDALA DAN CATATAN
    ========================================= */

    .panel-table {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
        margin: 0;
    }

    .panel-table th {
        background: #e9edf2;
        text-align: center;
        font-weight: bold;
        font-size: 12px;
        height: 21px;
        padding: 4px;

    }

    .panel-table td.panel-content {
        height: 85px;
        padding: 1px;
        font-size: 12px;
        vertical-align: top;

        line-height: 1.4;
        word-wrap: break-word;
        overflow-wrap: break-word;
    }

    /* Garis pemisah Kendala dan Catatan */
    .right-panel>tbody>tr:first-child>td {}


    /* =========================================
       TANGGAL
    ========================================= */

    .location-date {
        text-align: right;
        margin-top: 1000px;
        margin-bottom: 20px;
        margin-right: 5px;
    }

    .page-break-avoid {
        page-break-inside: avoid !important;
        break-inside: avoid !important;
    }



    /* =========================================
       TANDA TANGAN
    ========================================= */

    .signature {
        width: 100%;
        margin-top: 25px;
        border-collapse: collapse;
        table-layout: fixed;
        page-break-inside: avoid !important;
    }

    .signature td {
        border: none;
        text-align: center;
        width: 33.33%;
        vertical-align: top;
        padding: 1px;
    }

    .signature .company {
        font-weight: bold;
        margin-top: 3px;
        min-height: 25px;
    }

    .signature .sign-space {
        height: 42px;
    }

    .signature .person {
        font-weight: bold;
        text-decoration: underline;
    }

    .signature .position {
        margin-top: 2px;
    }


    /* =========================================
       HALAMAN DOKUMENTASI
    ========================================= */

    .documentation-page {
        page-break-before: always;
        break-before: page;
    }

    .documentation-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }

    .documentation-table tr {
        page-break-inside: avoid;
    }

    .documentation-table td {
        width: 100%;
        text-align: center;
        padding: 2px;
        border: none;
    }

    .documentation-image {
        width: 100%;
        height: 430px;
        object-fit: contain;
    }


    /* =========================================
       PRINT
    ========================================= */

    @media print {

        html,
        body {
            width: 100%;
            margin: 0;
            padding: 0;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    }
</style>
