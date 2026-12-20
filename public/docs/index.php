<?php
$page = [
  'title' => 'Documentation | FinOpsWay',
  'description' => 'FinOpsWay documentation: setup, administrator guides for Databricks access, cost methodology and security.',
  'path' => '/docs/',
  'og_title' => 'FinOpsWay Documentation',
  'og_description' => 'Setup, administrator guides for Databricks access, cost methodology and security.',
  'json_ld' => <<<'JSON'
{"@context":"https://schema.org","@type":"CollectionPage","name":"FinOpsWay Documentation","description":"Setup, administrator guides for Databricks access, cost methodology and security.","url":"https://finopsway.com/docs/","isPartOf":{"@type":"WebSite","name":"FinOpsWay","url":"https://finopsway.com/"},"mainEntity":{"@type":"ItemList","itemListElement":[{"@type":"ListItem","position":1,"url":"https://finopsway.com/onboarding/","name":"Set up FinOpsWay"},{"@type":"ListItem","position":2,"url":"https://finopsway.com/docs/use-views-instead-of-system-tables/","name":"Use views instead of system tables"},{"@type":"ListItem","position":3,"url":"https://finopsway.com/cost-methodology/","name":"Cost methodology"},{"@type":"ListItem","position":4,"url":"https://finopsway.com/security/","name":"Security and privacy"}]}}
JSON,
];
include __DIR__ . '/../includes/header.php';
?>
  <main id="main" class="articles-page doc-index">
    <section class="articles-hero doc-hero"><p class="eyebrow">FinOpsWay docs</p><h1>Documentation</h1><p>Install the extension, connect it to Databricks and control what it may read.</p></section>
    <section class="doc-grid" aria-label="Documentation">
      <a class="doc-card" href="/onboarding/"><p class="eyebrow">Getting started</p><h2>Set up FinOpsWay</h2><p>Install the extension and connect a workspace.</p><span class="text-link">Open <span aria-hidden="true">→</span></span></a>
      <a class="doc-card" href="/docs/use-views-instead-of-system-tables/"><p class="eyebrow">Advanced setup</p><h2>Use views instead of system tables</h2><p>Copy-and-paste SQL: three views in a catalog you already use, while the system catalog stays with administrators.</p><span class="text-link">Open <span aria-hidden="true">→</span></span></a>
      <a class="doc-card" href="/cost-methodology/"><p class="eyebrow">How it works</p><h2>Cost methodology</h2><p>How each figure is calculated.</p><span class="text-link">Open <span aria-hidden="true">→</span></span></a>
      <a class="doc-card" href="/security/"><p class="eyebrow">How it works</p><h2>Security &amp; Privacy</h2><p>What is stored, what is sent and where.</p><span class="text-link">Open <span aria-hidden="true">→</span></span></a>
    </section>
    <section class="doc-source" id="source" aria-labelledby="doc-source-title">
      <h2 id="doc-source-title">Source code and license</h2>
      <dl>
        <div><dt>License</dt><dd><a href="https://www.gnu.org/licenses/agpl-3.0.html" target="_blank" rel="noopener">GNU AGPL v3</a>. The <code>LICENSE</code> file ships inside every package.</dd></div>
        <div><dt>Source</dt><dd>The source is distributed in the <a href="https://chromewebstore.google.com/detail/finopsway-costs/lpfecokigmjdmdcfleiebiainkndhooi" target="_blank" rel="noopener">Chrome</a> and <a href="https://addons.mozilla.org/firefox/addon/finopsway-costs/" target="_blank" rel="noopener">Firefox</a> packages, exactly as written.</dd></div>
        <div><dt>Contributions</dt><dd>For security reasons, every change is written and reviewed by the authors. Send bug reports and suggestions to <a href="/#authors">the authors</a>.</dd></div>
      </dl>
    </section>
  </main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
