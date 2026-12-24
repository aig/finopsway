<?php
$page = [
  'title' => 'Databricks Cost Monitoring Guide | FinOpsWay',
  'description' => 'Set up FinOpsWay to monitor Databricks costs. Install the free browser extension, configure a cluster and connect your Databricks workspace.',
  'path' => '/onboarding/',
  'og_title' => 'Databricks Cost Monitoring Guide | FinOpsWay',
  'image' => 'https://finopsway.com/img/examples/workspace-cost-popover-20261008.jpg',
  'image_alt' => 'FinOpsWay showing Databricks costs inside the workspace',
  'styles' => ['/onboarding/onboarding.css?v=012'],
  'scripts' => ['/onboarding/onboarding.js?v=002'],
];
include __DIR__ . '/../includes/header.php';
?>

  <main id="main" class="guide-layout">
    <div class="guide-content">
    <section class="guide-hero">
      <p class="eyebrow">Getting started</p>
      <h1>Set up FinOpsWay in your browser</h1>
      <p class="standfirst">A short path from installing the extension to seeing the cost of a Databricks cluster in its own page navigation.</p>
    </section>

    <section id="install" class="section guide-section">
      <div class="step-heading">
        <a class="step-number" href="#install" aria-label="Step 1">1</a>
        <div><p class="eyebrow">Install</p><h2>Add FinOpsWay to your browser</h2></div>
      </div>
      <p>Install <strong>Databricks Cost Monitoring by FinOpsWay</strong> from your browser’s store. No FinOpsWay account is required.</p>
      <div class="download-grid">
        <a class="download-card" href="https://chromewebstore.google.com/detail/finopsway-costs/lpfecokigmjdmdcfleiebiainkndhooi" target="_blank" rel="noopener">
          <span class="browser-icon"><img src="../img/google_chrome.svg" alt="" /></span>
          <span class="download-card-copy">
            <span class="download-card-label">Available for</span>
            <strong>Google Chrome</strong>
            <span class="download-card-action">Get the extension <span aria-hidden="true">↗</span></span>
          </span>
        </a>
        <a class="download-card" href="https://chromewebstore.google.com/detail/finopsway-costs/lpfecokigmjdmdcfleiebiainkndhooi" target="_blank" rel="noopener">
          <span class="browser-icon"><img src="../img/edge.svg" alt="" /></span>
          <span class="download-card-copy">
            <span class="download-card-label">Available for</span>
            <strong>Microsoft Edge</strong>
            <span class="download-card-action">Get the extension <span aria-hidden="true">↗</span></span>
          </span>
        </a>
        <a class="download-card" href="https://addons.mozilla.org/firefox/addon/finopsway-costs/" target="_blank" rel="noopener">
          <span class="browser-icon"><img src="../img/firefox.svg" alt="" /></span>
          <span class="download-card-copy">
            <span class="download-card-label">Available for</span>
            <strong>Mozilla Firefox</strong>
            <span class="download-card-action">Get the extension <span aria-hidden="true">↗</span></span>
          </span>
        </a>
      </div>
      <p class="note">Microsoft Edge uses the Chrome Web Store listing.</p>
    </section>

    <section id="create-cluster" class="section guide-section">
      <div class="step-heading">
        <a class="step-number" href="#create-cluster" aria-label="Step 2">2</a>
        <div><p class="eyebrow">Create</p><h2>Create and configure a cluster</h2></div>
      </div>
      <ol class="guide-list">
        <li>In Databricks, go to <strong>Compute -> SQL warehouses</strong> and select <strong>Create SQL warehouse (2X-Small)</strong>.</li>
        <li>Give the cluster a clear name, choose its access mode.</li>
        <li>Set an auto-termination period 5 minutes, then create the cluster.</li>
      </ol>
    </section>

    <section id="connect" class="section guide-section">
      <div class="step-heading">
        <a class="step-number" href="#connect" aria-label="Step 3">3</a>
        <div><p class="eyebrow">Connect</p><h2>Connect your Databricks workspace</h2></div>
      </div>
      <ol class="guide-list">
        <li>Open any page in the Databricks workspace, and then activate the FinOpsWay extension.</li>
        <a class="guide-screenshot" href="../img/onboarding/onboarding-workspace-setup.jpg" target="_blank" rel="noopener" aria-label="View the FinOpsWay setup screenshot at full size (opens in a new tab)">
          <picture>
            <img src="../img/onboarding/onboarding-workspace-setup.jpg" width="2866" height="644" alt="FinOpsWay extension popup in a Databricks workspace, showing the activation switch, SQL warehouse selector and Configure toolbar link." loading="lazy" />
          </picture>
        </a>

        <li>Choose how to connect to your workspace:
          <a class="guide-screenshot" href="../img/onboarding/onboarding-workspace-setup-login.jpg" target="_blank" rel="noopener" aria-label="View the workspace login and history settings screenshot at full size (opens in a new tab)">
            <picture>
              <img src="../img/onboarding/onboarding-workspace-setup-login.jpg" width="2878" height="225" alt="Workspace connection options and history settings for 2 months, 6 months or 1 year." loading="lazy" />
            </picture>
          </a>
          <p class="guide-substep">2.1 Choose how to connect to your workspace.</p>
          <div class="guide-login-table-wrap">
            <table class="guide-login-table">
              <thead><tr><th scope="col">Use my browser login</th><th scope="col">Use an access token</th></tr></thead>
              <tbody>
                <tr>
                  <td>Use your browser login, then select your SQL warehouse.
                    <aside class="guide-warning" role="note">
                      <strong>Undocumented API</strong>
                      Browser login uses an undocumented API. If it fails, use an access token.
                    </aside>
                  </td>
                  <td>Create a token, or choose <strong>Paste one I already have</strong> if you already have one.
                    <p>To create a personal access token, go to <strong>Settings -> User -> Developer -> Access Tokens -> Manage</strong> and choose <code>sql</code> in API scopes.</p>
                    <a class="guide-screenshot" href="../img/onboarding/onboarding-access-token-setup.jpg" target="_blank" rel="noopener" aria-label="View the personal access token setup screenshot at full size (opens in a new tab)">
                      <picture>
                        <img src="../img/onboarding/onboarding-access-token-setup.jpg" width="654" height="460" alt="Personal access token setup in Databricks." loading="lazy" />
                      </picture>
                    </a>
                    <p>Choose an access mode:</p>
                    <ul>
                      <li><strong>Restricted query</strong> is recommended. It allows only SELECT queries. Its restrictions may limit which queries can run.</li>
                      <li><strong>Full access</strong> is also supported. Use it if Restricted query does not work for your setup. The token retains your Databricks permissions, while FinOpsWay makes only read-only queries.</li>
                    </ul>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <p class="guide-substep">2.2 Choose how much history to analyze. On the right, select <strong>2 months</strong>, <strong>6 months</strong> or <strong>1 year</strong>.</p>
        </li>
        <li>Select the SQL warehouse to load data.</li>
        <aside class="guide-tip">
          The extension only makes read-only queries to your workspace. If you use an access token, it is stored locally in the browser and sent only to that workspace.
        </aside>
        <div class="guide-login-table-wrap">
          <table class="guide-login-table">
            <thead><tr><th scope="col">Browser login or Full access</th><th scope="col">Restricted query</th></tr></thead>
            <tbody><tr>
              <td>Select a SQL warehouse from the dropdown.
                <a class="guide-screenshot" href="../img/onboarding/onboarding-select-wh-2.jpg" target="_blank" rel="noopener" aria-label="View the SQL warehouse dropdown screenshot at full size (opens in a new tab)">
                  <img src="../img/onboarding/onboarding-select-wh-2.jpg" width="1010" height="138" alt="SQL warehouse dropdown in the FinOpsWay connection settings." loading="lazy" />
                </a>
              </td>
              <td>FinOpsWay redirects you to the SQL warehouses page and adds a <strong>Select</strong> button next to each warehouse. Click <strong>Select</strong> next to the warehouse you want to use.
                <a class="guide-screenshot" href="../img/onboarding/onboarding-select-wh-1.jpg" target="_blank" rel="noopener" aria-label="View the SQL warehouse selection screenshot at full size (opens in a new tab)">
                  <img src="../img/onboarding/onboarding-select-wh-1.jpg" width="1024" height="820" alt="SQL warehouses page with Select buttons next to the warehouses." loading="lazy" />
                </a>
              </td>
            </tr></tbody>
          </table>
        </div>
        <li>The user must have read access to the tables <code>system.billing</code> and <code>system.compute</code>.</li>
        <aside class="guide-tip">
          <strong>Advanced setup</strong>
          System tables closed to your team? <a href="/docs/use-views-instead-of-system-tables/">Use views in your own catalog</a>.
        </aside>
      </ol>
    </section>

    

    </div>
  </main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
