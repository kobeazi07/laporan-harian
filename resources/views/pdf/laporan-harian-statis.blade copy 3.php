<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Harian Pekerjaan Konstruksi</title>

    @include('pdf.includes.style')
</head>

<body>
    <div class="page-info">
        <table class="page-info-table">
            <thead>
                <tr>
                    <td>
                        <div class="pdf-header"
                            style="padding-left:12px; padding-right:12px; padding-top:8px; padding-bottom:8px;">
                            <!-- HEADER PERUSAHAAN -->
                            <table class="company-header">
                                <tr>
                                    <th style="font-size: 11px;">
                                        PEMBERI TUGAS
                                        <strong>PT. Mandara Prima Nusantara</strong>
                                    </th>
                                    <th style="font-size: 11px;">
                                        KONSULTAN PENGAWAS
                                        <strong>PT. RPNP Desain Hijau Indonesia</strong>
                                    </th>
                                    <th style="font-size: 11px;">
                                        KONTRAKTOR PELAKSANA
                                        <strong>PT. Usaha Raya Adipuratama</strong>
                                    </th>
                                </tr>
                            </table>

                            <!-- JUDUL -->
                            <div class="title-header" style="font-size: 11px;">
                                <h2>PEKERJAAN PENGAWASAN KONSTRUKSI</h2>
                                <p>BANGUNAN JEMBATAN SENGKUANG DAOK</p>
                            </div>

                            <!-- INFORMASI LAPORAN -->
                            <table class="info-table" style="border:0.5px solid #777;  text-align:center;">
                                <tr>
                                    <td width="8%" class="info-label" style="font-size: 11px;">TANGGAL</td>
                                    <td width="38%" style="font-size: 11px;">
                                        {{ \Carbon\Carbon::parse($lap_harian->tanggal)->locale('id')->translatedFormat('l, d F Y') }}
                                    </td>

                                    <td width="12%" class="info-label" style="font-size: 11px;">MANPOWER</td>
                                    <td width="17%" style="font-size: 11px;">
                                        {{ $lap_harian->jumlah_man_power }} orang
                                    </td>

                                    <td width="9%" class="info-label" style="font-size: 11px;">CUACA</td>
                                    <td width="16%" style="font-size: 8px;">
                                        @php
                                            $cuacaOptions = [
                                                1 => 'Cerah',
                                                2 => 'Hujan',
                                                3 => 'Gerimis',
                                            ];
                                        @endphp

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
        </table>

        <div class="page" style="padding-left:12px; padding-right:12px; padding-top:8px; padding-bottom:8px;">


            <div class="pdf-content">
                <!-- URAIAN PEKERJAAN -->
                <table class="work-table" style="font-size: 11px; border: 0.5px solid #777;">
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

                <!-- ALAT, MATERIAL, KENDALA DAN CATATAN -->
                <table class="main-layout">
                    <colgroup>
                        <col width="100%">
                        <col width="100%">
                    </colgroup>

                    <tbody>
                        <tr>
                            <table class="left-inner-table">
                                <colgroup>
                                    <col width="50%">
                                    <col width="50%">
                                </colgroup>

                                <tbody>
                                    <tr>
                                        <td class="inner-column" style="font-size:11px; ">
                                            <table class="detail-table">
                                                <colgroup>
                                                    <col style="width:6%;">
                                                    <col style="width:64%;">
                                                    <col style="width:30%;">
                                                </colgroup>

                                                <thead>
                                                    <tr>
                                                        <th colspan="3">ALAT</th>
                                                    </tr>
                                                    <tr style="font-size:11px;">
                                                        <th>NO</th>
                                                        <th>NAMA</th>
                                                        <th>JUMLAH</th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    @for ($i = 0; $i < $totalRows; $i++)
                                                        @php
                                                            $item = $alat_input[$i] ?? null;
                                                        @endphp

                                                        <tr style="font-size:11px;">
                                                            <td
                                                                style="border:0.5px solid #777; padding:3px; text-align:center;">
                                                                {{ $i + 1 }}
                                                            </td>
                                                            <td style="border:0.5px solid #777; padding:3px;">
                                                                {{ $item ? $item->alat->nama ?? '-' : '' }}
                                                            </td>
                                                            <td style="border:0.5px solid #777; padding:3px;">
                                                                @if ($item)
                                                                    {{ $item->jumlah }}
                                                                    {{ $item->unit->nama ?? '' }}
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endfor
                                                </tbody>
                                            </table>
                                        </td>
                                        <td class="inner-column" style="font-size:11px;">
                                            <table class="detail-table">
                                                <colgroup>
                                                    <col style="width:6%;">
                                                    <col style="width:64%;">
                                                    <col style="width:30%;">
                                                </colgroup>

                                                <thead>
                                                    <tr>
                                                        <th colspan="3">MATERIAL</th>
                                                    </tr>
                                                    <tr style="font-size:11px;">
                                                        <th>NO</th>
                                                        <th>NAMA</th>
                                                        <th>JUMLAH</th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    @for ($i = 0; $i < $totalRows; $i++)
                                                        @php
                                                            $item = $material_input[$i] ?? null;
                                                        @endphp

                                                        <tr style="font-size:11px;">
                                                            <td
                                                                style="border:0.5px solid #777; padding:3px; text-align:center;">
                                                                {{ $i + 1 }}
                                                            </td>
                                                            <td style="border:0.5px solid #777; padding:3px;">
                                                                {{ $item ? $item->material->nama ?? '-' : '' }}
                                                            </td>
                                                            <td style="border:0.5px solid #777; padding:3px;">
                                                                @if ($item)
                                                                    {{ $item->jumlah }}
                                                                    {{ $item->unit->nama ?? '' }}
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endfor
                                                </tbody>
                                            </table>
                                        </td>
                                    </tr>
                                    {{-- <tr>

                                </tr> --}}
                                </tbody>
                            </table>
                            <!-- SISI KIRI: ALAT DAN MATERIAL -->


                            <!-- SISI KANAN: KENDALA DAN CATATAN -->
                            {{-- <td class="right-layout" style="padding: 0 !important;  vertical-align: top;">

                      

                    </td> --}}

                        </tr>
                        <tr>
                            <table width="100%" style="width:100%; border-collapse:collapse; table-layout:fixed;">

                                <tbody>
                                    <!-- KENDALA -->
                                    <tr>
                                        <td style="border:0 !important; padding:0 !important;">
                                            <table width="100%" style="width:100%; border-collapse:collapse;">
                                                <thead>
                                                    <tr>
                                                        <th
                                                            style="height:10px; background:#e9edf2; text-align:center; border:1px solid #777; font-size: 11px;">
                                                            KENDALA / HAMBATAN
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td
                                                            style="height:5px; padding:1px; border:1px solid #777; vertical-align:top; font-size: 11px;">
                                                            {!! str_replace('&nbsp;', ' ', $lap_harian->kendala ?? '') !!}
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                    </tr>

                                    {{-- <!-- CATATAN PENGAWAS -->
                            <tr>
                                <td style="border:0 !important; padding:0 !important;">

                                </td>
                            </tr> --}}
                                </tbody>

                            </table>
                        </tr>
                    </tbody>
                </table>
                <!-- CATATAN PENGAWAS DAN TANDA TANGAN -->
                <div class="page-break-avoid">

                    <!-- CATATAN PENGAWAS -->
                    <table width="100%" style="width:100%; border-collapse:collapse;">
                        <thead>
                            <tr>
                                <th
                                    style="height:10px; background:#e9edf2; text-align:center; border:1px solid #777; font-size:11px;">
                                    CATATAN PENGAWAS
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td
                                    style="height:5px; padding:1px; border:1px solid #777; vertical-align:top; font-size:11px;">
                                    {!! str_replace('&nbsp;', ' ', $lap_harian->keterangan ?? '') !!}
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- TANDA TANGAN -->
                    <table class="signature">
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
            </div>
        </div>
    </div>


    <!-- HALAMAN DOKUMENTASI -->
    @include('pdf.includes.hal2')

</body>

</html>
