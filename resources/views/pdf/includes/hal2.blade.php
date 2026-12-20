@foreach ($fotoPerHalaman as $fotoHalaman)
    <div class="page documentation-page"
        style="padding-left:12px; padding-right:12px; padding-top:8px; padding-bottom:8px;">

        <!-- HEADER PERUSAHAAN -->
        <table class="company-header">
            <tr>
                <th style="font-size:11px;">
                    PEMBERI TUGAS
                    <br style="margin-bottom: 12px;">

                    <img src="{{ public_path('assets/images/logos/mpn2.png') }}"
                        style="width:150px; height:auto; margin-top:3px;" alt="Logo Pemberi Tugas">
                    {{-- <strong>PT. Mandara Prima Nusantara</strong> --}}
                </th>

                <th style="font-size:11px;">
                    KONSULTAN PENGAWAS
                    <br style="">
                    {{-- <img src="{{ public_path('assets/images/logos/rpnp2.png') }}"
                                            style="width:150px; height:auto; display:block; margin:auto;"
                                            alt="Logo Pemberi Tugas"> --}}
                    <img src="{{ public_path('assets/images/logos/rpnpfix.jpeg') }}"
                        style="width:150px; height:auto; margin-top:3px;   " alt="Logo Pemberi Tugas">
                    {{-- <strong>PT. RPNP Desain Hijau Indonesia</strong> --}}
                </th>

                <th style="font-size:11px;">
                    KONTRAKTOR PELAKSANA

                    <img src="{{ public_path('assets/images/logos/ura.jpeg') }}"
                        style="width:150px; height:auto; display:block; margin-top:3px;" alt="Logo Pemberi Tugas">
                    {{-- <strong>PT. Usaha Raya Adipuratama</strong> --}}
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

        <!-- URAIAN PEKERJAAN -->
        {{-- DOKUMENTASI FOTO --}}
        <table class="documentation-table" style="border: 0.5px solid #777; text-align:center; ">

            <h2 style="font-size: 16px; font-weight: bold; margin-top: 8px; margin-bottom: 8px;">DOKUMENTASI
                PEKERJAAN</h2>
            @foreach ($fotoHalaman as $foto)
                <tr>
                    <td>
                        @if ($foto->foto_pdf)
                            <img src="{{ $foto->foto_pdf }}" class="documentation-image"
                                style="width: 90%; max-width: 100%; height: auto; margin-bottom: 4px;">
                        @endif
                    </td>
                </tr>
            @endforeach
        </table>

    </div>
@endforeach
