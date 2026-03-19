alert("Custom SSO JS loaded!");

document.addEventListener("DOMContentLoaded", function () {
  const btn = document.getElementById("mo_saml_login_sso_button");
  if (btn) {
    btn.style.fontSize = "0";
    btn.setAttribute("aria-label", "Login with ABC");
    const style = document.createElement("style");
    style.innerHTML = `
      #mo_saml_login_sso_button::after {
        content: "Login with ABC";
        font-size: 14px;
        margin-left: 5px;
        color: #fff;
      }
    `;
    document.head.appendChild(style);
  }
});
