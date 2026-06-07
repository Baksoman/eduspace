<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $material->title }} - Preview</title>
    
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">
    @vite(['resources/css/app.css'])
    
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #F5F1ED;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }
        
        .preview-header {
            position: sticky;
            top: 0;
            z-index: 100;
            background: white;
            border-bottom: 1px solid #E5E1DC;
            padding: 16px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        
        .preview-title {
            flex: 1;
            min-width: 0;
        }
        
        .preview-title h1 {
            font-size: 18px;
            font-weight: 600;
            color: #4A3F35;
            margin: 0 0 4px 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .preview-meta {
            font-size: 13px;
            color: #9E8C7A;
        }
        
        .preview-actions {
            display: flex;
            gap: 8px;
            flex-shrink: 0;
        }
        
        .preview-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
        }
        
        .preview-btn-primary {
            background: linear-gradient(135deg, #CBB9A4, #A48D72);
            color: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .preview-btn-primary:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            transform: translateY(-1px);
        }
        
        .preview-btn-secondary {
            background: #F5F1ED;
            color: #4A3F35;
        }
        
        .preview-btn-secondary:hover {
            background: #E8E2DC;
        }
        
        .preview-container {
            width: 100%;
            height: calc(100vh - 73px);
            overflow: auto;
        }
        
        .preview-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 24px;
        }
        
        .preview-image {
            display: block;
            max-width: 100%;
            height: auto;
            margin: 0 auto;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        
        .preview-pdf {
            width: 100%;
            height: calc(100vh - 73px);
            border: none;
        }
        
        .preview-document {
            background: white;
            padding: 48px;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            line-height: 1.8;
            color: #333;
        }
        
        .preview-document h1,
        .preview-document h2,
        .preview-document h3 {
            color: #4A3F35;
            margin-top: 24px;
            margin-bottom: 12px;
        }
        
        .preview-document p {
            margin-bottom: 12px;
        }
        
        .preview-document img {
            max-width: 100%;
            height: auto;
            margin: 16px 0;
        }
        
        .preview-loading {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            color: #9E8C7A;
        }
        
        .preview-loading .material-icons-outlined {
            font-size: 64px;
            animation: spin 1s linear infinite;
            margin-bottom: 16px;
        }
        
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        .preview-error {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            color: #9E3B3B;
        }
        
        .preview-error .material-icons-outlined {
            font-size: 64px;
            margin-bottom: 16px;
        }
        
        @media (max-width: 768px) {
            .preview-header {
                padding: 12px 16px;
            }
            
            .preview-title h1 {
                font-size: 16px;
            }
            
            .preview-meta {
                font-size: 12px;
            }
            
            .preview-btn span:not(.material-icons-outlined) {
                display: none;
            }
            
            .preview-document {
                padding: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="preview-header">
        <div class="preview-title">
            <h1>{{ $material->title }}</h1>
            <div class="preview-meta">
                {{ $material->humanFileSize() }} • 
                Diunggah oleh {{ $material->uploader->name }} • 
                {{ $material->created_at->locale('id')->format('d M Y') }}
            </div>
        </div>
        <div class="preview-actions">
            <a href="{{ $material->download_url }}" class="preview-btn preview-btn-primary">
                <span class="material-icons-outlined">download</span>
                <span>Download</span>
            </a>
            <button onclick="window.close()" class="preview-btn preview-btn-secondary">
                <span class="material-icons-outlined">close</span>
                <span>Tutup</span>
            </button>
        </div>
    </div>
    
    <div class="preview-container">
        @if($material->isImage())
            <div class="preview-content">
                <img src="{{ $material->url }}" alt="{{ $material->title }}" class="preview-image">
            </div>
            
        @elseif($material->isPdf())
            <iframe src="{{ $material->url }}" class="preview-pdf"></iframe>
            
        @elseif($material->isDocument())
            <div class="preview-content">
                <div id="documentPreview" class="preview-document">
                    <div class="preview-loading">
                        <span class="material-icons-outlined">refresh</span>
                        <p>Memuat dokumen...</p>
                    </div>
                </div>
            </div>
            
        @else
            <div class="preview-content">
                <div class="preview-error">
                    <span class="material-icons-outlined">preview</span>
                    <p>Pratinjau tidak tersedia untuk tipe file ini</p>
                    <a href="{{ $material->download_url }}" class="preview-btn preview-btn-primary" style="margin-top: 16px;">
                        <span class="material-icons-outlined">download</span>
                        <span>Download File</span>
                    </a>
                </div>
            </div>
        @endif
    </div>
    
    @if($material->isDocument())
    <script src="https://cdnjs.cloudflare.com/ajax/libs/mammoth/1.6.0/mammoth.browser.min.js"></script>
    <script src="https://unpkg.com/xlsx/dist/xlsx.full.min.js"></script>
    <script>
        async function loadDocument() {
            const container = document.getElementById('documentPreview');
            
            try {
                const response = await fetch('{{ $material->url }}');
                const arrayBuffer = await response.arrayBuffer();
                
                @if(str_contains($material->mime_type, 'word') || str_ends_with($material->file_name, '.docx'))
                    // Word document
                    const result = await mammoth.convertToHtml({ arrayBuffer });
                    container.innerHTML = result.value;
                    
                @elseif(str_contains($material->mime_type, 'sheet') || str_contains($material->mime_type, 'excel'))
                    // Excel spreadsheet
                    const workbook = XLSX.read(arrayBuffer, { type: 'array' });
                    let html = '<div class="space-y-8">';
                    
                    workbook.SheetNames.forEach(sheetName => {
                        const worksheet = workbook.Sheets[sheetName];
                        const htmlTable = XLSX.utils.sheet_to_html(worksheet, { header: '', id: sheetName });
                        html += `
                            <div>
                                <h2 class="text-xl font-bold mb-4 text-gray-800">${sheetName}</h2>
                                <div class="overflow-x-auto">
                                    ${htmlTable}
                                </div>
                            </div>
                        `;
                    });
                    
                    html += '</div>';
                    container.innerHTML = html;
                    
                    // Style tables
                    container.querySelectorAll('table').forEach(table => {
                        table.className = 'min-w-full border-collapse border border-gray-300';
                        table.querySelectorAll('td, th').forEach(cell => {
                            cell.className = 'border border-gray-300 px-4 py-2';
                        });
                        table.querySelectorAll('th').forEach(th => {
                            th.className += ' bg-gray-100 font-semibold';
                        });
                    });
                    
                @elseif(str_contains($material->mime_type, 'presentation') || str_contains($material->mime_type, 'powerpoint'))
                    // PowerPoint - show message
                    container.innerHTML = `
                        <div class="preview-error">
                            <span class="material-icons-outlined">slideshow</span>
                            <p class="mb-2">Pratinjau PowerPoint memerlukan Microsoft Office Online</p>
                            <p class="text-sm">Silakan download file untuk melihat isinya</p>
                        </div>
                    `;
                @endif
                
            } catch (error) {
                console.error('Error loading document:', error);
                container.innerHTML = `
                    <div class="preview-error">
                        <span class="material-icons-outlined">error</span>
                        <p>Gagal memuat dokumen</p>
                        <p class="text-sm mt-2">${error.message}</p>
                    </div>
                `;
            }
        }
        
        // Load document when page is ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', loadDocument);
        } else {
            loadDocument();
        }
    </script>
    @endif
</body>
</html>
