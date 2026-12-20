{{-- ========================================= --}}
{{-- FOTO LANDSCAPE: 2 FOTO PER HALAMAN --}}
{{-- ========================================= --}}

@foreach ($fotoPerHalaman as $fotoHalaman)
    <div class="page documentation-page" style="padding:8px 12px;">

        <!-- HEADER PERUSAHAAN -->
        <table class="company-header">
            <tr>
                <th style="font-size:11px;">
                    PEMBERI TUGAS<br>
                    <img src="{{ $logoPemberiTugas }}" style="width:150px; height:auto; margin-top:3px;" alt="">
                </th>

                <th style="font-size:11px;">
                    KONSULTAN PENGAWAS<br>
                    <img src="{{ $logoKonsultan }}" style="width:150px; height:auto; margin-top:3px;" alt="">
                </th>

                <th style="font-size:11px;">
                    KONTRAKTOR PELAKSANA<br>
                    <img src="{{ $logoKontraktor }}" style="width:150px; height:auto; margin-top:3px;" alt="">
                </th>
            </tr>
        </table>

        <!-- JUDUL -->
        <div class="title-header" style="font-size:11px;">
            <h2>PEKERJAAN PENGAWASAN KONSTRUKSI</h2>
            <p>BANGUNAN JEMBATAN SENGKUANG DAOK</p>
        </div>

        <!-- INFORMASI LAPORAN -->
        <table class="info-table" style="border:0.5px solid #777; text-align:center;">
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

        <!-- DOKUMENTASI LANDSCAPE -->
        <h2 style="font-size:16px; text-align:center; margin:8px 0;">
            DOKUMENTASI PEKERJAAN
        </h2>

        <table class="documentation-table"
            style="
        width:100%;
        height:420px;
        border:0.5px solid #777;
        border-collapse:collapse;
        text-align:center;
        table-layout:fixed;
    ">

            @foreach ($fotoHalaman as $foto)
                <tr>
                    <td
                        style="
                height:300px;
                padding:3px;
                text-align:center;
                vertical-align:middle;
            ">
                        <img src="{{ $foto->foto_pdf }}"
                            style="
                        width:100%;
                        height:295px;
                        object-fit:contain;
                    ">
                    </td>
                </tr>
            @endforeach

        </table>
    </div>
@endforeach


{{-- ========================================= --}}
{{-- FOTO PORTRAIT: 1 FOTO PER HALAMAN --}}
{{-- ========================================= --}}

@if ($fotoPortrait->isNotEmpty())

    @foreach ($fotoPortrait as $foto)
        <div class="page documentation-page" style="padding:8px 12px; page-break-before:always;">

            <!-- HEADER PERUSAHAAN -->
            <table class="company-header">
                <tr>
                    <th style="font-size:11px;">
                        PEMBERI TUGAS<br>
                        <img src="{{ $logoPemberiTugas }}" style="width:150px; height:auto; margin-top:3px;"
                            alt="">
                    </th>

                    <th style="font-size:11px;">
                        KONSULTAN PENGAWAS<br>
                        <img src="{{ $logoKonsultan }}" style="width:150px; height:auto; margin-top:3px;"
                            alt="">
                    </th>

                    <th style="font-size:11px;">
                        KONTRAKTOR PELAKSANA<br>
                        <img src="{{ $logoKontraktor }}" style="width:150px; height:auto; margin-top:3px;"
                            alt="">
                    </th>
                </tr>
            </table>

            <!-- JUDUL -->
            <div class="title-header" style="font-size:11px;">
                <h2>PEKERJAAN PENGAWASAN KONSTRUKSI</h2>
                <p>BANGUNAN JEMBATAN SENGKUANG DAOK</p>
            </div>

            <!-- INFORMASI LAPORAN -->
            <table class="info-table" style="border:0.5px solid #777; text-align:center;">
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

            <!-- DOKUMENTASI PORTRAIT -->
            <h2 style="font-size:16px; text-align:center; margin:8px 0;">
                DOKUMENTASI PEKERJAAN
            </h2>

            <table class="documentation-table" style="width:100%; border:0.5px solid #777; text-align:center;">
                <tr>
                    <td style="padding:5px;">
                        <img src="{{ $foto->foto_pdf }}"
                            style="
                                width:auto;
                                height:auto;
                                max-width:90%;
                                max-height:430px;
                                object-fit:contain;
                            ">
                    </td>
                </tr>
            </table>

        </div>
    @endforeach

@endif
