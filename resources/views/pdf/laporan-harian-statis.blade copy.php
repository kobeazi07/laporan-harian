<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Harian Pekerjaan Konstruksi</title>

    @include('pdf.includes.style')
</head>

<body>

    @php
    $cuacaOptions = [
    1 => 'Cerah',
    2 => 'Hujan',
    3 => 'Gerimis',
    ];
    @endphp

    <div class="page-info">

        {{-- TABEL UTAMA: HEADER BERULANG + KONTEN --}}
        <table class="page-info-table" style="width:100%; border-collapse:collapse; table-layout:fixed;">

            {{-- HEADER YANG DIULANG PADA SETIAP HALAMAN --}}
            <thead>
                <tr>
                    <td colspan="2" style="border:0; padding:0;">

                        <div class="pdf-header"
                            style="padding-left:12px; padding-right:12px; padding-top:8px; padding-bottom:8px;">

                            {{-- HEADER PERUSAHAAN --}}
                            <table class="company-header">
                                <tr>
                                    <th style="font-size:11px;">
                                        PEMBERI TUGAS
                                        <strong>PT. Mandara Prima Nusantara</strong>
                                    </th>

                                    <th style="font-size:11px;">
                                        KONSULTAN PENGAWAS
                                        <strong>PT. RPNP Desain Hijau Indonesia</strong>
                                    </th>

                                    <th style="font-size:11px;">
                                        KONTRAKTOR PELAKSANA
                                        <strong>PT. Usaha Raya Adipuratama</strong>
                                    </th>
                                </tr>
                            </table>

                            {{-- JUDUL --}}
                            <div class="title-header" style="font-size:11px;">
                                <h2>PEKERJAAN PENGAWASAN KONSTRUKSI</h2>
                                <p>BANGUNAN JEMBATAN SENGKUANG DAOK</p>
                            </div>

                            {{-- INFORMASI LAPORAN --}}
                            <table class="info-table"
                                style="border:0.5px solid #777; text-align:center;">

                                <tr>
                                    <td width="8%" class="info-label" style="font-size:11px;">
                                        TANGGAL
                                    </td>

                                    <td width="38%" style="font-size:11px;">
                                        {{ \Carbon\Carbon::parse($lap_harian->tanggal)->locale('id')->translatedFormat('l, d F Y') }}
                                    </td>

                                    <td width="12%" class="info-label" style="font-size:11px;">
                                        MANPOWER
                                    </td>

                                    <td width="17%" style="font-size:11px;">
                                        {{ $lap_harian->jumlah_man_power }} orang
                                    </td>

                                    <td width="9%" class="info-label" style="font-size:11px;">
                                        CUACA
                                    </td>

                                    <td width="16%" style="font-size:8px;">
                                        Pagi: {{ $cuacaOptions[$cuaca->pagi ?? 0] ?? '-' }}<br>
                                        Siang: {{ $cuacaOptions[$cuaca->siang ?? 0] ?? '-' }}<br>
                                        Sore: {{ $cuacaOptions[$cuaca->sore ?? 0] ?? '-' }}
                                    </td>
                                </tr>

                            </table>

                        </div>
                    </td>
                </tr>
            </thead>

            {{-- KONTEN LAPORAN --}}
            <tbody>

                {{-- PADDING KONTEN --}}
                <tr>
                    <td colspan="2"
                        style="border:0; padding-left:12px; padding-right:12px; padding-top:8px; padding-bottom:8px;">

                        {{-- URAIAN PEKERJAAN --}}
                        <table class="work-table"
                            style="font-size:11px; border:0.5px solid #777; width:100%;">

                            <thead>
                                <tr>
                                    <th colspan="2" class="section-title">
                                        URAIAN PEKERJAAN / RENCANA KERJA
                                    </th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr>
                                    <td colspan="2">
                                        {!! str_replace('&nbsp;', ' ', $lap_harian->instruksi_catatan ?? '') !!}
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                    </td>
                </tr>

                {{-- JUDUL ALAT DAN MATERIAL --}}
                <tr>
                    <td colspan="2"
                        style="border:0; padding-left:12px; padding-right:12px; padding-top:0;">

                        <table style="width:100%; border-collapse:collapse; table-layout:fixed;">
                            <tr>
                                <th style="width:50%; font-size:11px;">
                                    ALAT
                                </th>
                                <th style="width:50%; font-size:11px;">
                                    MATERIAL
                                </th>
                            </tr>
                        </table>

                    </td>
                </tr>

                {{-- HEADER KOLOM ALAT DAN MATERIAL --}}
                <tr>
                    <td colspan="2"
                        style="border:0; padding-left:12px; padding-right:12px;">

                        <table style="width:100%; border-collapse:collapse; table-layout:fixed;">
                            <tr>
                                <td style="width:50%; padding:0 2px 0 0;">

                                    <table class="detail-table"
                                        style="width:100%; border-collapse:collapse;">

                                        <colgroup>
                                            <col style="width:6%;">
                                            <col style="width:64%;">
                                            <col style="width:30%;">
                                        </colgroup>

                                        <thead>
                                            <tr style="font-size:11px;">
                                                <th>NO</th>
                                                <th>NAMA</th>
                                                <th>JUMLAH</th>
                                            </tr>
                                        </thead>

                                    </table>
                                </td>

                                <td style="width:50%; padding:0 0 0 2px;">

                                    <table class="detail-table"
                                        style="width:100%; border-collapse:collapse;">

                                        <colgroup>
                                            <col style="width:6%;">
                                            <col style="width:64%;">
                                            <col style="width:30%;">
                                        </colgroup>

                                        <thead>
                                            <tr style="font-size:11px;">
                                                <th>NO</th>
                                                <th>NAMA</th>
                                                <th>JUMLAH</th>
                                            </tr>
                                        </thead>

                                    </table>
                                </td>
                            </tr>
                        </table>

                    </td>
                </tr>

                {{-- DATA ALAT DAN MATERIAL --}}
                @for ($i = 0; $i < $totalRows; $i++)

                    @php
                    $alat=$alat_input[$i] ?? null;
                    $material=$material_input[$i] ?? null;
                    @endphp

                    <tr>
                    <td colspan="2"
                        style="border:0; padding-left:12px; padding-right:12px;">

                        <table style="width:100%; border-collapse:collapse; table-layout:fixed;">
                            <tr>

                                {{-- ALAT --}}
                                <td style="width:50%; padding:0 2px 0 0; vertical-align:top;">

                                    <table class="detail-table"
                                        style="width:100%; border-collapse:collapse;">

                                        <colgroup>
                                            <col style="width:6%;">
                                            <col style="width:64%;">
                                            <col style="width:30%;">
                                        </colgroup>

                                        <tbody>
                                            <tr style="font-size:11px;">

                                                <td style="border:0.5px solid #777; padding:3px; text-align:center;">
                                                    {{ $i + 1 }}
                                                </td>

                                                <td style="border:0.5px solid #777; padding:3px;">
                                                    {{ $alat ? ($alat->alat->nama ?? '-') : '' }}
                                                </td>

                                                <td style="border:0.5px solid #777; padding:3px;">
                                                    @if ($alat)
                                                    {{ $alat->jumlah }}
                                                    {{ $alat->unit->nama ?? '' }}
                                                    @endif
                                                </td>

                                            </tr>
                                        </tbody>

                                    </table>
                                </td>

                                {{-- MATERIAL --}}
                                <td style="width:50%; padding:0 0 0 2px; vertical-align:top;">

                                    <table class="detail-table"
                                        style="width:100%; border-collapse:collapse;">

                                        <colgroup>
                                            <col style="width:6%;">
                                            <col style="width:64%;">
                                            <col style="width:30%;">
                                        </colgroup>

                                        <tbody>
                                            <tr style="font-size:11px;">

                                                <td style="border:0.5px solid #777; padding:3px; text-align:center;">
                                                    {{ $i + 1 }}
                                                </td>

                                                <td style="border:0.5px solid #777; padding:3px;">
                                                    {{ $material ? ($material->material->nama ?? '-') : '' }}
                                                </td>

                                                <td style="border:0.5px solid #777; padding:3px;">
                                                    @if ($material)
                                                    {{ $material->jumlah }}
                                                    {{ $material->unit->nama ?? '' }}
                                                    @endif
                                                </td>

                                            </tr>
                                        </tbody>

                                    </table>
                                </td>

                            </tr>
                        </table>

                    </td>
                    </tr>

                    @endfor

                    {{-- KENDALA --}}
                    <tr>
                        <td colspan="2"
                            style="border:0; padding-left:12px; padding-right:12px; padding-top:5px;">

                            <table style="width:100%; border-collapse:collapse;">
                                <thead>
                                    <tr>
                                        <th style="height:10px; background:#e9edf2; text-align:center; border:1px solid #777; font-size:11px;">
                                            KENDALA / HAMBATAN
                                        </th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td style="height:5px; padding:1px; border:1px solid #777; vertical-align:top; font-size:11px;">
                                            {!! str_replace('&nbsp;', ' ', $lap_harian->kendala ?? '') !!}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                        </td>
                    </tr>

                    {{-- CATATAN PENGAWAS --}}
                    <tr>
                        <td colspan="2"
                            style="border:0; padding-left:12px; padding-right:12px; padding-top:5px;">

                            <table style="width:100%; border-collapse:collapse;">
                                <thead>
                                    <tr>
                                        <th style="height:10px; background:#e9edf2; text-align:center; border:1px solid #777; font-size:11px;">
                                            CATATAN PENGAWAS
                                        </th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td style="height:5px; padding:1px; border:1px solid #777; vertical-align:top; font-size:11px;">
                                            {!! str_replace('&nbsp;', ' ', $lap_harian->keterangan ?? '') !!}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                        </td>
                    </tr>

                    {{-- TANDA TANGAN --}}
                    <tr>
                        <td colspan="2"
                            style="border:0; padding-left:12px; padding-right:12px; padding-top:5px;">

                            <div class="page-break-avoid">

                                <table class="signature" style="width:100%;">
                                    <tr>

                                        <td style="font-size:11px;">
                                            Diketahui Oleh

                                            <div class="company">
                                                OWNER PROJECT<br>
                                                PT. MANDARA PRIMA NUSANTARA
                                            </div>

                                            <div class="sign-space"></div>
                                            <div class="sign-space"></div>

                                            <div class="person">ADRIANA NEYSA</div>
                                            <div class="position">Project Manager</div>
                                        </td>

                                        <td style="font-size:11px;">
                                            Disetujui Oleh

                                            <div class="company">
                                                PENYEDIA JASA<br>
                                                PT. USAHA RAYA ADIPURATAMA
                                            </div>

                                            <div class="sign-space"></div>
                                            <div class="sign-space"></div>

                                            <div class="person">ASPIYAN MACHYUS</div>
                                            <div class="position">Site Manager</div>
                                        </td>

                                        <td style="font-size:11px;">
                                            Dibuat Oleh

                                            <div class="company">
                                                SUPERVISI<br>
                                                PT. RPNP DESAIN HIJAU INDONESIA
                                            </div>

                                            <div class="sign-space"></div>
                                            <div class="sign-space"></div>

                                            <div class="person">SYAHRIL RAMADHAN, ST.</div>
                                            <div class="position">Team Leader</div>
                                        </td>

                                    </tr>
                                </table>

                            </div>

                        </td>
                    </tr>

            </tbody>
        </table>

    </div>

    {{-- HALAMAN DOKUMENTASI --}}
    @include('pdf.includes.hal2')

</body>

</html>