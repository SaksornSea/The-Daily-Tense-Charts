function renderBanner() {
  const apiPath = getBannerApiPath();

  fetch(apiPath)
    .then((response) => response.json())
    .then((data) => {
      if (data.enabled) {
        showBanner(data);
      }
    })
    .catch((error) => console.error("Error fetching banner:", error));
}

function getBannerApiPath() {
  // Try to find semantic relation
  // Since this script is in /api/others/layout.js, we can derive /api/others/banner.php
  // But let's keep it robust for wherever it is called.
  return "/api/others/banner.php";
}

function showBanner(data) {
  const banner = document.createElement("div");
  banner.style.width = "100%";
  banner.style.backgroundColor = data.color || "#f0f0f0";
  banner.style.color = data.textColor || "#000";
  banner.style.textAlign = "center";
  banner.style.padding = "12px";
  banner.style.position = "fixed";
  banner.style.zIndex = "9999";
  banner.style.boxShadow = "0 2px 5px rgba(0,0,0,0.1)";
  banner.style.fontFamily = "'JetBrains Mono', monospace";
  banner.style.fontSize = "14px";
  banner.style.fontWeight = "500";
  banner.style.top = "0px";
  banner.innerHTML = data.html;

  document.body.prepend(banner);
}
