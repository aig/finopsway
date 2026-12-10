<?php
$page = [
  'title' => 'Use Views Instead of Databricks System Tables | FinOpsWay Docs',
  'description' => 'Step-by-step SQL for a Databricks administrator: create three views in an existing team catalog so FinOpsWay users see costs while system tables stay with administrators.',
  'path' => '/docs/use-views-instead-of-system-tables/',
  'og_type' => 'article',
  'og_title' => 'Use views instead of Databricks system tables',
  'og_description' => 'Copy-and-paste SQL: three views in a catalog you already use, while the system catalog stays with administrators.',
  'published' => '2026-12-05',
  'modified' => '2026-12-05',
  'author' => 'https://finopsway.com/',
  'styles' => ['/onboarding/onboarding.css?v=007'],
  'scripts' => ['/onboarding/onboarding.js?v=002', '/docs/docs.js?v=002'],
  'json_ld' => <<<'JSON'
{"@context":"https://schema.org","@type":"TechArticle","mainEntityOfPage":{"@type":"WebPage","@id":"https://finopsway.com/docs/use-views-instead-of-system-tables/"},"headline":"Use views instead of Databricks system tables","description":"Step-by-step SQL for a Databricks administrator: create three views in an existing team catalog so FinOpsWay users see costs while system tables stay with administrators.","datePublished":"2026-12-05","dateModified":"2026-12-05","publisher":{"@type":"Organization","name":"FinOpsWay","url":"https://finopsway.com/"},"articleSection":"Documentation","keywords":"Databricks system tables, system.billing.usage, Unity Catalog views, least privilege, FinOpsWay"}
JSON,
];
include __DIR__ . '/../../includes/header.php';
?>
  <main id="main" class="guide-layout doc-page">
    <div class="guide-content">
    <section class="guide-hero">
      <p class="eyebrow"><a href="/docs/">Docs</a> · Advanced setup</p>
      <h1>Use views instead of system tables</h1>
      <p class="standfirst">Let FinOpsWay read three views in your own catalog while system tables stay with administrators.</p>
      <ol class="guide-list doc-handoff">
        <li>Finish the basic <a href="/onboarding/">Setup</a> first.</li>
        <li>Send this page to your administrator.</li>
        <li>Tell them your catalog name.</li>
        <li>They do steps 1 to 3.</li>
        <li>You do step 4.</li>
      </ol>
    </section>

    <section id="prepare" class="section guide-section">
      <div class="step-heading">
        <a class="step-number" href="#prepare" aria-label="Step 1">1</a>
        <div><p class="eyebrow">Administrator · Prepare</p><h2>Check access and learn the scripts</h2></div>
      </div>
      <p>The administrator needs:</p>
      <ul>
        <li><code>SELECT</code> on <code>system.billing</code> and <code>system.compute</code>.</li>
        <li><code>CREATE SCHEMA</code> on the team's catalog.</li>
        <li>A catalog name of letters, digits and underscores only.</li>
        <li>The name of the team's group.</li>
      </ul>
      <h3 id="run-a-script">How to run a script</h3>
      <p>Each script runs exactly as pasted. Names go in as parameters.</p>
      <ol class="guide-list">
        <li>Paste the script into the Databricks SQL editor.</li>
        <li>Open the parameters panel: the <strong>{ }</strong> icon in the editor's left side bar.</li>
        <li>Type the catalog name into <code>catalog</code>, such as <code>analytics</code>.</li>
        <li>In step 3, type the group name into <code>reader_group</code>.</li>
        <li>Click <strong>Run all</strong>. Always run the whole script.</li>
      </ol>
    </section>

    <section id="create-views" class="section guide-section">
      <div class="step-heading">
        <a class="step-number" href="#create-views" aria-label="Step 2">2</a>
        <div><p class="eyebrow">Administrator · Create</p><h2>Create the views</h2></div>
      </div>
      <p>The script uses the same schema names as <code>system</code>. Only the catalog differs.</p>
      <pre><code class="language-sql">USE CATALOG IDENTIFIER(:catalog);

CREATE SCHEMA IF NOT EXISTS billing;
CREATE SCHEMA IF NOT EXISTS compute;

-- WITH SCHEMA EVOLUTION: when Databricks adds a column, the view gets it too.
-- The team then sees the new column. Remove these three words to stop that.
CREATE OR REPLACE VIEW billing.usage
WITH SCHEMA EVOLUTION AS
-- Add a column name to EXCEPT to hide it.
SELECT * EXCEPT (account_id)
FROM system.billing.usage;

CREATE OR REPLACE VIEW billing.list_prices
WITH SCHEMA EVOLUTION AS
SELECT * EXCEPT (account_id)
FROM system.billing.list_prices;

-- This view is optional. Without it, only DBU cost is shown.
CREATE OR REPLACE VIEW compute.node_timeline
WITH SCHEMA EVOLUTION AS
SELECT * EXCEPT (account_id, private_ip)
FROM system.compute.node_timeline;</code></pre>
      <ul>
        <li>The views hold every column except <code>account_id</code> and <code>private_ip</code>.</li>
        <li>Later FinOpsWay versions can read new columns from the same views.</li>
        <li>Without <code>WITH SCHEMA EVOLUTION</code>, run the script again when a FinOpsWay update needs a new column.</li>
        <li><code>custom_tags</code> and <code>identity_metadata</code> hold tag values and user names.</li>
        <li>Keep column names as they are.</li>
        <li>Other schema or view names work too. Use the same names in step 4.</li>
      </ul>

      <h3 id="one-workspace">Limit the views to one workspace</h3>
      <p>The script above shows every workspace in the account. To show one workspace:</p>
      <ol class="guide-list">
        <li>Find the workspace id with the query at the end of this step.</li>
        <li>Replace the id in both places below.</li>
        <li>Run this script after the first one.</li>
      </ol>
      <pre><code class="language-sql">USE CATALOG IDENTIFIER(:catalog);

CREATE OR REPLACE VIEW billing.usage
WITH SCHEMA EVOLUTION AS
SELECT * EXCEPT (account_id)
FROM system.billing.usage
WHERE workspace_id = '1234567890123456';

CREATE OR REPLACE VIEW compute.node_timeline
WITH SCHEMA EVOLUTION AS
SELECT * EXCEPT (account_id, private_ip)
FROM system.compute.node_timeline
WHERE workspace_id = '1234567890123456';</code></pre>
      <ul>
        <li><code>list_prices</code> stays as it is. Prices are the same for every workspace.</li>
        <li>For several workspaces, use <code>WHERE workspace_id IN ('111', '222')</code>.</li>
      </ul>
      <p>Find the workspace ids:</p>
      <pre><code class="language-sql">SELECT workspace_id, MAX(usage_date) AS last_usage
FROM system.billing.usage
WHERE usage_date &gt; current_date() - INTERVAL 30 DAY
GROUP BY workspace_id;</code></pre>
    </section>

    <section id="grant" class="section guide-section">
      <div class="step-heading">
        <a class="step-number" href="#grant" aria-label="Step 3">3</a>
        <div><p class="eyebrow">Administrator · Grant</p><h2>Grant read access</h2></div>
      </div>
      <p>This script gives the team's group read access to the three views.</p>
      <pre><code class="language-sql">USE CATALOG IDENTIFIER(:catalog);

DECLARE OR REPLACE VARIABLE finopsway_reader STRING;
SET VAR finopsway_reader = '`' || :reader_group || '`';

EXECUTE IMMEDIATE 'GRANT USE SCHEMA ON SCHEMA billing TO ' || finopsway_reader;
EXECUTE IMMEDIATE 'GRANT USE SCHEMA ON SCHEMA compute TO ' || finopsway_reader;
EXECUTE IMMEDIATE 'GRANT SELECT ON TABLE billing.usage TO ' || finopsway_reader;
EXECUTE IMMEDIATE 'GRANT SELECT ON TABLE billing.list_prices TO ' || finopsway_reader;
EXECUTE IMMEDIATE 'GRANT SELECT ON TABLE compute.node_timeline TO ' || finopsway_reader;</code></pre>
      <ul>
        <li>The <code>system</code> catalog stays closed to readers.</li>
        <li>The views read <code>system</code> with their owner's rights.</li>
        <li>The owner must keep <code>SELECT</code> on <code>system</code>.</li>
        <li>Each reader needs <code>CAN USE</code> on a SQL warehouse.</li>
      </ul>
      <p>To check, run this as a reader. It must fail with a permission error.</p>
      <pre><code class="language-sql">SELECT 1 FROM system.billing.usage LIMIT 1;</code></pre>
    </section>

    <section id="connect" class="section guide-section">
      <div class="step-heading">
        <a class="step-number" href="#connect" aria-label="Step 4">4</a>
        <div><p class="eyebrow">Each user · Connect</p><h2>Point FinOpsWay at the views</h2></div>
      </div>
      <p>Each user does this once per workspace.</p>
      <ol class="guide-list">
        <li>Open the extension options and select the workspace.</li>
        <li>On the <strong>Connection</strong> tab, under <strong>Tables</strong>, enter the three paths below.</li>
        <li>Click <strong>Save</strong>, then <strong>Test connection</strong>.</li>
        <li>Reload the workspace tab.</li>
      </ol>
      <div class="table-wrap"><table class="doc-table">
        <thead><tr><th>Field</th><th>Value</th></tr></thead>
        <tbody>
          <tr><td>Usage table</td><td><code>&lt;catalog&gt;.billing.usage</code></td></tr>
          <tr><td>List price table</td><td><code>&lt;catalog&gt;.billing.list_prices</code></td></tr>
          <tr><td>Machine-hours table</td><td><code>&lt;catalog&gt;.compute.node_timeline</code></td></tr>
        </tbody>
      </table></div>
      <p>The test reads the usage view and the price view. A problem with the machine-hours view shows in the cost popover.</p>
      <aside class="guide-tip" role="note">
        <strong>What stays outside the views</strong>
        The views limit what a query returns. The access token keeps all its other permissions. See <a href="/security/">Security &amp; Privacy</a>.
      </aside>
    </section>

    </div>
  </main>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
