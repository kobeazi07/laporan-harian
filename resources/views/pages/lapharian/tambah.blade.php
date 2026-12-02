@extends('layouts.index')

@section('konten')
    <style>
        @media (max-width: 767.98px) {
            .mobile-mb-3 {
                margin-bottom: 1rem !important;
            }
        }
    </style>

    <div class="row form-input">
        <div class="body-wrapper-inner">
            <div class="">
                <div class="">
                    <div class="card-body">
                        <div class="row align-items-center mb-4">
                            <div class="col">
                                <a href="{{ route('HalamanAdminlapharian', $project_id) }}" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i>
                                    Kembali
                                </a>
                            </div>
                            <div class="col-auto">
                                <h5 class="card-title fw-semibold mb-0">
                                    Tambah Laporan Harian
                                </h5>
                            </div>


                        </div>
                        <div class="card">
                            <div class="card-body">
                                <form class="formlapharian" id="formlapharian">
                                    @csrf
                                    <div class="row">

                                        <div class="col-md-3">
                                            <input type="hidden" name="project_id" value="{{ $project_id }}"
                                                id="nomor" class="form-control">
                                            <div class="mb-3">
                                                <label for="" class="form-label">Tanggal</label>
                                                <input type="date" class="form-control" id="date" name="tanggal">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="mb-3">
                                                <label for="" class="form-label">Jumlah Pekerja</label>
                                                <input type="number" name="jumlah_man_power" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="row align-items-end">
                                                <div class="col-8">
                                                    <div class="mb-3">
                                                        <label class="form-label">Tambah Alat</label>
                                                        <input type="text" name="nama_alat" id="nama_alat"
                                                            class="form-control" placeholder="Masukkan nama alat">
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="mb-3">
                                                        <button type="button" class="btn btn-primary w-100"
                                                            onclick="simpanAlat()">
                                                            <i class="bi bi-floppy-fill"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="row align-items-end">
                                                <div class="col-8">
                                                    <div class="mb-3">
                                                        <label class="form-label">Tambah Material</label>
                                                        <input type="text" name="nama_material" id="nama_material"
                                                            class="form-control" placeholder="Masukkan nama material">
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="mb-3">
                                                        <button type="button" class="btn btn-primary w-100"
                                                            onclick="simpanMaterial()">
                                                            <i class="bi bi-floppy-fill"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">

                                        <div class="col-md-6 mb-5">
                                            <div class="row ">
                                                <div class="col-md-7 col-12">
                                                    <h5 class="fw-bold">Alat yang digunakan</h5>
                                                </div>

                                            </div>
                                            <div class="row mt-3">
                                                <div id ="akerja-container"></div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6"></div>
                                                <div class="col-md-6 col-12">
                                                    <button type="button" class="btn btn-primary float-end"
                                                        onclick="addak()">Tambah +</button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="row">
                                                <div class="col-md-7 col-12">
                                                    <h5 class="fw-bold">Material yang digunakan</h5>
                                                </div>

                                            </div>
                                            <div class="row mt-3">
                                                <div id ="mkerja-container"></div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-6"></div>
                                                <div class="col-lg-6 col-12 ">
                                                    <button type="button" class="btn btn-primary float-end"
                                                        onclick="addmk()">Tambah +</button>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <hr class="mt-3 mb-3">
                                    <div class="row">


                                        <div class="col-md-3">
                                            <div class="row">
                                                <div class="col-md-12 col-12">
                                                    <h5 class="fw-bold">Keadaan Cuaca</h5>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label for="" class="form-label">Pagi</label>
                                                <select id="cuaca_pagi" name="cuaca_pagi"
                                                    class="form-select select2-pagi" required>
                                                    <option value=""></option>
                                                    <option value="1">Cerah</option>
                                                    <option value="2">Hujan</option>
                                                    <option value="3">Mendung</option>
                                                    <option value="4">Gerimis</option>
                                                    <option value="5">Berawan</option>

                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label for="" class="form-label">Siang</label>
                                                <select id="cuaca_siang" name="cuaca_siang"
                                                    class="form-select select2-siang" required>
                                                    <option value=""></option>
                                                    <option value="1">Cerah</option>
                                                    <option value="2">Hujan</option>
                                                    <option value="3">Mendung</option>
                                                    <option value="4">Gerimis</option>
                                                    <option value="5">Berawan</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label for="" class="form-label">Sore</label>
                                                <select id="cuaca_sore" name="cuaca_sore"
                                                    class="form-select select2-sore" required>
                                                    <option value=""></option>
                                                    <option value="1">Cerah</option>
                                                    <option value="2">Hujan</option>
                                                    <option value="3">Mendung</option>
                                                    <option value="4">Gerimis</option>
                                                    <option value="5">Berawan</option>
                                                </select>
                                            </div>

                                        </div>
                                        <div class="col-lg-8">
                                            <div class="mb-3">
                                                <label class="form-label">Uraian Pekerjaan / Rencana Kerja</label>

                                                <div id="ic-editor"></div>
                                                <input type="hidden" name="ic" id="ic">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label class="form-label">Catatan Pengawas</label>

                                                <div id="keta-editor"></div>
                                                <input type="hidden" name="keta" id="keta">
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label class="form-label">Kendala</label>

                                                <div id="kendala-editor"></div>
                                                <input type="hidden" name="kendala" id="kendala">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-5 justify-content-end">
                                        <button type="submit" class="btn btn-primary w-50"
                                            id="btnSavelapharian">Submit</button>
                                    </div>

                                </form>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        function simpanAlat() {
            $.ajax({
                url: "{{ route('lap-harian.simpan-alat') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    nama_alat: $('#nama_alat').val()
                },
                success: function(response) {

                    // Masukkan data baru ke variabel
                    AlatWorkData.push({
                        id: response.id,
                        nama: response.nama
                    });

                    // Tambahkan opsi ke semua dropdown alat
                    $('.select-alat').each(function() {
                        let option = new Option(
                            response.nama,
                            response.id,
                            false,
                            false
                        );

                        $(this).append(option).trigger('change');
                    });

                    $('#nama_alat').val('');

                    Swal.fire('Berhasil', response.message, 'success');
                },
                error: function(xhr) {
                    Swal.fire('Gagal', xhr.responseJSON?.message || 'Gagal menyimpan alat', 'error');
                }
            });
        }

        function simpanMaterial() {

            $.ajax({
                url: "{{ route('lap-harian.simpan-material') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    nama_material: $('#nama_material').val()
                },

                success: function(response) {

                    // Update array Material
                    MaterialWorkData.push({
                        id: response.id,
                        nama: response.nama
                    });

                    // Update semua dropdown Material
                    $('.select-material').each(function() {

                        let option = new Option(
                            response.nama,
                            response.id,
                            false,
                            false
                        );

                        $(this).append(option).trigger('change');
                    });

                    // Kosongkan input nama material
                    $('#nama_material').val('');

                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.message,
                        timer: 1500,
                        showConfirmButton: false
                    });
                },

                error: function(xhr) {
                    Swal.fire(
                        'Gagal',
                        xhr.responseJSON?.message || 'Gagal menyimpan material',
                        'error'
                    );
                }
            });
        }
    </script>

    <script>
        // ddate
        document.addEventListener('DOMContentLoaded', function() {
            const dateInput = document.getElementById('date');

            if (!dateInput.value) {
                const today = new Date();
                const year = today.getFullYear();
                const month = String(today.getMonth() + 1).padStart(2, '0');
                const day = String(today.getDate()).padStart(2, '0');

                dateInput.value = `${year}-${month}-${day}`;
            }
        });
        //akhir date 
        $(document).ready(function() {

            $('#exampleModal').on('shown.bs.modal', function() {
                const $modal = $(this);

                $modal.find('#formproject .select2').each(function() {
                    const $select = $(this);

                    if ($select.hasClass('select2-hidden-accessible')) {
                        $select.select2('destroy');
                    }

                    $select.select2({
                        width: '100%',
                        placeholder: 'Pilih atau cari data...',
                        allowClear: true,
                        dropdownParent: $modal,
                        minimumResultsForSearch: 0
                    });
                });

                console.log('Select2 modal tambah siap');
            });

            document.addEventListener('shown.bs.modal', function(event) {
                const modalElement = event.target;

                if (!modalElement.id.startsWith('Edit-')) {
                    return;
                }

                const $modal = $(modalElement);

                $modal.find('.editformproject select.select2').each(function() {
                    const $select = $(this);

                    if ($select.hasClass('select2-hidden-accessible')) {
                        return;
                    }

                    $select.select2({
                        width: '100%',
                        placeholder: 'Pilih atau cari data...',
                        allowClear: true,
                        dropdownParent: $modal,
                        minimumResultsForSearch: 0
                    });
                });

                console.log('Select2 modal edit siap:', modalElement.id);
            });

        });

        // Data Scope Work Controller
        const scopeWorkData = @json($scope_work);

        function addkp() {
            const uniqueId = Date.now();

            let options = '<option value=""></option>';

            scopeWorkData.forEach(function(item) {
                options += `
                <option value="${item.id}">
                    ${item.nama} (${item.kode})
                </option>
            `;
            });

            const html = `
            <div class="d-flex align-items-start gap-2 mb-3 input-group" id="kp-${uniqueId}">
                <div class="flex-grow-1">
                    <select name="sow_id[]"
                            class="form-select select2-scope"
                            required>
                        ${options}
                    </select>
                </div>
                <button type="button"
                        class="btn btn-danger flex-shrink-0"
                        onclick="removeInput('${uniqueId}')">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash-fill" viewBox="0 0 16 16">
                        <path d="M2.5 1a1 1 0 0 0-1 1v1a1 1 0 0 0 1 1H3v9a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V4h.5a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H10a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1zm3 4a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 .5-.5M8 5a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7A.5.5 0 0 1 8 5m3 .5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 1 0"/>
                    </svg>
                </button>
            </div>
        `;

            const container = document.getElementById('kpekerjaan-container');
            container.insertAdjacentHTML('beforeend', html);

            // Inisialisasi Select2 pada dropdown yang baru ditambahkan
            $(`#kp-${uniqueId} .select2-scope`).select2({
                width: '100%',
                placeholder: 'Cari Scope Work...',
                allowClear: true,
                minimumResultsForSearch: 0
            });
        }

        function removeInput(id) {
            document.getElementById(`kp-${id}`).remove();
        }

        // Tipe Pekerjaan
        const TypeWorkData = @json($type_work);

        function addtp() {
            const uniqueId = Date.now();

            let options = '<option value=""></option>';

            TypeWorkData.forEach(function(item) {
                options += `
                <option value="${item.id}">
                    ${item.nama} (${item.kode})
                </option>
            `;
            });

            const html = `
            <div class="d-flex align-items-start gap-2 mb-3 input-group" id="tp-${uniqueId}">
                <div class="flex-grow-1">
                    <select name="type_work_id[]"
                            class="form-select select2-type"
                            required>
                        ${options}
                    </select>
                </div>
                <button type="button"
                        class="btn btn-danger flex-shrink-0"
                       onclick="removeTP('${uniqueId}')"  title="Hapus Type Work">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash-fill" viewBox="0 0 16 16">
                        <path d="M2.5 1a1 1 0 0 0-1 1v1a1 1 0 0 0 1 1H3v9a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V4h.5a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H10a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1zm3 4a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 .5-.5M8 5a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7A.5.5 0 0 1 8 5m3 .5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 1 0"/>
                    </svg>
                </button>
            </div>
        `;

            const container = document.getElementById('tpekerjaan-container');
            container.insertAdjacentHTML('beforeend', html);

            // Inisialisasi Select2 pada dropdown yang baru ditambahkan
            $(`#tp-${uniqueId} .select2-type`).select2({
                width: '100%',
                placeholder: 'Cari Type Work...',
                allowClear: true,
                minimumResultsForSearch: 0
            });

        }

        function removeTP(id) {
            const element = document.getElementById(`tp-${id}`);

            if (element) {
                $(element).find('.select2-type').select2('destroy');
                element.remove();
            }
        }

        // tenaga kerja
        const TenagaKerjaData = @json($tenaga_kerja);

        function addtk() {
            const uniqueId = Date.now();

            let options = '<option value=""></option>';

            TenagaKerjaData.forEach(function(item) {
                options += `
                <option value="${item.id}">
                    ${item.jabatan}
                </option>
            `;
            });

            const html = `
           <div class="d-flex align-items-end gap-2 mb-3" id="tk-${uniqueId}">

                <!-- Kolom 1: Tenaga Kerja -->
                <div style="flex: 2;">
                    <label class="form-label">Tenaga Kerja</label>
                    <select name="tenaga_kerja_id[]"
                            class="form-select select2-type"
                            required>
                        ${options}
                    </select>
                </div>

                <!-- Kolom 2: Jumlah -->
                <div style="flex: 1;margin-bottom:10px;">
                    <label class="form-label">Jumlah</label>
                    <input type="number"
                        name="jumlah_tenaga_kerja[]"
                        class="form-control"
                        placeholder="Jumlah"
                        min="1"
                        required>
                </div>

                <!-- Kolom 3: Hapus -->
                <div class="flex-shrink-0">
                    <button type="button"
                            class="btn btn-danger"
                            onclick="removeTK('${uniqueId}')"
                            title="Hapus Tenaga Kerja">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash-fill" viewBox="0 0 16 16">
                            <path d="M2.5 1a1 1 0 0 0-1 1v1a1 1 0 0 0 1 1H3v9a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V4h.5a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H10a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1zm3 4a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 .5-.5M8 5a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7A.5.5 0 0 1 8 5m3 .5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 1 0"/>
                            </svg>
                    </button>
                </div>

            </div>
        `;

            const container = document.getElementById('tkerja-container');
            container.insertAdjacentHTML('beforeend', html);

            // Inisialisasi Select2 pada dropdown yang baru ditambahkan
            $(`#tk-${uniqueId} .select2-type`).select2({
                width: '100%',
                placeholder: 'Cari Tenaga Kerja...',
                allowClear: true,
                minimumResultsForSearch: 0
            });

        }

        function removeTK(id) {
            const element = document.getElementById(`tk-${id}`);

            if (element) {
                $(element).find('.select2-type').select2('destroy');
                element.remove();
            }
        }

        let AlatWorkData = @json($alat);
        const Unit = @json($unit);

        function addak() {
            const uniqueId = Date.now();

            // Dropdown Alat
            let options = '<option value=""></option>';

            AlatWorkData.forEach(function(item) {
                options += `
            <option value="${item.id}">
                ${item.nama}
                
            </option>
        `;
            });

            // Dropdown Unit
            let optionsu = '<option value=""></option>';

            Unit.forEach(function(itemu) {
                optionsu += `
            <option value="${itemu.id}">
                ${itemu.kode}
            </option>
        `;
            });

            const html = `
        <div class="row mb-3 align-items-end"
            id="ak-${uniqueId}">

            <!-- Kolom Alat -->
            <div class="col-md-5">
                <label class="form-label">Alat</label>
                <select name="alat_id[]"
                    class="form-select select2-type select-alat"
                    required>
                    ${options}
                </select>
            </div>

            <!-- Kolom Unit -->
            <div class="col-md-3">
                <label class="form-label">Unit</label>
                <select name="unit_id_alat[]"
                    class="form-select select2-type"
                    required>
                    ${optionsu}
                </select>
            </div>

            <!-- Kolom Jumlah -->
            <div class="col-md-2 mobile-mb-3 " style="margin-bottom: 0;">
                <label class="form-label">Jumlah</label>
                <input type="number"
                    name="jumlah_alat[]"
                    class="form-control"
                    placeholder="Jumlah"
                    min="1"
                    required>
            </div>

            <!-- Tombol Hapus -->
            <div class="col-md-2">
                <button type="button"
                    class="btn btn-danger w-100"
                    onclick="removeAK('${uniqueId}')"
                    title="Hapus Alat">
                    <i class="bi bi-trash-fill"></i>
                </button>
            </div>

        </div>
    `;

            const container = document.getElementById('akerja-container');

            container.insertAdjacentHTML('beforeend', html);

            // Inisialisasi Select2
            $(`#ak-${uniqueId} .select2-type`).select2({
                width: '100%',
                placeholder: 'Pilih data...',
                allowClear: true,
                minimumResultsForSearch: 0
            });
        }

        function removeAK(id) {
            const element = document.getElementById(`ak-${id}`);

            if (element) {
                $(element).find('.select2-type').select2('destroy');
                element.remove();
            }
        }

        // material
        let MaterialWorkData = @json($material);
        // const Unit = @json($unit);

        function addmk() {
            const uniqueId = Date.now();

            // Dropdown Material
            let options = '<option value=""></option>';

            MaterialWorkData.forEach(function(item) {
                options += `
            <option value="${item.id}">
                ${item.nama}
            </option>
        `;
            });

            // Dropdown Unit
            let optionsu = '<option value=""></option>';

            Unit.forEach(function(itemu) {
                optionsu += `
            <option value="${itemu.id}">
                ${itemu.kode}
            </option>
        `;
            });

            const html = `
        <div class="row mb-3 align-items-end"
            id="mk-${uniqueId}">

            <!-- Kolom Material -->
            <div class="col-md-5">
                <label class="form-label">Material</label>
                <select name="material_id[]"
                    class="form-select select2-type select-material"
                    required>
                    ${options}
                </select>
            </div>

            <!-- Kolom Unit -->
            <div class="col-md-3">
                <label class="form-label">Unit</label>
                <select name="unit_id_material[]"
                    class="form-select select2-type"
                    required>
                    ${optionsu}
                </select>
            </div>

            <!-- Kolom Jumlah -->
            <div class="col-md-2 mobile-mb-3 " style="margin-bottom: 0;">
                <label class="form-label">Jumlah</label>
                <input type="number"
                    name="jumlah_material[]"
                    class="form-control"
                    placeholder="Jumlah"
                    min="1"
                    required>
            </div>

            <!-- Tombol Hapus -->
            <div class="col-md-2">
                <button type="button"
                    class="btn btn-danger w-100"
                    onclick="removeMK('${uniqueId}')"
                    title="Hapus Material">
                    <i class="bi bi-trash-fill"></i>
                </button>
            </div>

        </div>
    `;

            const container = document.getElementById('mkerja-container');

            container.insertAdjacentHTML('beforeend', html);

            // Inisialisasi Select2
            $(`#mk-${uniqueId} .select2-type`).select2({
                width: '100%',
                placeholder: 'Pilih data...',
                allowClear: true,
                minimumResultsForSearch: 0
            });
        }

        function removeMK(id) {
            const element = document.getElementById(`mk-${id}`);

            if (element) {
                $(element).find('.select2-type').select2('destroy');
                element.remove();
            }
        }

        // keterangan_tambahan
        // const Unit = @json($unit);

        function addkt() {
            const uniqueId = Date.now();

            const html = `
            <div class="row mb-3 align-items-end" id="kt-${uniqueId}">

                <!-- Kolom Alat -->
                <div class="col-md-10">
                    <textarea name="remarko[]"
                        class="form-control"
                        rows="3"
                        placeholder="Masukkan keterangan ..."
                        required></textarea>
                </div>

                <!-- Tombol Hapus -->
                <div class="flex-shrink-0">
                    <button type="button"
                            class="btn btn-danger"
                            onclick="removeKT('${uniqueId}')"
                            title="Hapus Alat">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash-fill" viewBox="0 0 16 16">
                            <path d="M2.5 1a1 1 0 0 0-1 1v1a1 1 0 0 0 1 1H3v9a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V4h.5a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H10a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1zm3 4a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 .5-.5M8 5a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7A.5.5 0 0 1 8 5m3 .5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 1 0"/>
                        </svg>
                    </button>
                </div>

            </div>
        `;

            const container = document.getElementById('ktambahan-container');
            container.insertAdjacentHTML('beforeend', html);

            // Inisialisasi Select2 pada dropdown yang baru ditambahkan
            $(`#kt-${uniqueId} .select2-type`).select2({
                width: '100%',
                placeholder: 'Cari Type Work...',
                allowClear: true,
                minimumResultsForSearch: 0
            });

        }

        function removeKT(id) {
            const element = document.getElementById(`kt-${id}`);

            if (element) {
                $(element).find('.select2-type').select2('destroy');
                element.remove();
            }
        }
        // secet cuaca
        $(document).ready(function() {
            $('#formlapharian .select2-pagi').select2({
                width: '100%',
                placeholder: 'Pilih atau cari data...',
                allowClear: true,
                minimumResultsForSearch: 0
            });
        });
        $(document).ready(function() {
            $('#formlapharian .select2-siang').select2({
                width: '100%',
                placeholder: 'Pilih atau cari data...',
                allowClear: true,
                minimumResultsForSearch: 0
            });
        });
        $(document).ready(function() {
            $('#formlapharian .select2-sore').select2({
                width: '100%',
                placeholder: 'Pilih atau cari data...',
                allowClear: true,
                minimumResultsForSearch: 0
            });
        });
        $(document).ready(function() {
            $('#formlapharian .select2-malam').select2({
                width: '100%',
                placeholder: 'Pilih atau cari data...',
                allowClear: true,
                minimumResultsForSearch: 0
            });
        });

        // ckeditor
        // document.addEventListener("DOMContentLoaded", function() {
        //     CKEDITOR.replace('keta');
        // });
        // document.addEventListener("DOMContentLoaded", function() {
        //     CKEDITOR.replace('ic');
        // });
        // akhir ckeditor


        // ajax
        document.addEventListener('change', function(e) {
            if (e.target.classList.contains('custom-file-input')) {
                e.target.nextElementSibling.innerText = e.target.files[0].name;
            }
        });
        // $('#btnSavelapharian').on('click', function() {
        //     e.preventDefault();
        //     let form = document.getElementById('formlapharian');

        //     if (!form.checkValidity()) {
        //         form.reportValidity();
        //         return;
        //     }
        //     let formData = new FormData(form);
        //     $.ajax({
        //         url: "{{ route('Tambah_lapharian') }}",
        //         type: "POST",
        //         data: formData,
        //         processData: false,
        //         contentType: false,

        //         beforeSend: function() {
        //             $('#btnSaveproject')
        //                 .prop('disabled', true)
        //                 .text('Menyimpan...');
        //         },

        //         success: function(res) {
        //             Swal.fire({
        //                 icon: 'success',
        //                 title: 'Berhasil',
        //                 text: 'project berhasil ditambahkan',
        //                 timer: 2000,
        //                 showConfirmButton: false
        //             }).then(() => {
        //                 location.reload();
        //             });
        //         },

        //         error: function(xhr) {
        //             let pesan = 'Terjadi kesalahan';

        //             if (xhr.status === 422) {
        //                 let errors = xhr.responseJSON.errors;
        //                 pesan = '';
        //                 for (let key in errors) {
        //                     pesan += `• ${errors[key][0]}<br>`;
        //                 }
        //             }

        //             Swal.fire({
        //                 icon: 'error',
        //                 title: 'Gagal',
        //                 html: pesan
        //             });
        //         },

        //         complete: function() {
        //             $('#btnSaveproject')
        //                 .prop('disabled', false)
        //                 .text('Simpanproject');
        //         }
        //     });
        // });
        // quil editor
        const quillKeterangan = new Quill('#keta-editor', {
            theme: 'snow',
            placeholder: 'Masukkan keterangan...',
            modules: {
                toolbar: [
                    ['bold', 'italic', 'underline'],
                    [{
                        list: 'ordered'
                    }, {
                        list: 'bullet'
                    }],
                    [{
                        align: []
                    }],
                    ['link', 'clean']
                ]
            }
        });
        const quillKendala = new Quill('#kendala-editor', {
            theme: 'snow',
            placeholder: 'Masukkan keterangan...',
            modules: {
                toolbar: [
                    ['bold', 'italic', 'underline'],
                    [{
                        list: 'ordered'
                    }, {
                        list: 'bullet'
                    }],
                    [{
                        align: []
                    }],
                    ['link', 'clean']
                ]
            }
        });
        const quillInstruksi = new Quill('#ic-editor', {
            theme: 'snow',
            placeholder: 'Masukkan instruksi atau catatan...',
            modules: {
                toolbar: [
                    ['bold', 'italic', 'underline'],
                    [{
                        list: 'ordered'
                    }, {
                        list: 'bullet'
                    }],
                    [{
                        align: []
                    }],
                    ['link', 'clean']
                ]
            }
        });
        // akhir quil editor

        $('#btnSavelapharian').on('click', function(e) {
            e.preventDefault();

            let form = document.getElementById('formlapharian');

            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            let formData = new FormData(form);
            // let keta = 'keta';
            // let ic = 'ic';
            formData.set('keta', quillKeterangan.root.innerHTML);
            formData.set('kendala', quillKendala.root.innerHTML);
            formData.set('ic', quillInstruksi.root.innerHTML);


            $.ajax({
                url: "{{ route('Tambah_lapharian') }}",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,

                beforeSend: function() {
                    $('#btnSavelapharian')
                        .prop('disabled', true)
                        .text('Menyimpan...');
                },

                success: function(res) {
                    console.log(res);

                    if (res.status == 1) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: res.message,
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.href = res.redirect;
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: res.message || 'Gagal menyimpan laporan harian'
                        });
                    }
                },

                error: function(xhr) {
                    let pesan = 'Terjadi kesalahan saat menyimpan data';

                    if (xhr.status === 422 && xhr.responseJSON?.errors) {
                        let errors = xhr.responseJSON.errors;
                        pesan = '';

                        for (let key in errors) {
                            pesan += `• ${errors[key][0]}<br>`;
                        }
                    } else if (xhr.responseJSON?.message) {
                        pesan = xhr.responseJSON.message;
                    }

                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        html: pesan
                    });
                },

                complete: function() {
                    $('#btnSavelapharian')
                        .prop('disabled', false)
                        .text('Simpan Laporan');
                }
            });
        });
    </script>
@endsection
