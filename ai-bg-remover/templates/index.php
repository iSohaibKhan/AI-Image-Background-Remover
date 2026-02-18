<?php require_once plugin_dir_path(__FILE__) . '../config.php'; ?>

<div class="container" style="display: none;">
  <h1>Background Remover</h1>
  <p>Single image (≤ 5 MB), Bulk images (≤ 5 files, each ≤ 5 MB), or URLs.</p>
</div>

<div class="container grid">
  <!-- Single image -->
  <section class="card">
    <h2>Single image</h2>
    <form class="bg-form" id="single-form" action="<?php echo plugin_dir_url(__FILE__); ?>../process.php" method="post" enctype="multipart/form-data">
      <input type="hidden" name="mode" value="single">
      <label class="field">
        <span>Choose an image (≤ 5 MB):</span>
        <input type="file" name="image" accept="image/*" required>
      </label>
      <button class="btn" type="submit">Process</button>
    </form>
  </section>

  <!-- Bulk images -->
  <section class="card">
    <h2>Bulk images</h2>
    <form class="bg-form" id="bulk-form" action="<?php echo plugin_dir_url(__FILE__); ?>../process.php" method="post" enctype="multipart/form-data">
      <input type="hidden" name="mode" value="bulk">
      <label class="field">
        <span>Select up to 5 images (each ≤ 5 MB):</span>
        <input type="file" name="images[]" accept="image/*" multiple required>
      </label>
      <button class="btn" type="submit">Process</button>
    </form>
  </section>

  <!-- URLs -->
  <section class="card">
    <h2>Process by URLs</h2>
    <form class="bg-form" id="urls-form" action="<?php echo plugin_dir_url(__FILE__); ?>../process.php" method="post">
      <input type="hidden" name="mode" value="urls">
      <label class="field">
        <span>One URL per line (max 10):</span>
        <textarea name="image_urls" placeholder="https://example.com/img1.jpg&#10;https://example.com/img2.png" rows="6" required></textarea>
      </label>
      <button class="btn" type="submit">Process</button>
      <p class="hint" style="display: none;">Uses API key for the URL endpoint.</p>
    </form>
  </section>
</div>

<!-- Common results preview -->
<div class="container" >
  <div id="results-preview" style="margin-top:20px;"></div>
  <p style="display: none;">Backend base: <code><?php echo htmlspecialchars(BGREMOVER_BASE_URL); ?></code></p>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
  const forms = document.querySelectorAll(".bg-form");
  const previewContainer = document.getElementById("results-preview");

  forms.forEach(form => {
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      const formData = new FormData(form);

      previewContainer.innerHTML = "<p>Processing... please wait.</p>";

      fetch(form.action, {
        method: "POST",
        body: formData
      })
        .then(res => res.json())
        .then(json => {
          previewContainer.innerHTML = "";

          if (!json.success) {
            previewContainer.innerHTML = `<p style="color:red">${json.message || "Something went wrong"}</p>`;
            return;
          }

          json.data.forEach(item => {
            const imgBox = document.createElement("div");
            imgBox.classList.add("ai-bg-result-item");
            imgBox.style.marginBottom = "20px";

            imgBox.innerHTML = `
              <p><strong>Original:</strong> ${item.original}</p>
              <img src="${item.result}" alt="Result" style="max-width:100%;margin:10px 0;"/>
              <div>
                <a href="${item.result}" target="_blank">Open Result</a> | 
                <a href="<?php echo plugin_dir_url(__FILE__); ?>../download.php?url=${encodeURIComponent(item.result)}">Download</a>
              </div>
            `;
            previewContainer.appendChild(imgBox);
          });
        })
        .catch(err => {
          previewContainer.innerHTML = `<p style="color:red">Error: ${err.message}</p>`;
        });
    });
  });
});
</script>
