<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Intelligent Document Platform - Upload Invoice</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    :root {
      --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      --success-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
      --danger-gradient: linear-gradient(135deg, #eb3349 0%, #f45c43 100%);
      --info-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
      --warning-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
      --shadow-sm: 0 2px 8px rgba(0,0,0,0.08);
      --shadow-md: 0 4px 16px rgba(0,0,0,0.12);
      --shadow-lg: 0 8px 32px rgba(0,0,0,0.16);
    }

    * {
      font-family: 'Inter', sans-serif;
    }

    html, body {
      height: 100%;
      margin: 0;
      display: flex;
      flex-direction: column;
    }

    body {
      background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    }

    .content-wrapper {
      flex: 1;
    }

    header {
      background: var(--primary-gradient);
      box-shadow: var(--shadow-md);
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    .logo {
      font-weight: 700;
      letter-spacing: 1px;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
    }

    .nav-link {
      font-weight: 500;
      transition: all 0.3s ease;
      position: relative;
    }

    .nav-link::after {
      content: '';
      position: absolute;
      bottom: -5px;
      left: 0;
      width: 0;
      height: 2px;
      background: white;
      transition: width 0.3s ease;
    }

    .nav-link:hover::after {
      width: 100%;
    }

    .page-title {
      font-size: 2.5rem;
      font-weight: 700;
      background: var(--primary-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-bottom: 2rem;
      animation: fadeInDown 0.6s ease;
    }

    .upload-card {
      background: white;
      border-radius: 20px;
      box-shadow: var(--shadow-md);
      overflow: hidden;
      animation: fadeInUp 0.6s ease 0.1s both;
      height: 100%;
    }

    #drop-area {
      min-height: 500px;
      height: 100%;
      width: 100%;
      padding: 0;
      position: relative;
      border: 3px dashed #667eea;
      border-radius: 20px;
      background: linear-gradient(135deg, rgba(102, 126, 234, 0.03) 0%, rgba(118, 75, 162, 0.03) 100%);
      transition: all 0.3s ease;
    }

    #drop-area:hover {
      border-color: #764ba2;
      background: linear-gradient(135deg, rgba(102, 126, 234, 0.08) 0%, rgba(118, 75, 162, 0.08) 100%);
      transform: scale(1.01);
    }

    #drop-area.dragover {
      border-color: #11998e;
      background: linear-gradient(135deg, rgba(17, 153, 142, 0.1) 0%, rgba(56, 239, 125, 0.1) 100%);
      transform: scale(1.02);
    }

    #preview-text {
      color: #667eea;
      font-size: 1.1rem;
    }

    #preview-text i {
      font-size: 4rem;
      margin-bottom: 1.5rem;
      animation: float 3s ease-in-out infinite;
    }

    @keyframes float {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-10px); }
    }

    #file-preview {
      width: 100%;
      height: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      position: relative;
    }

    #preview-frame,
    #preview-img {
      width: 100%;
      height: 100%;
      object-fit: contain;
      border: none;
      border-radius: 15px;
    }

    #clear-btn {
      position: absolute;
      top: 15px;
      right: 15px;
      z-index: 10;
      width: 40px;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 16px;
      padding: 0;
      border-radius: 50%;
      background: var(--danger-gradient);
      border: none;
      box-shadow: var(--shadow-md);
      transition: all 0.3s ease;
    }

    #clear-btn:hover {
      transform: scale(1.1) rotate(90deg);
      box-shadow: var(--shadow-lg);
    }

    .result-card {
      background: white;
      border-radius: 20px;
      box-shadow: var(--shadow-md);
      overflow: hidden;
      animation: fadeInUp 0.6s ease 0.2s both;
      height: 100%;
      min-height: 500px;
    }

    #placeholder-content {
      animation: pulse 2s ease-in-out infinite;
    }

    @keyframes pulse {
      0%, 100% { opacity: 0.6; }
      50% { opacity: 1; }
    }

    #placeholder-content i {
      background: var(--warning-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      animation: float 3s ease-in-out infinite;
    }

    #loading-content .spinner-border {
      border-width: 4px;
      animation: spin 1s linear infinite;
    }

    @keyframes spin {
      to { transform: rotate(360deg); }
    }

    .table {
      margin-bottom: 0;
      border-radius: 12px;
      overflow: hidden;
    }

    .table thead th {
      background: var(--primary-gradient);
      color: white;
      font-weight: 600;
      text-transform: uppercase;
      font-size: 0.8rem;
      letter-spacing: 0.5px;
      border: none;
      padding: 0.75rem 0.6rem;
      white-space: nowrap;
    }

    .table tbody tr {
      transition: all 0.3s ease;
    }

    .table tbody tr:hover {
      background: linear-gradient(90deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
    }

    .table tbody th {
      background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
      font-weight: 600;
      color: #667eea;
    }

    .table tbody td {
      padding: 0.7rem 0.6rem;
      color: #495057;
      vertical-align: middle;
    }

    /* Invoice details table — let Nama Barang absorb extra width */
    #invoiceDetailsTable th:nth-child(2),
    #invoiceDetailsTable td:nth-child(2) {
      min-width: 220px;
      white-space: normal;
    }

    #invoiceDetailsTable th:nth-child(1),
    #invoiceDetailsTable td:nth-child(1),
    #invoiceDetailsTable th:nth-child(3),
    #invoiceDetailsTable td:nth-child(3),
    #invoiceDetailsTable th:nth-child(4),
    #invoiceDetailsTable td:nth-child(4),
    #invoiceDetailsTable th:nth-child(5),
    #invoiceDetailsTable td:nth-child(5) {
      white-space: nowrap;
    }

    .table-bordered {
      border: none;
      box-shadow: var(--shadow-sm);
    }

    .btn {
      border-radius: 50px;
      padding: 0.8rem 2rem;
      font-weight: 600;
      text-transform: uppercase;
      font-size: 0.9rem;
      letter-spacing: 0.5px;
      transition: all 0.3s ease;
      border: none;
    }

    .btn-primary {
      background: var(--primary-gradient);
      box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    }

    .btn-success {
      background: var(--success-gradient);
      box-shadow: 0 4px 12px rgba(17, 153, 142, 0.3);
    }

    .btn-success:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(17, 153, 142, 0.4);
    }

    .btn-danger {
      background: var(--danger-gradient);
      box-shadow: 0 4px 12px rgba(235, 51, 73, 0.3);
    }

    .btn-danger:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(235, 51, 73, 0.4);
    }

    #uploadBtn {
      font-size: 1rem;
      padding: 1rem 2rem;
      box-shadow: var(--shadow-md);
    }

    #uploadBtn:disabled {
      opacity: 0.6;
      cursor: not-allowed;
      transform: none;
    }

    footer {
      background: var(--primary-gradient);
      box-shadow: 0 -4px 16px rgba(0,0,0,0.1);
      margin-top: auto;
    }

    h5.fw-bold {
      color: #667eea;
      font-size: 1.3rem;
      position: relative;
      padding-bottom: 0.5rem;
    }

    h5.fw-bold::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 60px;
      height: 3px;
      background: var(--primary-gradient);
      border-radius: 3px;
    }

    @keyframes fadeInDown {
      from { opacity: 0; transform: translateY(-30px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(30px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    ::-webkit-scrollbar {
      width: 10px;
    }

    ::-webkit-scrollbar-track {
      background: #f1f1f1;
      border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb {
      background: var(--primary-gradient);
      border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb:hover {
      background: #764ba2;
    }

    @media (max-width: 768px) {
      .page-title { font-size: 1.8rem; }
      #drop-area { min-height: 300px; }
      .btn { padding: 0.6rem 1.5rem; font-size: 0.85rem; }
      h5.fw-bold { font-size: 1.1rem; }
    }

    #result-output {
      animation: fadeInUp 0.6s ease;
    }

    /* ===== Multi Nota Retur result blocks ===== */
    .badge-count {
      background: var(--info-gradient);
      color: #fff;
      padding: 0.3rem 0.9rem;
      border-radius: 50px;
      font-size: 0.8rem;
      font-weight: 600;
    }
    .nota-block {
      border: 1px solid #e5e9f2;
      border-radius: 14px;
      overflow: hidden;
      margin-bottom: 1.25rem;
      box-shadow: var(--shadow-sm);
    }
    .nota-head {
      display: flex;
      align-items: center;
      gap: 0.6rem;
      flex-wrap: wrap;
      padding: 0.6rem 0.9rem;
      background: linear-gradient(135deg, rgba(102,126,234,0.10) 0%, rgba(118,75,162,0.10) 100%);
      border-bottom: 1px solid #e5e9f2;
    }
    .nota-idx {
      background: var(--primary-gradient);
      color: #fff;
      font-weight: 700;
      font-size: 0.75rem;
      padding: 0.15rem 0.55rem;
      border-radius: 50px;
    }
    .nota-nomor { font-weight: 700; color: #4a4a6a; }
    .nota-seller { color: #667eea; font-size: 0.85rem; }
    .nota-cur {
      margin-left: auto;
      background: #fff;
      border: 1px solid #cdd6ee;
      color: #4a4a6a;
      font-weight: 700;
      font-size: 0.72rem;
      padding: 0.12rem 0.55rem;
      border-radius: 6px;
    }
    .nota-table thead th {
      font-size: 0.7rem;
      padding: 0.5rem 0.5rem;
    }
    .nota-table tbody td { padding: 0.5rem 0.5rem; font-size: 0.85rem; }
    .nota-table td:nth-child(2) { min-width: 200px; white-space: normal; }
    .nota-table td:nth-child(1),
    .nota-table td:nth-child(3),
    .nota-table td:nth-child(4),
    .nota-table td:nth-child(5) { white-space: nowrap; }
  </style>
</head>

<body>
  <!-- Header -->
  <header>
    <div class="container d-flex justify-content-between align-items-center py-3">
      <div class="logo fs-5">
        <i class="fas fa-file-invoice me-2"></i>INTELLIGENT DOCUMENT PLATFORM
      </div>
      <nav class="d-flex align-items-center gap-3">
        <a href="list-invoices.php" class="nav-link text-white p-0">
          <i class="fas fa-list me-1"></i>Invoice List
        </a>
        <a href="logout.php" class="btn btn-danger btn-sm">
          <i class="fas fa-sign-out-alt me-1"></i>Logout
        </a>
      </nav>
    </div>
  </header>

  <div class="content-wrapper">
    <section class="py-5">
      <div class="container-fluid px-4 px-xl-5">
        <h2 class="text-center page-title">Upload & Process Invoice</h2>
        
        <div class="row align-items-stretch g-4">
          <!-- Upload Area -->
          <div class="col-lg-5">
            <div class="upload-card p-4 d-flex flex-column h-100">
              <div class="mb-3">
                <h5 class="fw-bold mb-3">
                  <i class="fas fa-cloud-upload-alt me-2"></i>Document Upload
                </h5>
                <p class="text-muted mb-0">
                  <i class="fas fa-info-circle me-1"></i>
                  Supported formats: PDF, JPG, PNG (Max 10MB)
                </p>
              </div>
              
              <div class="flex-grow-1 mb-3">
                <div id="drop-area">
                  <input type="file" name="spk_file" id="spk_file" class="d-none" accept=".pdf,.jpg,.jpeg,.png" />
                  <label for="spk_file" class="w-100 h-100 d-flex flex-column justify-content-center align-items-center" style="cursor: pointer;">
                    <div id="preview-text">
                      <i class="fas fa-cloud-upload-alt d-block"></i>
                      <p class="mb-0 fw-semibold">Drag and drop a file here</p>
                      <p class="mb-0">or click to browse</p>
                    </div>
                    <div id="file-preview" class="d-none">
                      <button type="button" id="clear-btn" title="Remove file">
                        <i class="fas fa-times"></i>
                      </button>
                      <iframe id="preview-frame" class="d-none"></iframe>
                      <img id="preview-img" class="d-none" alt="Preview" />
                    </div>
                  </label>
                </div>
              </div>
              
              <div class="d-grid">
                <button class="btn btn-primary" id="uploadBtn">
                  <i class="fas fa-magic me-2"></i>Process Document
                </button>
              </div>
            </div>
          </div>

          <!-- Result Area -->
          <div class="col-lg-7">
            <div class="result-card p-4 d-flex flex-column">
              <div class="mb-3">
                <h5 class="fw-bold mb-3">
                  <i class="fas fa-chart-line me-2"></i>Processing Results
                </h5>
              </div>

              <div class="flex-grow-1 d-flex flex-column justify-content-center align-items-center">
                <div id="placeholder-content" class="text-center">
                  <i class="fas fa-file-contract fa-4x mb-3 d-block"></i>
                  <p class="fw-semibold text-muted">Upload a document to start processing</p>
                  <p class="text-muted small">Your extracted data will appear here</p>
                </div>

                <div id="loading-content" class="d-none text-center">
                  <div class="spinner-border mb-3" style="width: 3rem; height: 3rem; color: #667eea;" role="status">
                    <span class="visually-hidden">Processing...</span>
                  </div>
                  <p class="fw-semibold" style="color: #667eea;">Processing your document...</p>
                  <p class="text-muted small">This may take a few moments</p>
                </div>

                <div id="result-output" class="mt-3 text-start d-none w-100" style="max-height: 600px; overflow-y: auto;"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

  <footer class="text-light text-center py-3">
    <div class="container">
      <p class="mb-0">
        <i class="fas fa-copyright me-1"></i>2025 Intelligent Document Platform. All rights reserved.
      </p>
    </div>
  </footer>

  <script>
    const fileInput = document.getElementById('spk_file');
    const previewFrame = document.getElementById('preview-frame');
    const previewImg = document.getElementById('preview-img');
    const filePreview = document.getElementById('file-preview');
    const previewText = document.getElementById('preview-text');
    const uploadBtn = document.getElementById('uploadBtn');
    const clearBtn = document.getElementById('clear-btn');
    const placeholderContent = document.getElementById('placeholder-content');
    const resultBox = document.getElementById('result-output');
    const dropArea = document.getElementById('drop-area');

    let extractedData = null;

    function escapeHtml(str) {
      if (str === null || str === undefined) return '';
      return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
    }

    // Drag & drop
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
      dropArea.addEventListener(eventName, preventDefaults, false);
    });

    function preventDefaults(e) {
      e.preventDefault();
      e.stopPropagation();
    }

    ['dragenter', 'dragover'].forEach(eventName => {
      dropArea.addEventListener(eventName, () => dropArea.classList.add('dragover'), false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
      dropArea.addEventListener(eventName, () => dropArea.classList.remove('dragover'), false);
    });

    dropArea.addEventListener('drop', handleDrop, false);

    function handleDrop(e) {
      const files = e.dataTransfer.files;
      if (files.length > 0) {
        fileInput.files = files;
        handleFilePreview(files[0]);
      }
    }

    fileInput.addEventListener('change', function () {
      const file = this.files[0];
      if (file) handleFilePreview(file);
    });

    function handleFilePreview(file) {
      const fileURL = URL.createObjectURL(file);
      const type = file.type;
      previewText.classList.add('d-none');
      filePreview.classList.remove('d-none');
      previewFrame.classList.add('d-none');
      previewImg.classList.add('d-none');
      
      if (type === 'application/pdf') {
        previewFrame.src = fileURL;
        previewFrame.classList.remove('d-none');
      } else if (type.startsWith('image/')) {
        previewImg.src = fileURL;
        previewImg.classList.remove('d-none');
      } else {
        alert('Unsupported file type. Please upload PDF, JPG, or PNG.');
        clearPreview();
      }
    }

    clearBtn.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      clearPreview();
    });

    function clearPreview() {
      fileInput.value = '';
      previewFrame.src = '';
      previewImg.src = '';
      previewFrame.classList.add('d-none');
      previewImg.classList.add('d-none');
      filePreview.classList.add('d-none');
      previewText.classList.remove('d-none');
      resultBox.classList.add('d-none');
      resultBox.innerHTML = '';
      placeholderContent.classList.remove('d-none');
      extractedData = null;
    }

    // Upload + process
    uploadBtn.addEventListener('click', function () {
      const file = fileInput.files[0];
      if (!file) {
        alert('Please choose a file first!');
        return;
      }

      placeholderContent.classList.add('d-none');
      resultBox.classList.add('d-none');
      document.getElementById('loading-content').classList.remove('d-none');
      uploadBtn.disabled = true;

      const formData = new FormData();
      formData.append('spk_file', file);

      fetch('upload_spk.php', {
        method: 'POST',
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        extractedData = data;
        document.getElementById('loading-content').classList.add('d-none');
        uploadBtn.disabled = false;

        // Normalise to a list of Notas. Falls back to the old single-invoice
        // shape so the page still works with a one-Nota response.
        const notas = normaliseNotas(data);

        let totalItems = notas.reduce((s, n) => s + ((n.line_items || []).length), 0);

        let html = `
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">
              <i class="fas fa-layer-group me-2"></i>${notas.length} Nota Retur
            </h5>
            <span class="badge-count">${totalItems} baris item</span>
          </div>
        `;

        if (notas.length === 0) {
          html += `<p class="text-muted text-center py-4">
            <i class="fas fa-inbox fa-2x d-block mb-2"></i>Tidak ada Nota Retur terbaca</p>`;
        }

        notas.forEach((nota, idx) => {
          const items = nota.line_items || [];
          const cur = (nota.mata_uang && nota.mata_uang !== '-') ? nota.mata_uang : 'IDR';
          html += `
            <div class="nota-block">
              <div class="nota-head">
                <span class="nota-idx">#${idx + 1}</span>
                <span class="nota-nomor">${escapeHtml(nota.nomor_nota) || '-'}</span>
                <span class="nota-seller">${escapeHtml(nota.nama_penjual) || ''}</span>
                <span class="nota-cur">${escapeHtml(cur)}</span>
              </div>
              <div class="table-responsive">
                <table class="table table-bordered table-sm mb-0 nota-table">
                  <thead><tr>
                    <th>Faktur Pajak</th><th>Nama Barang</th>
                    <th>QTY</th><th>Harga</th><th>Total</th>
                  </tr></thead>
                  <tbody>
          `;
          if (items.length > 0) {
            html += items.map(it => `
                    <tr>
                      <td>${escapeHtml(it.Faktur_Pajak) || '-'}</td>
                      <td>${escapeHtml(it.Nama_Barang)  || '-'}</td>
                      <td>${escapeHtml(it.QTY)          || '-'}</td>
                      <td>${escapeHtml(it.Amount)       || '-'}</td>
                      <td><strong>${escapeHtml(it.Total_Amount) || '-'}</strong></td>
                    </tr>`).join('');
          } else {
            html += `<tr><td colspan="5" class="text-center text-muted">No line items</td></tr>`;
          }
          html += `
                  </tbody>
                </table>
              </div>
            </div>
          `;
        });

        html += `
          <div class="d-flex gap-2 justify-content-end mt-4">
            <button class="btn btn-success" onclick="exportToExcel()">
              <i class="fas fa-file-excel me-2"></i>Export to Excel
            </button>
            <button class="btn btn-primary" onclick="saveToDatabase()">
              <i class="fas fa-save me-2"></i>Save to Database
            </button>
          </div>
        `;

        resultBox.innerHTML = html;
        resultBox.classList.remove('d-none');
      })
      .catch(err => {
        document.getElementById('loading-content').classList.add('d-none');
        uploadBtn.disabled = false;
        placeholderContent.classList.remove('d-none');
        alert('Failed to process the document. Please try again.');
        console.error(err);
      });
    });

// Convert "1.451.889", "1,451,889.00", "Rp 1.451.889" etc. -> clean JS number
function parseNum(val) {
  if (val === null || val === undefined) return null;
  let s = String(val).replace(/[^\d.,-]/g, '').trim();
  if (!s || s === '-') return null;
  const dots = (s.match(/\./g) || []).length;
  const commas = (s.match(/,/g) || []).length;
  if (dots && commas) {
    const decChar = s.lastIndexOf('.') > s.lastIndexOf(',') ? '.' : ',';
    const thouChar = decChar === '.' ? ',' : '.';
    s = s.split(thouChar).join('').replace(decChar, '.');
  } else if (dots === 1 && /\.\d{1,2}$/.test(s)) {
    // single dot with 1-2 decimals -> keep as decimal point
  } else if (commas === 1 && /,\d{1,2}$/.test(s)) {
    s = s.replace(',', '.');
  } else {
    s = s.replace(/[.,]/g, ''); // separators are thousands -> strip
  }
  const n = parseFloat(s);
  return isNaN(n) ? null : n;
}

// Accept either the new { notas:[...] } shape or the legacy single-invoice shape.
function normaliseNotas(d) {
  if (d && Array.isArray(d.notas)) return d.notas;
  if (d && Array.isArray(d.line_items)) {
    return [{
      nomor_nota: d.nomor_nota || '-',
      npwp_penjual: d.npwp_penjual, nama_penjual: d.nama_penjual,
      alamat_penjual: d.alamat_penjual, tanggal: d.tanggal || '-',
      mata_uang: d.mata_uang || '', jumlah_harga: d.jumlah_harga,
      jumlah_ppn: d.jumlah_ppn, jumlah_keseluruhan: d.jumlah_keseluruhan,
      line_items: d.line_items
    }];
  }
  return [];
}

// ===== Export to Excel — one flat sheet holding ALL Nota Retur =====
// Each line item is one row, tagged with its Nota Nomor + Penjual + currency, so
// the whole multi-Nota document fits in a single, filterable/pivotable table.
// After each Nota's items, its three footer totals are written as subtotal rows.
function exportToExcel() {
  if (!extractedData) { alert('Nothing to export yet.'); return; }
  const notas = normaliseNotas(extractedData);
  if (notas.length === 0) { alert('Tidak ada Nota Retur untuk di-export.'); return; }

  const tStyle   = 'border-collapse:collapse;font-family:Calibri,Arial;font-size:11px;';
  const cell     = 'border:1px solid #BFBFBF;padding:4px 8px;';
  const head     = cell + 'background:#4472C4;color:#fff;font-weight:bold;text-align:center;';
  const sub      = cell + 'background:#D9E1F2;font-weight:bold;';
  const textFmt  = "mso-number-format:'\\@';";           // force text -> no 4.0E+14, keep leading zeros
  const numFmt   = "mso-number-format:'\\#\\,\\#\\#0';"; // #,##0 -> summable
  const right    = 'text-align:right;';
  const center   = 'text-align:center;';

  const totalItems = notas.reduce((s, n) => s + ((n.line_items || []).length), 0);

  let html = '<html><head><meta charset="UTF-8"></head><body>';
  html += '<h3 style="font-family:Calibri">DAFTAR NOTA RETUR</h3>';
  html += `<p style="font-family:Calibri;font-size:11px">Total Nota Retur: ${notas.length}
           &nbsp;|&nbsp; Total baris item: ${totalItems}</p>`;
  html += `<table style="${tStyle}"><thead><tr>`;
  ['No','Nomor Nota Retur','Tanggal','Penjual','NPWP Penjual','Faktur Pajak',
   'Nama Barang','QTY','Harga Satuan','Total','Mata Uang']
    .forEach(c => { html += `<th style="${head}">${c}</th>`; });
  html += '</tr></thead><tbody>';

  notas.forEach(nota => {
    const items = nota.line_items || [];
    const cur = (nota.mata_uang && nota.mata_uang !== '-') ? nota.mata_uang : 'IDR';
    let sum = 0;

    items.forEach((it, i) => {
      const qty   = parseNum(it.QTY);
      const harga = parseNum(it.Amount);
      let total   = parseNum(it.Total_Amount);
      if (total === null && qty !== null && harga !== null) total = qty * harga;
      if (total !== null) sum += total;

      html += `<tr>
        <td style="${cell}${right}">${i + 1}</td>
        <td style="${cell}${textFmt}">${escapeHtml(nota.nomor_nota) || '-'}</td>
        <td style="${cell}${textFmt}">${escapeHtml(nota.tanggal) || '-'}</td>
        <td style="${cell}">${escapeHtml(nota.nama_penjual) || '-'}</td>
        <td style="${cell}${textFmt}">${escapeHtml(nota.npwp_penjual) || '-'}</td>
        <td style="${cell}${textFmt}">${escapeHtml(it.Faktur_Pajak) || '-'}</td>
        <td style="${cell}">${escapeHtml(it.Nama_Barang) || '-'}</td>
        <td style="${cell}${right}">${qty   !== null ? qty   : ''}</td>
        <td style="${cell}${numFmt}${right}">${harga !== null ? harga : ''}</td>
        <td style="${cell}${numFmt}${right}">${total !== null ? total : ''}</td>
        <td style="${cell}${center}">${escapeHtml(cur)}</td>
      </tr>`;
    });

    // ---- per-Nota footer (matches the document's three totals) ----
    const hHarga = parseNum(nota.jumlah_harga);
    const hPpn   = parseNum(nota.jumlah_ppn);
    const hTotal = parseNum(nota.jumlah_keseluruhan);
    const hargaOut = hHarga !== null ? hHarga : Math.round(sum); // fall back to summed items

    html += `<tr>
      <td style="${sub}" colspan="9">Jumlah Harga Jual Yang Dikembalikan — ${escapeHtml(nota.nomor_nota) || ''}</td>
      <td style="${sub}${numFmt}${right}">${hargaOut}</td>
      <td style="${sub}${center}">${escapeHtml(cur)}</td>
    </tr>`;
    if (hPpn !== null) {
      html += `<tr><td style="${sub}" colspan="9">Jumlah PPN Yang Dikurangkan</td>
        <td style="${sub}${numFmt}${right}">${hPpn}</td>
        <td style="${sub}${center}">${escapeHtml(cur)}</td></tr>`;
    }
    if (hTotal !== null) {
      html += `<tr><td style="${sub}" colspan="9">Jumlah Keseluruhan</td>
        <td style="${sub}${numFmt}${right}">${hTotal}</td>
        <td style="${sub}${center}">${escapeHtml(cur)}</td></tr>`;
    }
  });

  html += '</tbody></table></body></html>';

  const stamp = new Date().toISOString().slice(0, 10);
  const blob = new Blob([html], { type: 'application/vnd.ms-excel' });
  const link = document.createElement('a');
  link.href = URL.createObjectURL(blob);
  link.download = `daftar_nota_retur_${stamp}.xls`;
  document.body.appendChild(link);
  link.click();
  document.body.removeChild(link);
}

    // Save to Database
    function saveToDatabase() {
      const file = fileInput.files[0];
      if (!file || !extractedData) {
        alert('Missing file or extracted data');
        return;
      }

      const formData = new FormData();
      formData.append('spk_file', file);
      formData.append('data', JSON.stringify(extractedData));

      const saveBtn = event.target;
      saveBtn.disabled = true;
      saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Saving...';

      fetch('save_invoices.php', {
        method: 'POST',
        body: formData,
        credentials: 'include'
      })
      .then(async (res) => {
        const text = await res.text();
        if (!res.ok) throw new Error(`HTTP ${res.status} – ${text}`);
        return text;
      })
      .then((response) => {
        if (response.toLowerCase().includes('success')) {
          alert('✅ Data saved successfully!');
          window.location.href = 'list-invoices.php';
        } else {
          alert('⚠️ Save response: ' + response);
          saveBtn.disabled = false;
          saveBtn.innerHTML = '<i class="fas fa-save me-2"></i>Save to Database';
        }
        console.log('Server response:', response);
      })
      .catch((err) => {
        alert('❌ Save error: ' + err.message);
        saveBtn.disabled = false;
        saveBtn.innerHTML = '<i class="fas fa-save me-2"></i>Save to Database';
        console.error(err);
      });
    }
  </script>
</body>
</html>