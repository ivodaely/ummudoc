<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php'); // Change if your login file name is different
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Intelligent Document Platform</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="css/style.css?v=1.5">

  <style>
    html, body {
      height: 100%;
      margin: 0;
      display: flex;
      flex-direction: column;
    }
    .content-wrapper {
      flex: 1;
    }
    #drop-area {
      min-height: 500px;
      height: 100%;
      width: 100%;
      padding: 0;
      position: relative;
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
    }
    #clear-btn {
      position: absolute;
      top: 10px;
      right: 10px;
      z-index: 10;
      width: 32px;
      height: 32px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 14px;
      padding: 0;
    }
  </style>
</head>

<body>
  <!-- Header -->
  <header class="bg-dark text-white">
    <div class="container d-flex justify-content-between align-items-center py-3">
      <div class="logo fs-5 fw-bold">INTELLIGENT DOCUMENT PLATFORM</div>
      <nav class="d-flex align-items-center gap-3">
		<a href="admin-page.php" class="nav-link text-white p-0">Admin Page</a>
        <a href="dashboard.php" class="nav-link text-white p-0">Dashboard</a>
        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
      </nav>
    </div>
  </header>
  <div class="content-wrapper">
    <section class="py-5 bg-light">
      <div class="container">
        <h2 class="text-center mb-5 text-primary">INVOICES</h2>
        <div class="row align-items-stretch">
          <!-- Upload Area -->
          <div class="col-md-6 mb-4 mb-md-0">
            <div class="h-100 d-flex flex-column">
              <div class="border border-2 border-dashed rounded p-0 text-center h-100" style="border-style: dashed;" id="drop-area">
                <input type="file" name="spk_file" id="spk_file" class="d-none" accept=".pdf,.jpg,.jpeg,.png" />
                <label for="spk_file" class="w-100 h-100 d-flex flex-column justify-content-center align-items-center" style="cursor: pointer;">
                  <div id="preview-text">
                    <p class="mb-0 fw-semibold">Drag and drop a file here,</p>
                    <p class="mb-2">or click to browse</p>
                  </div>
                  <div id="file-preview" class="d-none">
                    <button type="button" id="clear-btn" class="btn btn-danger btn-sm rounded-circle">
                      <i class="fas fa-times"></i>
                    </button>
                    <iframe id="preview-frame" class="d-none"></iframe>
                    <img id="preview-img" class="d-none" />
                  </div>
                </label>
              </div>
              <div class="mt-3 d-grid">
                <button class="btn btn-primary rounded-pill fw-semibold" id="uploadBtn">Upload</button>
              </div>
            </div>
          </div>

          <!-- Result Area -->
          <div class="col-md-6">
            <div class="border border-2 rounded p-4 text-center h-100 d-flex flex-column justify-content-center align-items-center" style="min-height: 500px;">
			  <div id="placeholder-content">
			    <i class="fas fa-folder-open fa-4x text-warning mb-3"></i>
			    <p class="fw-semibold">Kindly upload file document for processing</p>
			  </div>

			  <!-- Loader -->
			  <div id="loading-content" class="d-none">
			    <div class="spinner-border text-primary mb-3" style="width: 3rem; height: 3rem;" role="status">
			      <span class="visually-hidden">Processing...</span>
			    </div>
			    <p class="fw-semibold">Processing your document, please wait...</p>
			  </div>

			  <div id="result-output" class="mt-3 text-start d-none w-100"></div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

  <!-- Footer -->
  <footer class="bg-dark text-light text-center py-3">
    <div class="container">
      <p class="mb-0">&copy; 2025 Intelligent Document Platform. All rights reserved.</p>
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

    let extractedData = null;

    fileInput.addEventListener('change', function () {
      const file = this.files[0];
      if (!file) return;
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
        alert('Unsupported file type.');
      }
    });

    clearBtn.addEventListener('click', function () {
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
    });

	uploadBtn.addEventListener('click', function () {
	  const file = fileInput.files[0];
	  if (!file) {
	    alert('Please choose a file first!');
	    return;
	  }

	  // Show loading spinner, hide others
	  placeholderContent.classList.add('d-none');
	  resultBox.classList.add('d-none');
	  document.getElementById('loading-content').classList.remove('d-none');

	  const formData = new FormData();
	  formData.append('spk_file', file);
	  fetch('upload_spk.php', {
	    method: 'POST',
	    body: formData
	  })
	  .then(res => res.json())
	  .then(data => {
	    extractedData = data;

	    // Hide loader
	    document.getElementById('loading-content').classList.add('d-none');

	    const rows = [
	      ['Invoice Number', data.invoice_number],
	      ['Invoice Date', data.invoice_date],
	      ['Due Date', data.Payment_Due_Date],
	      ['Vendor', data.seller_name],
	      ['Vendor Address', data.seller_address],
	      ['Vendor Phone', data.seller_phone],
	      ['Buyer', data.buyer_name],
	      ['Buyer Address', data.buyer_address],
	      ['Currency', data.Currency],
	      ['Subtotal', data.sub_amount],
	      ['Tax Amount', data.tax_amount],
	      ['Total Amount', data.total_amount],
	      ['Discount', data.total_discount],
	      ['Tax %', data.Total_Tax_Percentage],
	      ['Quantity (UOM)', data.Total_QuantityUOM],
	      ['DO Number', data.DO_number],
	      ['Payment Terms', data.Payment_Terms],
	      ['Bank Info', data.Bank_payment]
	    ];

	    let tableHtml = `
	      <h5 class="fw-bold mb-3">Invoice Summary:</h5>
	      <div class="table-responsive">
	        <table class="table table-bordered" id="invoiceTable">
	          <tbody>
	            ${rows.map(row => `<tr><th style="width: 40%">${row[0]}</th><td>${row[1] || '-'}</td></tr>`).join('')}
	          </tbody>
	        </table>
	      </div>
	      <div class="text-end mt-3">
	        <button class="btn btn-success me-2" onclick="exportToExcel()">Export to Excel</button>
	        <button class="btn btn-primary" onclick="saveToDatabase()">Save</button>
	      </div>
	    `;
	    resultBox.innerHTML = tableHtml;
	    resultBox.classList.remove('d-none');
	  })
	  .catch(err => {
	    document.getElementById('loading-content').classList.add('d-none');
	    alert('Failed to process the document.');
	    console.error(err);
	  });
	});

    function exportToExcel() {
      const table = document.getElementById('invoiceTable');
      if (!table) return;
      const tableHTML = table.outerHTML.replace(/ /g, '%20');
      const filename = 'invoice_data.xls';
      const dataType = 'application/vnd.ms-excel';
      const link = document.createElement('a');
      link.href = 'data:' + dataType + ', ' + tableHTML;
      link.download = filename;
      link.click();
    }

	function saveToDatabase() {
	  const file = fileInput.files[0];
	  if (!file || !extractedData) {
	    alert('Missing file or extracted data');
	    return;
	  }

	  const formData = new FormData();
	  formData.append('spk_file', file);
	  formData.append('data', JSON.stringify(extractedData));

	  fetch('save_invoices.php', {
	    method: 'POST',
	    body: formData,
	    credentials: 'include' // <-- ensure PHP session cookie is sent
	  })
	  .then(async (res) => {
	    const text = await res.text(); // read body even on error
	    if (!res.ok) {
	      throw new Error(`HTTP ${res.status} — ${text}`);
	    }
	    return text;
	  })
	  .then((response) => {
	    // let backend return "success" or a helpful message
	    if (response.toLowerCase().includes('success')) {
	      alert('✅ Data saved successfully!');
	    } else {
	      alert('⚠️ Save response: ' + response);
	    }
	    console.log('Server response:', response);
	  })
	  .catch((err) => {
	    alert('❌ Save error: ' + err.message);
	    console.error(err);
	  });
	}
  </script>
</body>
</html>