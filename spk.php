<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Intelligent Document Platform</title>
  
  <!-- Bootstrap CSS CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  
  <!-- Custom CSS -->
  <link rel="stylesheet" href="css/style.css?v=1.3">
</head>

<body>
  <!-- Header -->
  <header>
    <div class="container header d-flex justify-content-between align-items-center py-3">
      <div class="logo fs-5 fw-bold text-white">INTELLIGENT DOCUMENT PLATFORM</div>
      <nav class="menu">
        <a href="#" class="text-white me-3">Guidance</a>
        <a href="register.html" class="text-white me-3">Register</a>
        <a href="login.html" class="text-white">Login</a>
      </nav>
    </div>
  </header>
<div class="content-wrapper">  
 <section class="py-5 bg-light">
   <div class="container">
     <h2 class="text-center mb-5 text-primary">Surat Perintah Kerja (SPK)</h2>
	<div class="row">
	  <!-- Upload Area -->
	  <div class="col-md-6">
		<div class="h-100 d-flex flex-column">
		    
	    <div class="border border-2 border-dashed rounded p-4 text-center h-100 d-flex flex-column justify-content-center align-items-center"
	         style="border-style: dashed; min-height: 350px;" 
	         id="drop-area">
	      <input type="file" name="spk_file" id="spk_file" class="d-none" accept=".pdf,.jpg,.jpeg,.png" />
	      <label for="spk_file" class="w-100 h-100 d-flex flex-column justify-content-center align-items-center" style="cursor: pointer;">
	        <div id="preview-text">
	          <p class="mb-0 fw-semibold">Drag and drop a file here,</p>
	          <p class="mb-2">or click to browse</p>
	        </div>
			<div id="file-preview" class="d-none w-100 h-100">
			  <iframe id="preview-frame"></iframe>
			</div>
	      </label>
	    </div>
	</div>
	    <div class="mt-3 d-grid">
	      <button class="btn btn-primary rounded-pill fw-semibold" id="uploadBtn">Upload</button>
	    </div>
	  </div>

	  <!-- Result Area -->
	  <div class="col-md-6">
	    <div class="border border-2 rounded p-4 text-center h-100 d-flex flex-column justify-content-center align-items-center"
	         style="min-height: 350px;">
	      <i class="fas fa-folder-open fa-4x text-warning mb-3"></i>
	      <p class="fw-semibold">kindly upload file document for processing</p>
	      <div id="result-output" class="mt-3 text-start d-none w-100">
	        <!-- Results will be injected here -->
	      </div>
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
</body>
<script>
  const fileInput = document.getElementById('spk_file');
  const previewFrame = document.getElementById('preview-frame');
  const filePreview = document.getElementById('file-preview');
  const previewText = document.getElementById('preview-text');
  const uploadBtn = document.getElementById('uploadBtn');

  fileInput.addEventListener('change', function () {
    const file = this.files[0];
    if (file) {
      const fileURL = URL.createObjectURL(file);
      previewFrame.src = fileURL;
      previewText.classList.add('d-none');
      filePreview.classList.remove('d-none');
    }
  });

  uploadBtn.addEventListener('click', function () {
    const file = fileInput.files[0];
    if (!file) {
      alert('Please choose a file first!');
      return;
    }

    const formData = new FormData();
    formData.append('spk_file', file);

    fetch('upload_spk.php', {
      method: 'POST',
      body: formData
    })
    .then(res => res.json())
    .then(data => {
      const resultBox = document.getElementById('result-output');
      resultBox.innerHTML = `
        <h5 class="fw-bold">SPK Summary:</h5>
        <p><strong>Project:</strong> ${data.project}</p>
        <p><strong>Client:</strong> ${data.client}</p>
        <p><strong>Date:</strong> ${data.date}</p>
        <p><strong>SPK No:</strong> ${data.spk_number}</p>
      `;
      resultBox.classList.remove('d-none');
    })
    .catch(err => {
      alert('Failed to process the document.');
      console.error(err);
    });
  });
</script>
</html>