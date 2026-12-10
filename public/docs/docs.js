// Colours SQL code blocks and adds a Copy button to every code block.

// Groups: 1 comment, 2 string, 3 parameter or number, 4 keyword (any all-caps word).
var SQL_TOKEN = /(--.*|\/\*[\s\S]*?\*\/)|('(?:[^'\n]|'')*')|(::?[A-Za-z_]\w*|\b\d[\d.]*\b)|(\b[A-Z][A-Z_]+\b)/g;

function highlightSql(code) {
  var text = code.textContent;
  var last = 0;
  var match;
  code.textContent = "";
  SQL_TOKEN.lastIndex = 0;
  while ((match = SQL_TOKEN.exec(text))) {
    var token = match[0];
    // A "::" cast is matched only so its type is not read as a parameter.
    var kind = match[1] ? "c" : match[2] ? "s" : match[4] ? "k" : token.indexOf("::") === 0 ? "" : "n";
    code.appendChild(document.createTextNode(text.slice(last, match.index)));
    if (kind) {
      var span = document.createElement("span");
      span.className = "tok-" + kind;
      span.textContent = token;
      code.appendChild(span);
    } else {
      code.appendChild(document.createTextNode(token));
    }
    last = match.index + token.length;
  }
  code.appendChild(document.createTextNode(text.slice(last)));
}

document.addEventListener("DOMContentLoaded", function () {
  document.querySelectorAll(".doc-page pre code.language-sql").forEach(highlightSql);

  if (!navigator.clipboard) return;

  document.querySelectorAll(".doc-page pre").forEach(function (pre) {
    var button = document.createElement("button");
    button.type = "button";
    button.className = "copy-code";
    button.textContent = "Copy";

    button.addEventListener("click", function () {
      var code = pre.querySelector("code");
      navigator.clipboard.writeText((code || pre).textContent).then(function () {
        button.textContent = "Copied";
        setTimeout(function () { button.textContent = "Copy"; }, 1600);
      });
    });

    var wrap = document.createElement("div");
    wrap.className = "code-block";
    pre.parentNode.insertBefore(wrap, pre);
    wrap.appendChild(pre);
    wrap.appendChild(button);
  });
});
