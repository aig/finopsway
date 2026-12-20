<?php
$page = [
  'title' => 'Security & Privacy | FinOpsWay',
  'description' => 'Understand FinOpsWay\'s browser-to-Databricks architecture, local credential handling and least-privilege approach.',
  'path' => '/security/',
];
include __DIR__ . '/../includes/header.php';
?>
  <main id="main" class="section prose security-page">
    <p class="eyebrow">Private by design</p>
    <h1 class="prose-title">Security &amp; Privacy</h1>
    <p class="security-lead">Your Databricks data stays between your browser and your workspace.</p>
    <p>FinOpsWay was designed without a backend. The extension communicates directly with the Databricks workspace you configure. We do not operate a server that receives your credentials, billing information, job metadata, query results or workspace data.</p>
    <div class="architecture" role="img" aria-label="Databricks workspace connects directly to your browser running FinOpsWay. There is no FinOpsWay backend."><strong>Databricks workspace</strong><span aria-hidden="true">↕</span><strong>Your browser + FinOpsWay</strong><small>No FinOpsWay backend</small></div>
    <h2>What leaves your browser?</h2>
    <p>FinOpsWay sends requests only to the Databricks workspace needed to show the extension. It does not send Databricks data to FinOpsWay servers, because there are no FinOpsWay servers processing that data.</p>
    <p>We do not collect billing data, job or run information, cluster or SQL warehouse information, pipeline information, query results, workspace metadata or extension telemetry. We cannot inspect your company's Databricks environment remotely.</p>
    <h2>What about my Databricks credential?</h2>
    <p>Your credential is used locally by the extension to communicate with your workspace. It is not sent to FinOpsWay. In token mode, it is stored locally by the extension and is never synced to a browser account. In session mode, the extension uses your existing Databricks session. This API is undocumented.</p>
    <p>For enterprise environments, use a dedicated credential with only the permissions needed for the cost data you choose to expose. FinOpsWay does not require Account Admin or Metastore Admin access for normal cost visibility.</p>
    <h2>You control the security boundary</h2>
    <p>Organizations can expose approved cost data through restricted views or a dedicated catalog, rather than grant unrestricted access to the System Catalog. FinOpsWay can be configured to use that cost-data catalog. The SQL is in <a href="/docs/use-views-instead-of-system-tables/">Use views instead of system tables</a>.</p>
    <p>Give FinOpsWay access only to the cost information you want the user to see.</p>
    <h2>Least privilege by design</h2>
    <ul>
      <li>Use a dedicated identity or restricted user where appropriate.</li>
      <li>Grant only the permissions needed to read approved cost data.</li>
      <li>Use restricted views or a dedicated catalog where direct system table access is not allowed.</li>
      <li>Use a dedicated SQL warehouse where required by your governance model.</li>
      <li>Review permissions before organization-wide deployment.</li>
    </ul>
    <h2>Does FinOpsWay modify Databricks?</h2>
    <p>FinOpsWay is designed for cost visibility, not workload administration. It does not need to change jobs, clusters, SQL warehouses, pipelines, notebooks or data to calculate and display cost information. The extension runs read-only SQL queries against the cost and compute information it is permitted to read.</p>
    <h2>No telemetry from the extension</h2>
    <p>FinOpsWay does not operate telemetry that tracks the Databricks jobs, clusters, warehouses, pipelines or pages you use. Your cost data is there to help you understand your infrastructure, not to become our product analytics dataset.</p>
    <h2>Enterprise security reviews</h2>
    <p>FinOpsWay is distributed through official browser extension stores and can be evaluated by your security team before deployment. Managed-browser administrators can decide whether it is permitted under their existing extension policies.</p>
    <aside class="transparency-note" aria-labelledby="source-title">
      <p class="eyebrow">A fair question</p>
      <h2 id="source-title">Can I read the code?</h2>
      <p>Yes. FinOpsWay is licensed under the GNU Affero General Public License v3. The packages on the <a href="https://chromewebstore.google.com/detail/finopsway-costs/lpfecokigmjdmdcfleiebiainkndhooi" target="_blank" rel="noopener">Chrome Web Store</a> and <a href="https://addons.mozilla.org/firefox/addon/finopsway-costs/" target="_blank" rel="noopener">Firefox Add-ons</a> hold the source exactly as written, together with the <code>LICENSE</code> file.</p>
      <p>For security reasons, every change to the extension is written and reviewed by its authors, and the store packages are the single place the source is published. The code you install is the code you can read, so you can verify our security claims yourself.</p>
    </aside>
    <p>For a detailed account of local storage and workspace endpoints, read the <a href="../privacy/">privacy policy</a>. For a security review, <a href="mailto:mail@finopsway.com">contact us</a>.</p>
  </main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
