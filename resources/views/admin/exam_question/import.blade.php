@extends('layouts.admin')
@push('title', get_phrase('Kerdesek importalasa'))
@push('meta')@endpush
@push('css')
<style>
    .import-dropzone {
        border: 2px dashed #ccc;
        border-radius: 8px;
        padding: 40px;
        text-align: center;
        background: #f9f9f9;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .import-dropzone:hover {
        border-color: #6366f1;
        background: #f0f0ff;
    }
    .import-dropzone.dragover {
        border-color: #6366f1;
        background: #e8e8ff;
    }
    .import-dropzone .upload-icon {
        font-size: 48px;
        color: #6366f1;
        margin-bottom: 16px;
    }
    .format-table th, .format-table td {
        padding: 8px 12px;
        border: 1px solid #ddd;
    }
    .format-table th {
        background: #f5f5f5;
    }
</style>
@endpush

@section('content')
    <!-- Main section header and breadcrumb -->
    <div class="ol-card radius-8px">
        <div class="ol-card-body my-3 py-12px px-20px">
            <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap flex-md-nowrap">
                <h4 class="title fs-16px">
                    <i class="fi-rr-file-import me-2"></i>
                    <span>{{ get_phrase('Kerdesek importalasa Excel-bol') }}</span>
                </h4>
                <a href="{{ route('admin.exam_questions.index') }}" class="btn ol-btn-outline-secondary d-flex align-items-center cg-10px">
                    <span class="fi-rr-arrow-left"></span>
                    <span>{{ get_phrase('Vissza a kerdesekhez') }}</span>
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="ol-card">
                <div class="ol-card-body p-4">
                    <!-- Instructions -->
                    <div class="mb-4">
                        <h5 class="mb-3">{{ get_phrase('Utmutato') }}</h5>
                        <p class="text-muted mb-3">
                            {{ get_phrase('Kerdesek tomegesen importalhatoak Excel fajlbol. Hasznald a sablon fajlt a helyes formatumhoz.') }}
                        </p>

                        <a href="{{ route('admin.exam_question.import.template') }}" class="btn ol-btn-primary mb-4">
                            <i class="fi-rr-download me-2"></i>
                            {{ get_phrase('Sablon letoltese') }}
                        </a>

                        <h6 class="mb-2">{{ get_phrase('Oszlopok') }}:</h6>
                        <div class="table-responsive mb-4">
                            <table class="table format-table">
                                <thead>
                                    <tr>
                                        <th>{{ get_phrase('Oszlop') }}</th>
                                        <th>{{ get_phrase('Mezo') }}</th>
                                        <th>{{ get_phrase('Kotelezo') }}</th>
                                        <th>{{ get_phrase('Leiras') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>A</td>
                                        <td>{{ get_phrase('Kategoria') }}</td>
                                        <td><span class="badge bg-danger">{{ get_phrase('Igen') }}</span></td>
                                        <td>{{ get_phrase('Kategoria neve vagy slug-ja') }}</td>
                                    </tr>
                                    <tr>
                                        <td>B</td>
                                        <td>{{ get_phrase('Kerdes') }}</td>
                                        <td><span class="badge bg-danger">{{ get_phrase('Igen') }}</span></td>
                                        <td>{{ get_phrase('A kerdes szovege') }}</td>
                                    </tr>
                                    <tr>
                                        <td>C</td>
                                        <td>{{ get_phrase('Tipus') }}</td>
                                        <td><span class="badge bg-danger">{{ get_phrase('Igen') }}</span></td>
                                        <td>mcq, true_false, fill_blanks (vagy: feleletvalasztos, igaz_hamis, kitoltos)</td>
                                    </tr>
                                    <tr>
                                        <td>D</td>
                                        <td>{{ get_phrase('Valaszok') }}</td>
                                        <td><span class="badge bg-warning text-dark">MCQ</span></td>
                                        <td>{{ get_phrase('Vesszvel elvalasztva (pl: valasz1, valasz2, valasz3)') }}</td>
                                    </tr>
                                    <tr>
                                        <td>E</td>
                                        <td>{{ get_phrase('Helyes valasz') }}</td>
                                        <td><span class="badge bg-danger">{{ get_phrase('Igen') }}</span></td>
                                        <td>{{ get_phrase('MCQ: helyes valasz(ok) vesszvel, T/F: true/false, Kitoltos: elfogadott valaszok') }}</td>
                                    </tr>
                                    <tr>
                                        <td>F</td>
                                        <td>{{ get_phrase('Nehezseg') }}</td>
                                        <td><span class="badge bg-secondary">{{ get_phrase('Nem') }}</span></td>
                                        <td>1-5 (alapertelmezett: 3)</td>
                                    </tr>
                                    <tr>
                                        <td>G</td>
                                        <td>{{ get_phrase('Pontszam') }}</td>
                                        <td><span class="badge bg-secondary">{{ get_phrase('Nem') }}</span></td>
                                        <td>{{ get_phrase('Egesz szam (alapertelmezett: 1)') }}</td>
                                    </tr>
                                    <tr>
                                        <td>H</td>
                                        <td>{{ get_phrase('Video URL') }}</td>
                                        <td><span class="badge bg-secondary">{{ get_phrase('Nem') }}</span></td>
                                        <td>{{ get_phrase('Kerdes video linkje') }}</td>
                                    </tr>
                                    <tr>
                                        <td>I</td>
                                        <td>{{ get_phrase('Magyarazo video') }}</td>
                                        <td><span class="badge bg-secondary">{{ get_phrase('Nem') }}</span></td>
                                        <td>{{ get_phrase('Megoldas video linkje') }}</td>
                                    </tr>
                                    <tr>
                                        <td>J</td>
                                        <td>{{ get_phrase('Magyarazat') }}</td>
                                        <td><span class="badge bg-secondary">{{ get_phrase('Nem') }}</span></td>
                                        <td>{{ get_phrase('Szoveges magyarazat') }}</td>
                                    </tr>
                                    <tr>
                                        <td>K</td>
                                        <td>{{ get_phrase('Publikus') }}</td>
                                        <td><span class="badge bg-secondary">{{ get_phrase('Nem') }}</span></td>
                                        <td>igen/nem (alapertelmezett: nem)</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Upload Form -->
                    <form action="{{ route('admin.exam_question.import.preview') }}" method="POST" enctype="multipart/form-data" id="importForm">
                        @csrf

                        <div class="import-dropzone mb-4" id="dropzone">
                            <div class="upload-icon">
                                <i class="fi-rr-file-excel"></i>
                            </div>
                            <h5>{{ get_phrase('Huzd ide az Excel fajlt') }}</h5>
                            <p class="text-muted">{{ get_phrase('vagy kattints a tallozashoz') }}</p>
                            <p class="text-muted small">{{ get_phrase('Elfogadott formatumok: .xlsx, .xls (max 10MB)') }}</p>
                            <input type="file" name="file" id="fileInput" accept=".xlsx,.xls" class="d-none" required>
                            <div id="selectedFile" class="mt-3 text-success d-none">
                                <i class="fi-rr-check-circle me-2"></i>
                                <span id="fileName"></span>
                            </div>
                        </div>

                        @error('file')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn ol-btn-primary" id="submitBtn" disabled>
                                <i class="fi-rr-search me-2"></i>
                                {{ get_phrase('Ellenorzes') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('dropzone');
    const fileInput = document.getElementById('fileInput');
    const selectedFile = document.getElementById('selectedFile');
    const fileName = document.getElementById('fileName');
    const submitBtn = document.getElementById('submitBtn');

    // Click to browse
    dropzone.addEventListener('click', function() {
        fileInput.click();
    });

    // File selected
    fileInput.addEventListener('change', function() {
        if (this.files.length > 0) {
            fileName.textContent = this.files[0].name;
            selectedFile.classList.remove('d-none');
            submitBtn.disabled = false;
        }
    });

    // Drag and drop
    dropzone.addEventListener('dragover', function(e) {
        e.preventDefault();
        this.classList.add('dragover');
    });

    dropzone.addEventListener('dragleave', function(e) {
        e.preventDefault();
        this.classList.remove('dragover');
    });

    dropzone.addEventListener('drop', function(e) {
        e.preventDefault();
        this.classList.remove('dragover');

        const files = e.dataTransfer.files;
        if (files.length > 0) {
            const file = files[0];
            if (file.name.match(/\.(xlsx|xls)$/i)) {
                fileInput.files = files;
                fileName.textContent = file.name;
                selectedFile.classList.remove('d-none');
                submitBtn.disabled = false;
            } else {
                alert('{{ get_phrase("Csak Excel fajlokat fogadunk el (.xlsx, .xls)") }}');
            }
        }
    });
});
</script>
@endpush
