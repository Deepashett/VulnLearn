<h2 class="mb-4">Learning Guide</h2>

<div class="accordion" id="learnAccordion">

  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#c1">1. SQL Injection</button>
    </h2>
    <div id="c1" class="accordion-collapse collapse show" data-bs-parent="#learnAccordion">
      <div class="accordion-body">
        <p><strong>Why it exists:</strong> <code>login.php</code> builds its query by directly concatenating user input into the SQL string instead of using prepared statements/parameter binding.</p>
        <p><strong>Example attack:</strong> Entering <code>' OR '1'='1' -- </code> as the username makes the WHERE clause always true, bypassing authentication entirely.</p>
        <p><strong>How to fix:</strong> Use prepared statements (<code>mysqli_prepare</code> / PDO) with bound parameters, apply least-privilege DB accounts, and never trust client input in a query string.</p>
      </div>
    </div>
  </div>

  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#c2">2. Stored XSS</button>
    </h2>
    <div id="c2" class="accordion-collapse collapse" data-bs-parent="#learnAccordion">
      <div class="accordion-body">
        <p><strong>Why it exists:</strong> <code>comments.php</code> stores user-submitted comments and later prints them straight into the HTML with no output encoding.</p>
        <p><strong>Example attack:</strong> Posting <code>&lt;script&gt;alert(document.cookie)&lt;/script&gt;</code> as a comment executes for every user who views the comments page.</p>
        <p><strong>How to fix:</strong> Encode all user-supplied output with <code>htmlspecialchars()</code> (or a templating engine that auto-escapes), and add a Content-Security-Policy header as defense in depth.</p>
      </div>
    </div>
  </div>

  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#c3">3. Local File Inclusion (LFI)</button>
    </h2>
    <div id="c3" class="accordion-collapse collapse" data-bs-parent="#learnAccordion">
      <div class="accordion-body">
        <p><strong>Why it exists:</strong> <code>index.php</code> builds an include path directly from <code>$_GET['page']</code> with no whitelist or path validation.</p>
        <p><strong>Example attack:</strong> A crafted <code>page</code> value using <code>../</code> sequences can escape the intended directory and include files outside <code>pages/</code>.</p>
        <p><strong>How to fix:</strong> Whitelist allowed page names against a fixed array, reject anything containing <code>/</code> or <code>..</code>, and never build filesystem paths directly from user input.</p>
      </div>
    </div>
  </div>

  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#c4">4. Insecure File Upload</button>
    </h2>
    <div id="c4" class="accordion-collapse collapse" data-bs-parent="#learnAccordion">
      <div class="accordion-body">
        <p><strong>Why it exists:</strong> <code>upload.php</code> accepts any file, with any extension and any content, and stores it under a publicly accessible <code>/uploads/</code> folder.</p>
        <p><strong>Example attack:</strong> Uploading a script file with a server-executable extension and then requesting it directly can lead to server-side code execution.</p>
        <p><strong>How to fix:</strong> Whitelist file extensions, verify real MIME type/content (not the client-supplied header), re-encode images, rename uploads to random non-executable names, store outside the web root, and disable script execution in the upload directory.</p>
      </div>
    </div>
  </div>

  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#c5">5. Broken Access Control</button>
    </h2>
    <div id="c5" class="accordion-collapse collapse" data-bs-parent="#learnAccordion">
      <div class="accordion-body">
        <p><strong>Why it exists:</strong> <code>admin.php</code> only checks whether a session exists, not whether the session's role is <code>admin</code>.</p>
        <p><strong>Example attack:</strong> Any logged-in user (e.g. <code>alice</code>) can navigate straight to <code>index.php?page=admin</code> and view administrative data.</p>
        <p><strong>How to fix:</strong> Enforce role checks server-side on every privileged page/action, default-deny, and centralize authorization logic instead of relying on hiding a nav link.</p>
      </div>
    </div>
  </div>

</div>
